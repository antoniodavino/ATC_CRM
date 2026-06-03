<?php
/**
 * ATCAgenda — Vista AJAX per lista comunicazioni di un ticket (lato CRM).
 * GET index.php?module=ATCAgenda&view=GetCommunications&record=<ticketId>
 * Risponde con JSON; non renderizza nessun layout HTML.
 */
class ATCAgenda_GetCommunications_View extends Vtiger_Index_View {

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
        header('Content-Type: application/json');

        $ticketId = (int)$request->get('record');
        if ($ticketId <= 0) {
            echo json_encode(['success' => false, 'error' => 'record mancante']);
            exit;
        }

        try {
            require_once 'modules/ATCAgenda/ATCCommunications.php';
            $rows = ATCCommunications::getByTicket($ticketId);

            // Per le proposte di slot, arricchisce gli ID con i dettagli dello slot
            $db = PearDatabase::getInstance();
            foreach ($rows as &$row) {
                if ($row['type'] !== 'slot_proposal') continue;
                $rawSlots = $row['payload']['slots'] ?? [];
                if (empty($rawSlots)) continue;

                $enriched = [];
                foreach ($rawSlots as $entry) {
                    // entry può essere un intero (nuovo formato) o già un oggetto (legacy)
                    $slotId = is_array($entry) ? (int)($entry['slot_id'] ?? 0) : (int)$entry;
                    if ($slotId <= 0) continue;
                    $r = $db->pquery(
                        "SELECT s.slot_start, s.slot_end, r.name AS resource_name
                         FROM atc_agenda_slots s
                         INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
                         WHERE s.id = ?",
                        [$slotId]
                    );
                    if ($db->num_rows($r) > 0) {
                        $sr    = $db->fetch_array($r);
                        $dt    = new DateTime($sr['slot_start']);
                        $dtEnd = new DateTime($sr['slot_end']);
                        $enriched[] = [
                            'slot_id'       => $slotId,
                            'resource_name' => $sr['resource_name'],
                            'date_label'    => $dt->format('d/m/Y'),
                            'time_from'     => $dt->format('H:i'),
                            'time_to'       => $dtEnd->format('H:i'),
                        ];
                    }
                }
                $row['payload']['slots'] = $enriched;
            }
            unset($row);

            // Calcola action_label per slot_proposal in base alle righe successive
            foreach ($rows as &$row) {
                if ($row['type'] !== 'slot_proposal') continue;
                if ($row['action_taken_at'] === null) {
                    $row['action_label'] = 'In attesa di risposta';
                } else {
                    $accepted = false;
                    foreach ($rows as $other) {
                        if ($other['type'] === 'slot_accepted' &&
                            $other['created_at'] >= $row['created_at']) {
                            $accepted = true;
                            break;
                        }
                    }
                    $date = (new DateTime($row['action_taken_at']))->format('d/m/Y H:i');
                    $row['action_label'] = $accepted
                        ? 'Accettato dal cittadino il ' . $date
                        : 'Rifiutato dal cittadino il ' . $date;
                }
            }
            unset($row);

            echo json_encode(['success' => true, 'communications' => $rows]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }
}
