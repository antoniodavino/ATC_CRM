<?php
/**
 * ATCAgenda — Vista AJAX per creare una prenotazione da CRM.
 * POST index.php?module=ATCAgenda&view=BookSlot
 *   slot_id   : ID slot da prenotare
 *   ticket_id : CRM ID del ticket HelpDesk
 * Risponde con JSON; non renderizza nessun layout HTML.
 */
class ATCAgenda_BookSlot_View extends Vtiger_Index_View {

    function __construct() {
        parent::__construct();
    }

    public function requiresPermission(\Vtiger_Request $request) {
        return array();
    }

    public function checkPermission($request) {
        $moduleName  = $request->getModule();
        $moduleModel = Vtiger_Module_Model::getInstance($moduleName);
        if (!$moduleModel->isActive()) {
            return false;
        }
        return true;
    }

    function preProcess(\Vtiger_Request $request, $display = true) {
        return true;
    }

    function postProcess(\Vtiger_Request $request) {
        return true;
    }

    public function process(\Vtiger_Request $request) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('HTTP/1.1 405 Method Not Allowed');
            exit;
        }
        header('Content-Type: application/json');

        try {
            echo json_encode($this->doBook($request));
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    private function doBook(\Vtiger_Request $request) {
        $slotId   = (int)$request->get('slot_id');
        $ticketId = (int)$request->get('ticket_id');

        if ($slotId <= 0 || $ticketId <= 0) {
            return ['success' => false, 'error' => 'Parametri non validi'];
        }

        $db = PearDatabase::getInstance();

        // Verifica che non esista già una prenotazione attiva per questo ticket
        $existingResult = $db->pquery(
            "SELECT id FROM atc_agenda_bookings
             WHERE entity_type = 'HelpDesk' AND entity_id = ? AND status != 'cancelled'
             LIMIT 1",
            [$ticketId]
        );
        if ($db->num_rows($existingResult) > 0) {
            return ['success' => false, 'error' => 'Il ticket ha già una prenotazione attiva'];
        }

        // Incrementa booked_count in modo atomico (solo se slot disponibile)
        $updateResult = $db->pquery(
            "UPDATE atc_agenda_slots
             SET booked_count = booked_count + 1,
                 status       = IF(booked_count + 1 >= capacity, 'full', 'available')
             WHERE id = ? AND is_active = 1 AND booked_count < capacity AND status != 'blocked'",
            [$slotId]
        );
        if ($db->getAffectedRowCount($updateResult) === 0) {
            return ['success' => false, 'error' => 'Slot non disponibile o al completo'];
        }

        // Recupera dettagli slot e risorsa per la descrizione del ticket
        $slotResult = $db->pquery(
            "SELECT s.slot_start, s.slot_end, r.name AS resource_name
             FROM atc_agenda_slots s
             INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
             WHERE s.id = ?",
            [$slotId]
        );
        if ($db->num_rows($slotResult) === 0) {
            return ['success' => false, 'error' => 'Slot non trovato'];
        }
        $slot = $db->fetch_array($slotResult);

        // Inserisce prenotazione (contact_id = 0 lato CRM: non c'è sessione portale)
        $db->pquery(
            "INSERT INTO atc_agenda_bookings
             (slot_id, entity_type, entity_id, contact_id, status, created_at)
             VALUES (?, 'HelpDesk', ?, 0, 'confirmed', NOW())",
            [$slotId, $ticketId]
        );

        // Costruisce descrizione ticket con i dettagli dell'appuntamento
        $dt    = new DateTime($slot['slot_start']);
        $dtEnd = new DateTime($slot['slot_end']);

        $days   = ['', 'lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato', 'domenica'];
        $months = ['', 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno',
                   'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];

        $dateLabel = $days[(int)$dt->format('N')]    . ' ' .
                     (int)$dt->format('j')           . ' ' .
                     $months[(int)$dt->format('n')]  . ' ' .
                     $dt->format('Y');

        $description =
            "Appuntamento prenotato\n" .
            "Servizio: " . $slot['resource_name'] . "\n" .
            "Data: "     . $dt->format('d/m/Y') . "\n" .
            "Ora: "      . $dt->format('H:i');

        $db->pquery(
            "UPDATE vtiger_troubletickets SET description = ? WHERE ticketid = ?",
            [$description, $ticketId]
        );

        // Comunicazione strutturata
        require_once 'modules/ATCAgenda/ATCCommunications.php';
        ATCCommunications::add($ticketId, 'appointment_confirmed', [
            'resource_name' => $slot['resource_name'],
            'date_label'    => $dateLabel,
            'time_from'     => $dt->format('H:i'),
            'time_to'       => $dtEnd->format('H:i'),
        ], 'operatore');

        return [
            'success'       => true,
            'resource_name' => $slot['resource_name'],
            'date_label'    => $dateLabel,
            'time_from'     => $dt->format('H:i'),
            'time_to'       => $dtEnd->format('H:i'),
        ];
    }
}
