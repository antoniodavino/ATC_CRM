<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
ini_set("log_errors", 1);
/**
 * AgendaApi.php — Endpoint REST per la gestione agenda dal portale cittadino.
 *
 * Chiamata diretta:
 *   GET  modules/ATCAgenda/AgendaApi.php?operation=GetSlots&resource_id=1&date_from=...
 *   POST modules/ATCAgenda/AgendaApi.php?operation=BookSlot
 *
 * Nota: questo file è un endpoint standalone, non instradato dal router portale
 * (portal/index.php) che cerca le classi solo in portal/classes/.
 */

// ─── Bootstrap CRM ────────────────────────────────────────────────────────────

$_crmRoot = realpath(dirname(__FILE__) . '/../../');

// config.php definisce $dbconfig usato da PearDatabase
require_once $_crmRoot . '/config.php';

// Composer autoload (adodb e altre dipendenze CRM)
if (file_exists($_crmRoot . '/vendor/autoload.php')) {
    require_once $_crmRoot . '/vendor/autoload.php';
}

// PearDatabase esplicitamente (nel caso non fosse nell'autoload Composer)
if (!class_exists('PearDatabase')) {
    require_once $_crmRoot . '/include/database/PearDatabase.php';
}

// ─── Bootstrap portale (Portal_Session) ──────────────────────────────────────

// Portal_Loader definisce PORTAL_APP_DIR e registra l'autoloader portale,
// che carica automaticamente Portal_Session quando viene richiesta.
if (!defined('PORTAL_APP_DIR')) {
    require_once $_crmRoot . '/portal/classes/Portal/Loader.php';
}

require_once dirname(__FILE__) . '/AgendaManager.php';

// ─── Headers ─────────────────────────────────────────────────────────────────

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

// ─── Helper functions ─────────────────────────────────────────────────────────

/**
 * Serializza $data come JSON e termina l'esecuzione.
 */
function agendaOut(array $data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Verifica e converte un valore intero; lancia eccezione se non valido.
 */
function agendaInt($value, $name) {
    $v = filter_var($value, FILTER_VALIDATE_INT);
    if ($v === false || $v === null) {
        throw new InvalidArgumentException("Parametro non valido o mancante: {$name}");
    }
    return (int)$v;
}

/**
 * Verifica che una stringa non sia vuota; lancia eccezione se lo è.
 */
function agendaStr($value, $name) {
    $v = trim((string)(isset($value) ? $value : ''));
    if ($v === '') {
        throw new InvalidArgumentException("Parametro obbligatorio mancante: {$name}");
    }
    return $v;
}

/**
 * Verifica il formato data YYYY-MM-DD; lancia eccezione se non valido.
 */
function agendaDate($value, $name) {
    $v = trim((string)(isset($value) ? $value : ''));
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
        throw new InvalidArgumentException("{$name} deve essere in formato YYYY-MM-DD");
    }
    return $v;
}

// ─── Autenticazione via sessione portale ──────────────────────────────────────

Portal_Session::init();

$_sessionContactId = (int)Portal_Session::get('contact_id', 0);
$_sessionUsername  = Portal_Session::get('username', '');

$publicOps = ['GetResources', 'GetSlots', 'GetAgendaTypes'];
$_operation = isset($_GET['operation']) ? $_GET['operation'] : '';
if ($_sessionContactId <= 0 && !in_array($_operation, $publicOps)) {
    agendaOut(['success' => false, 'error' => 'Sessione non valida — effettua il login']);
}

// ─── Parsing richiesta ────────────────────────────────────────────────────────

$operation = trim(isset($_REQUEST['operation']) ? $_REQUEST['operation'] : '');
$isPost    = ($_SERVER['REQUEST_METHOD'] === 'POST');

$body = [];
if ($isPost) {
    $ct = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';
    if (stripos($ct, 'application/json') !== false) {
        $raw  = file_get_contents('php://input');
        $body = json_decode($raw, true);
        if (!is_array($body)) $body = [];
    } else {
        $body = $_POST;
    }
}

// ─── Routing operazioni ───────────────────────────────────────────────────────

$agenda = new AgendaManager();
$db     = PearDatabase::getInstance();

try {

    switch ($operation) {

        // ── GET ?operation=GetAgendaTypes[&record_type=HelpDesk] ─────────────
        case 'GetAgendaTypes':
            $recordType = (isset($_GET['record_type']) && trim($_GET['record_type']) !== '')
                ? trim($_GET['record_type'])
                : null;
            agendaOut(['success' => true, 'result' => $agenda->getAgendaTypes($recordType)]);
            break;

        // ── GET ?operation=GetResources&agenda_type_code=PA_APPOINTMENT ──────
        case 'GetResources':
            $code   = agendaStr(isset($_GET['agenda_type_code']) ? $_GET['agenda_type_code'] : '', 'agenda_type_code');
            agendaOut(['success' => true, 'result' => $agenda->getResourcesByType($code)]);
            break;

        // ── GET ?operation=GetSlots&resource_id=1&date_from=...&date_to=... ──
        case 'GetSlots':
            $dateFrom   = agendaDate(isset($_GET['date_from']) ? $_GET['date_from'] : '', 'date_from');
            $dateTo     = agendaDate(isset($_GET['date_to'])   ? $_GET['date_to']   : '', 'date_to');
            $resourceId = (isset($_GET['resource_id']) && trim($_GET['resource_id']) !== '')
                ? agendaInt($_GET['resource_id'], 'resource_id')
                : null;

            // agenda_type_code: se non fornito, lo deriva dalla risorsa
            if (isset($_GET['agenda_type_code']) && trim($_GET['agenda_type_code']) !== '') {
                $agendaTypeCode = trim($_GET['agenda_type_code']);
            } elseif ($resourceId !== null) {
                $res = $db->pquery(
                    "SELECT t.code
                     FROM atc_agenda_types t
                     INNER JOIN atc_agenda_resources r ON r.agenda_type_id = t.id
                     WHERE r.id = ? AND r.is_active = 1 AND t.is_active = 1
                     LIMIT 1",
                    [$resourceId]
                );
                if ($db->num_rows($res) === 0) {
                    agendaOut(['success' => false, 'error' => 'Risorsa non trovata']);
                }
                $row            = $db->fetch_array($res);
                $agendaTypeCode = $row['code'];
            } else {
                throw new InvalidArgumentException('agenda_type_code o resource_id obbligatorio');
            }

            agendaOut(['success' => true, 'result' => $agenda->getAvailableSlots($agendaTypeCode, $resourceId, $dateFrom, $dateTo)]);
            break;

        // ── POST ?operation=BookSlot ──────────────────────────────────────────
        case 'BookSlot':
            if (!$isPost) throw new InvalidArgumentException('Richiesta POST richiesta');

            $slotId     = agendaInt(isset($body['slot_id'])    ? $body['slot_id']    : null, 'slot_id');
            $entityType = agendaStr(isset($body['entity_type']) ? $body['entity_type'] : '', 'entity_type');
            $entityId   = agendaInt(isset($body['entity_id'])  ? $body['entity_id']  : null, 'entity_id');
            $contactId  = (isset($body['contact_id']) && $body['contact_id'] !== '')
                ? agendaInt($body['contact_id'], 'contact_id')
                : $_sessionContactId;
            $notes      = trim(isset($body['notes']) ? (string)$body['notes'] : '');

            agendaOut($agenda->bookSlot($slotId, $entityType, $entityId, $contactId, $notes));
            break;

        // ── POST ?operation=CancelBooking ─────────────────────────────────────
        case 'CancelBooking':
            if (!$isPost) throw new InvalidArgumentException('Richiesta POST richiesta');

            $bookingId = agendaInt(isset($body['booking_id']) ? $body['booking_id'] : null, 'booking_id');

            // Verifica ownership: la prenotazione deve appartenere al contatto in sessione
            $ownerRes = $db->pquery(
                "SELECT id FROM atc_agenda_bookings WHERE id = ? AND contact_id = ? AND status != 'cancelled'",
                [$bookingId, $_sessionContactId]
            );
            if ($db->num_rows($ownerRes) === 0) {
                agendaOut(['success' => false, 'error' => 'Prenotazione non trovata o non autorizzata']);
            }

            agendaOut($agenda->cancelBooking($bookingId));
            break;

        // ── POST ?operation=MoveBooking ───────────────────────────────────────
        case 'MoveBooking':
            if (!$isPost) throw new InvalidArgumentException('Richiesta POST richiesta');

            $bookingId = agendaInt(isset($body['booking_id'])  ? $body['booking_id']  : null, 'booking_id');
            $newSlotId = agendaInt(isset($body['new_slot_id']) ? $body['new_slot_id'] : null, 'new_slot_id');

            // Verifica ownership
            $ownerRes = $db->pquery(
                "SELECT id FROM atc_agenda_bookings WHERE id = ? AND contact_id = ? AND status != 'cancelled'",
                [$bookingId, $_sessionContactId]
            );
            if ($db->num_rows($ownerRes) === 0) {
                agendaOut(['success' => false, 'error' => 'Prenotazione non trovata o non autorizzata']);
            }

            agendaOut($agenda->moveBooking($bookingId, $newSlotId));
            break;

        // ── GET ?operation=GetBookings&entity_type=HelpDesk&entity_id=5 ──────
        case 'GetBookings':
            $entityType = agendaStr(isset($_GET['entity_type']) ? $_GET['entity_type'] : '', 'entity_type');
            $entityId   = agendaInt(isset($_GET['entity_id'])   ? $_GET['entity_id']   : null, 'entity_id');
            agendaOut(['success' => true, 'result' => $agenda->getBookingsForEntity($entityType, $entityId)]);
            break;

        default:
            agendaOut(['success' => false, 'error' => "Operazione '{$operation}' non riconosciuta"]);
    }

} catch (InvalidArgumentException $e) {
    agendaOut(['success' => false, 'error' => $e->getMessage()]);
} catch (Exception $e) {
    error_log('[AgendaApi] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    agendaOut(['success' => false, 'error' => 'Errore interno del server']);
}
