<?php
/**
 * ATCAgenda — Vista lista slot e prenotazioni.
 * URL: index.php?module=ATCAgenda&view=List
 */
class ATCAgenda_List_View extends Vtiger_Index_View {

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

    public function getPageTitle(Vtiger_Request $request) {
        return 'Gestione Agenda';
    }

    public function process(Vtiger_Request $request) {
        $db     = PearDatabase::getInstance();
        $viewer = $this->getViewer($request);
        $isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

        // ── Routing ──────────────────────────────────────────────────────────
        if ($request->get('mode') === 'generate') {
            $this->processGenerate($request, $db, $viewer);
            return;
        }
        if ($request->get('new_slot') === '1' || (string)$request->get('edit_slot') !== '') {
            $this->processSlotForm($request, $db, $viewer);
            return;
        }
        if ($request->get('import_csv') === '1') {
            $this->processCsvImport($request, $db, $viewer);
            return;
        }

        // ── Parametri filtro ────────────────────────────────────────────────
        $agendaTypeCode = $request->get('agenda_type_code', '');
        $resourceId     = $request->get('resource_id', '');
        $dateFrom       = $request->get('date_from', date('Y-m-d'));
        $dateTo         = $request->get('date_to', date('Y-m-d', strtotime('+30 days')));
        $activeTab      = $request->get('tab', 'slots');

        // ── Gestione cancellazioni ───────────────────────────────────────────
        $deleteMessage  = null;
        $deleteSlot     = $request->get('delete_slot', '');
        $deleteSlots    = $request->get('delete_slots', '');
        $deleteFiltered = $request->get('delete_filtered', '');

        if ($deleteSlot !== '') {
            $id = (int)$deleteSlot;
            if ($id > 0) {
                $n = $this->doDeleteSlots($db, [$id]);
                $deleteMessage = ['type' => 'success', 'text' => "Slot eliminato ($n rimosso)."];
            }
        } elseif ($deleteSlots !== '') {
            $ids = array_values(array_filter(array_map('intval', explode(',', $deleteSlots))));
            if (!empty($ids)) {
                $n = $this->doDeleteSlots($db, $ids);
                $deleteMessage = ['type' => 'success', 'text' => "$n slot eliminati."];
            }
        } elseif ($deleteFiltered === '1') {
            $n = $this->doDeleteFilteredSlots($db, $agendaTypeCode, $resourceId, $dateFrom, $dateTo);
            $deleteMessage = ['type' => 'success', 'text' => "$n slot eliminati."];
        }

        // ── Tipi agenda ──────────────────────────────────────────────────────
        $typesResult = $db->pquery(
            "SELECT id, code, name FROM atc_agenda_types WHERE is_active = 1 ORDER BY name", []
        );
        $agendaTypes = [];
        while ($row = $db->fetch_array($typesResult)) $agendaTypes[] = $row;

        // ── Risorse (tutte — JS filtra lato client) ──────────────────────────
        $resResult = $db->pquery(
            "SELECT r.id, r.name, t.code AS type_code
             FROM atc_agenda_resources r
             INNER JOIN atc_agenda_types t ON t.id = r.agenda_type_id
             WHERE r.is_active = 1
             ORDER BY r.name",
            []
        );
        $resources = [];
        while ($row = $db->fetch_array($resResult)) $resources[] = $row;

        // ── Slot ─────────────────────────────────────────────────────────────
        $slotsSql    = "SELECT s.id,
                               DATE_FORMAT(s.slot_start, '%d/%m/%Y') AS data,
                               DATE_FORMAT(s.slot_start, '%H:%i')    AS ora_inizio,
                               DATE_FORMAT(s.slot_end,   '%H:%i')    AS ora_fine,
                               s.capacity,
                               s.booked_count,
                               (s.capacity - s.booked_count) AS disponibili,
                               s.status,
                               r.name AS risorsa,
                               t.name AS tipo
                        FROM atc_agenda_slots s
                        INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
                        INNER JOIN atc_agenda_types t     ON t.id = r.agenda_type_id
                        WHERE s.is_active = 1
                          AND s.slot_start BETWEEN ? AND ?";
        $slotsParams = [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'];
        if ($agendaTypeCode !== '') { $slotsSql .= " AND t.code = ?";       $slotsParams[] = $agendaTypeCode; }
        if ($resourceId !== '')     { $slotsSql .= " AND s.resource_id = ?"; $slotsParams[] = (int)$resourceId; }
        $slotsSql .= " ORDER BY s.slot_start ASC LIMIT 500";
        $slotsResult = $db->pquery($slotsSql, $slotsParams);
        $slots = [];
        while ($row = $db->fetch_array($slotsResult)) $slots[] = $row;

        // ── Prenotazioni ─────────────────────────────────────────────────────
        $bookSql    = "SELECT b.id, b.entity_type, b.entity_id, b.contact_id, b.status, b.notes,
                              DATE_FORMAT(b.created_at,  '%d/%m/%Y %H:%i') AS creata_il,
                              DATE_FORMAT(s.slot_start, '%d/%m/%Y')         AS data,
                              DATE_FORMAT(s.slot_start, '%H:%i')            AS ora_inizio,
                              DATE_FORMAT(s.slot_end,   '%H:%i')            AS ora_fine,
                              r.name AS risorsa, t.name AS tipo
                       FROM atc_agenda_bookings b
                       INNER JOIN atc_agenda_slots     s ON s.id = b.slot_id
                       INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
                       INNER JOIN atc_agenda_types     t ON t.id = r.agenda_type_id
                       WHERE s.slot_start BETWEEN ? AND ?
                         AND b.status != 'cancelled'";
        $bookParams = [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'];
        if ($agendaTypeCode !== '') { $bookSql .= " AND t.code = ?";       $bookParams[] = $agendaTypeCode; }
        if ($resourceId !== '')     { $bookSql .= " AND s.resource_id = ?"; $bookParams[] = (int)$resourceId; }
        $bookSql .= " ORDER BY s.slot_start DESC LIMIT 500";
        $bookResult = $db->pquery($bookSql, $bookParams);
        $bookings = [];
        while ($row = $db->fetch_array($bookResult)) $bookings[] = $row;

        // ── Totali ────────────────────────────────────────────────────────────
        $totSlots    = count($slots);
        $totBookings = count($bookings);
        $totAvail    = 0;
        foreach ($slots as $s) { if ($s['status'] === 'available') $totAvail++; }

        $viewer->assign('SHOW_SLOT_FORM',     false);
        $viewer->assign('SHOW_CSV_IMPORT',    false);
        $viewer->assign('AGENDA_TYPES',       $agendaTypes);
        $viewer->assign('RESOURCES',          $resources);
        $viewer->assign('SLOTS',              $slots);
        $viewer->assign('BOOKINGS',           $bookings);
        $viewer->assign('SELECTED_TYPE',      $agendaTypeCode);
        $viewer->assign('SELECTED_RESOURCE',  $resourceId);
        $viewer->assign('DATE_FROM',          $dateFrom);
        $viewer->assign('DATE_TO',            $dateTo);
        $viewer->assign('ACTIVE_TAB',         $activeTab);
        $viewer->assign('TOT_SLOTS',          $totSlots);
        $viewer->assign('TOT_BOOKINGS',       $totBookings);
        $viewer->assign('TOT_AVAIL',          $totAvail);
        $viewer->assign('DELETE_MESSAGE',     $deleteMessage);
        $viewer->assign('MODULE',             'ATCAgenda');

        $viewer->view('List.tpl', 'ATCAgenda');
    }

    // =========================================================================
    // Cancellazione
    // =========================================================================

    private function doDeleteSlots($db, array $ids) {
        if (empty($ids)) return 0;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $db->pquery("UPDATE atc_agenda_slots SET is_active = 0 WHERE id IN ($placeholders)", $ids);
        return $db->getAffectedRowCount();
    }

    private function doDeleteFilteredSlots($db, $agendaTypeCode, $resourceId, $dateFrom, $dateTo) {
        $sql    = "UPDATE atc_agenda_slots s
                   INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
                   INNER JOIN atc_agenda_types t     ON t.id = r.agenda_type_id
                   SET s.is_active = 0
                   WHERE s.is_active = 1 AND s.slot_start BETWEEN ? AND ?";
        $params = [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'];
        if ($agendaTypeCode !== '') { $sql .= " AND t.code = ?";       $params[] = $agendaTypeCode; }
        if ($resourceId !== '')     { $sql .= " AND s.resource_id = ?"; $params[] = (int)$resourceId; }
        $db->pquery($sql, $params);
        return $db->getAffectedRowCount();
    }

    // =========================================================================
    // Nuovo / Modifica slot singolo
    // =========================================================================

    private function processSlotForm(Vtiger_Request $request, $db, $viewer) {
        $isPost  = ($_SERVER['REQUEST_METHOD'] === 'POST');
        $slotId  = (int)$request->get('edit_slot', 0);
        $error   = null;
        $success = null;
        $formData = [
            'resource_id' => '',
            'slot_date'   => date('Y-m-d'),
            'time_from'   => '09:00',
            'time_to'     => '10:00',
            'capacity'    => 1,
        ];

        // Pre-popola in modalità modifica (GET)
        if ($slotId > 0 && !$isPost) {
            $r = $db->pquery(
                "SELECT resource_id,
                        DATE_FORMAT(slot_start, '%Y-%m-%d') AS slot_date,
                        DATE_FORMAT(slot_start, '%H:%i')    AS time_from,
                        DATE_FORMAT(slot_end,   '%H:%i')    AS time_to,
                        capacity
                 FROM atc_agenda_slots WHERE id = ? AND is_active = 1",
                [$slotId]
            );
            if ($db->num_rows($r) > 0) {
                $formData = $db->fetch_array($r);
            } else {
                $error = 'Slot non trovato.';
            }
        }

        // Salvataggio POST
        if ($isPost) {
            $resourceId = (int)(isset($_POST['resource_id']) ? $_POST['resource_id'] : 0);
            $slotDate   = trim(isset($_POST['slot_date'])   ? $_POST['slot_date']   : '');
            $timeFrom   = trim(isset($_POST['time_from'])   ? $_POST['time_from']   : '');
            $timeTo     = trim(isset($_POST['time_to'])     ? $_POST['time_to']     : '');
            $capacity   = max(1, (int)(isset($_POST['capacity']) ? $_POST['capacity'] : 1));
            $postSlotId = (int)(isset($_POST['slot_id'])    ? $_POST['slot_id']     : 0);

            $formData = [
                'resource_id' => $resourceId,
                'slot_date'   => $slotDate,
                'time_from'   => $timeFrom,
                'time_to'     => $timeTo,
                'capacity'    => $capacity,
            ];

            if ($resourceId <= 0) {
                $error = 'Selezionare una risorsa.';
            } elseif (!$slotDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $slotDate)) {
                $error = 'Data non valida (YYYY-MM-DD).';
            } elseif (!$timeFrom || !preg_match('/^\d{2}:\d{2}$/', $timeFrom) ||
                      !$timeTo   || !preg_match('/^\d{2}:\d{2}$/', $timeTo)) {
                $error = 'Orario non valido (HH:MM).';
            } elseif ($timeFrom >= $timeTo) {
                $error = "L'ora di inizio deve essere precedente all'ora di fine.";
            } else {
                $slotStart = $slotDate . ' ' . $timeFrom . ':00';
                $slotEnd   = $slotDate . ' ' . $timeTo   . ':00';

                if ($postSlotId > 0) {
                    // Aggiornamento
                    $db->pquery(
                        "UPDATE atc_agenda_slots
                         SET resource_id = ?, slot_start = ?, slot_end = ?, capacity = ?
                         WHERE id = ? AND is_active = 1",
                        [$resourceId, $slotStart, $slotEnd, $capacity, $postSlotId]
                    );
                    $success = 'Slot aggiornato con successo.';
                } else {
                    // Inserimento — controlla duplicati
                    $dup = $db->pquery(
                        "SELECT id FROM atc_agenda_slots
                         WHERE resource_id = ? AND slot_start = ? AND is_active = 1",
                        [$resourceId, $slotStart]
                    );
                    if ($db->num_rows($dup) > 0) {
                        $error = 'Esiste già uno slot per questa risorsa in questo orario.';
                    } else {
                        $db->pquery(
                            "INSERT INTO atc_agenda_slots
                             (resource_id, slot_start, slot_end, capacity, booked_count, status, is_active)
                             VALUES (?, ?, ?, ?, 0, 'available', 1)",
                            [$resourceId, $slotStart, $slotEnd, $capacity]
                        );
                        $success  = 'Slot creato con successo.';
                        // Resetta solo gli orari per permettere inserimento rapido di slot multipli
                        $formData['time_from'] = '';
                        $formData['time_to']   = '';
                    }
                }
            }
        }

        // Tipi e risorse per i select del form
        $typesResult = $db->pquery(
            "SELECT id, code, name FROM atc_agenda_types WHERE is_active = 1 ORDER BY name", []
        );
        $agendaTypes = [];
        while ($row = $db->fetch_array($typesResult)) $agendaTypes[] = $row;

        $resResult = $db->pquery(
            "SELECT r.id, r.name,
                    t.code AS type_code, t.name AS type_name,
                    COALESCE(r.capacity_override, t.capacity_default) AS default_capacity
             FROM atc_agenda_resources r
             INNER JOIN atc_agenda_types t ON t.id = r.agenda_type_id
             WHERE r.is_active = 1 AND t.is_active = 1
             ORDER BY t.name, r.name",
            []
        );
        $resources = [];
        while ($row = $db->fetch_array($resResult)) $resources[] = $row;

        $viewer->assign('SHOW_SLOT_FORM',  true);
        $viewer->assign('SHOW_CSV_IMPORT', false);
        $viewer->assign('SLOT_ID',         $slotId ?: (isset($_POST['slot_id']) ? (int)$_POST['slot_id'] : 0));
        $viewer->assign('SLOT_FORM_DATA',  $formData);
        $viewer->assign('SLOT_FORM_ERROR', $error);
        $viewer->assign('SLOT_FORM_OK',    $success);
        $viewer->assign('AGENDA_TYPES',    $agendaTypes);
        $viewer->assign('RESOURCES',       $resources);
        $viewer->assign('MODULE',          'ATCAgenda');

        $viewer->view('List.tpl', 'ATCAgenda');
    }

    // =========================================================================
    // Import CSV
    // =========================================================================

    private function processCsvImport(Vtiger_Request $request, $db, $viewer) {
        $isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
        $result = null;
        $error  = null;

        if ($isPost) {
            if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
                $error = 'Nessun file caricato o errore durante il caricamento.';
            } else {
                $handle    = fopen($_FILES['csv_file']['tmp_name'], 'r');
                $created   = 0;
                $skipped   = 0;
                $rowErrors = [];
                $lineNum   = 0;

                while (($cols = fgetcsv($handle, 1000, ',')) !== false) {
                    $lineNum++;
                    // Salta intestazione se la prima colonna non è numerica
                    if ($lineNum === 1 && !is_numeric(trim($cols[0]))) continue;

                    if (count($cols) < 3) {
                        $rowErrors[] = "Riga $lineNum: almeno 3 colonne richieste (resource_id, slot_start, slot_end).";
                        continue;
                    }

                    $resId     = (int)trim($cols[0]);
                    $slotStart = trim(str_replace('T', ' ', $cols[1]));
                    $slotEnd   = trim(str_replace('T', ' ', $cols[2]));
                    $capacity  = isset($cols[3]) ? max(1, (int)trim($cols[3])) : 1;

                    if ($resId <= 0) {
                        $rowErrors[] = "Riga $lineNum: resource_id non valido.";
                        continue;
                    }
                    if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}/', $slotStart) ||
                        !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}/', $slotEnd)) {
                        $rowErrors[] = "Riga $lineNum: formato data/ora non valido (atteso YYYY-MM-DD HH:MM).";
                        continue;
                    }

                    // Controlla duplicati
                    $dup = $db->pquery(
                        "SELECT id FROM atc_agenda_slots
                         WHERE resource_id = ? AND slot_start = ? AND is_active = 1",
                        [$resId, $slotStart]
                    );
                    if ($db->num_rows($dup) > 0) {
                        $skipped++;
                        continue;
                    }

                    $db->pquery(
                        "INSERT INTO atc_agenda_slots
                         (resource_id, slot_start, slot_end, capacity, booked_count, status, is_active)
                         VALUES (?, ?, ?, ?, 0, 'available', 1)",
                        [$resId, $slotStart, $slotEnd, $capacity]
                    );
                    $created++;
                }
                fclose($handle);

                $result = [
                    'created'    => $created,
                    'skipped'    => $skipped,
                    'row_errors' => $rowErrors,
                ];
            }
        }

        $viewer->assign('SHOW_CSV_IMPORT', true);
        $viewer->assign('SHOW_SLOT_FORM',  false);
        $viewer->assign('CSV_RESULT',      $result);
        $viewer->assign('CSV_ERROR',       $error);
        $viewer->assign('RESOURCES',       []);
        $viewer->assign('MODULE',          'ATCAgenda');

        $viewer->view('List.tpl', 'ATCAgenda');
    }

    // =========================================================================
    // Genera slot ricorrenti
    // =========================================================================

    private function processGenerate(Vtiger_Request $request, $db, $viewer) {
        $isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
        $result = null;
        $error  = null;

        $typesResult = $db->pquery(
            "SELECT id, code, name FROM atc_agenda_types WHERE is_active = 1 ORDER BY name", []
        );
        $agendaTypes = [];
        while ($row = $db->fetch_array($typesResult)) $agendaTypes[] = $row;

        $resResult = $db->pquery(
            "SELECT r.id, r.name, r.capacity_override,
                    t.id AS type_id, t.code AS type_code, t.name AS type_name,
                    t.slot_duration_minutes, t.capacity_default,
                    COALESCE(r.capacity_override, t.capacity_default) AS effective_capacity
             FROM atc_agenda_resources r
             INNER JOIN atc_agenda_types t ON t.id = r.agenda_type_id
             WHERE r.is_active = 1 AND t.is_active = 1
             ORDER BY t.name, r.name",
            []
        );
        $resources = [];
        while ($row = $db->fetch_array($resResult)) $resources[] = $row;

        if ($isPost) {
            require_once dirname(__FILE__) . '/../AgendaManager.php';

            $resourceId = (int)(isset($_POST['resource_id']) ? $_POST['resource_id'] : 0);
            $dateFrom   = trim(isset($_POST['date_from'])  ? $_POST['date_from']  : '');
            $dateTo     = trim(isset($_POST['date_to'])    ? $_POST['date_to']    : '');
            $timeFrom   = trim(isset($_POST['time_from'])  ? $_POST['time_from']  : '');
            $timeTo     = trim(isset($_POST['time_to'])    ? $_POST['time_to']    : '');
            $daysOfWeek = (isset($_POST['days_of_week']) && is_array($_POST['days_of_week']))
                ? array_map('intval', $_POST['days_of_week']) : [];

            if ($resourceId <= 0)                                                        { $error = 'Selezionare una risorsa.'; }
            elseif (!$dateFrom || !$dateTo)                                              { $error = 'Data inizio e data fine sono obbligatorie.'; }
            elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) ||
                    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo))                      { $error = 'Formato data non valido — richiesto YYYY-MM-DD.'; }
            elseif ($dateFrom > $dateTo)                                                 { $error = 'La data di inizio deve essere precedente alla data di fine.'; }
            elseif (!$timeFrom || !$timeTo)                                              { $error = 'Ora inizio e ora fine sono obbligatorie.'; }
            elseif (!preg_match('/^\d{2}:\d{2}$/', $timeFrom) ||
                    !preg_match('/^\d{2}:\d{2}$/', $timeTo))                            { $error = 'Formato ora non valido — richiesto HH:MM.'; }
            elseif ($timeFrom >= $timeTo)                                                { $error = "L'ora di inizio deve essere precedente all'ora di fine."; }
            elseif (empty($daysOfWeek))                                                  { $error = 'Selezionare almeno un giorno della settimana.'; }
            else {
                $result = (new AgendaManager())->generateSlots(
                    $resourceId, $dateFrom, $dateTo, $timeFrom, $timeTo, $daysOfWeek
                );
            }
        }

        $formData = [
            'resource_id'  => $isPost ? (int)(isset($_POST['resource_id']) ? $_POST['resource_id'] : 0) : '',
            'date_from'    => $isPost ? (isset($_POST['date_from']) ? $_POST['date_from'] : '') : date('Y-m-d'),
            'date_to'      => $isPost ? (isset($_POST['date_to'])   ? $_POST['date_to']   : '') : date('Y-m-d', strtotime('+30 days')),
            'time_from'    => $isPost ? (isset($_POST['time_from']) ? $_POST['time_from'] : '') : '09:00',
            'time_to'      => $isPost ? (isset($_POST['time_to'])   ? $_POST['time_to']   : '') : '13:00',
            'days_of_week' => $isPost ? (isset($_POST['days_of_week']) ? array_map('intval', (array)$_POST['days_of_week']) : []) : [1, 2, 3, 4, 5],
        ];

        $viewer->assign('AGENDA_TYPES',    $agendaTypes);
        $viewer->assign('RESOURCES',       $resources);
        $viewer->assign('GENERATE_RESULT', $result);
        $viewer->assign('GENERATE_ERROR',  $error);
        $viewer->assign('IS_POST',         $isPost);
        $viewer->assign('FORM_DATA',       $formData);
        $viewer->assign('MODULE',          'ATCAgenda');

        $viewer->view('GenerateSlots.tpl', 'ATCAgenda');
    }
}
