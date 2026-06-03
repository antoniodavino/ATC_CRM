<?php
/**
 * ATCAgenda — Vista AJAX per dettaglio e slot prenotazione.
 * GET  index.php?module=ATCAgenda&view=GetBookingDetail&record=<ticketCrmId>
 * GET  index.php?module=ATCAgenda&view=GetBookingDetail&mode=slots&resource_id=X&date_from=Y&date_to=Z
 * Risponde con JSON; non renderizza nessun layout HTML.
 */
class ATCAgenda_GetBookingDetail_View extends Vtiger_Index_View {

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
        $mode = (string)$request->get('mode');

        try {
            if ($mode === 'slots') {
                echo json_encode($this->getSlots($request));
            } else {
                echo json_encode($this->getBooking($request));
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    private function getBooking(\Vtiger_Request $request) {
        $ticketId = (int)$request->get('record');
        if ($ticketId <= 0) {
            return ['success' => false, 'error' => 'Record ID mancante'];
        }

        $db = PearDatabase::getInstance();
        $result = $db->pquery(
            "SELECT b.id, b.slot_id, b.status,
                    s.slot_start, s.slot_end,
                    r.id AS resource_id, r.name AS resource_name, r.agenda_type_id
             FROM atc_agenda_bookings b
             INNER JOIN atc_agenda_slots     s ON s.id = b.slot_id
             INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
             WHERE b.entity_type = 'HelpDesk'
               AND b.entity_id   = ?
               AND b.status     != 'cancelled'
             ORDER BY b.created_at DESC
             LIMIT 1",
            [$ticketId]
        );

        if ($db->num_rows($result) === 0) {
            return ['success' => true, 'booking' => null];
        }

        $row = $db->fetch_array($result);

        $days   = ['', 'lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato', 'domenica'];
        $months = ['', 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno',
                   'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];

        $dt    = new DateTime($row['slot_start']);
        $dtEnd = new DateTime($row['slot_end']);

        $dateLabel = $days[(int)$dt->format('N')] . ' ' .
                     (int)$dt->format('j') . ' ' .
                     $months[(int)$dt->format('n')] . ' ' .
                     $dt->format('Y');

        return [
            'success' => true,
            'booking' => [
                'id'             => (int)$row['id'],
                'slot_id'        => (int)$row['slot_id'],
                'status'         => $row['status'],
                'resource_id'    => (int)$row['resource_id'],
                'resource_name'  => $row['resource_name'],
                'agenda_type_id' => (int)$row['agenda_type_id'],
                'slot_start'     => $row['slot_start'],
                'slot_end'       => $row['slot_end'],
                'date_label'     => $dateLabel,
                'time_from'      => $dt->format('H:i'),
                'time_to'        => $dtEnd->format('H:i'),
            ],
        ];
    }

    private function getSlots(\Vtiger_Request $request) {
        $resourceId = (int)$request->get('resource_id');
        $dateFrom   = (string)$request->get('date_from') ?: date('Y-m-d');
        $dateTo     = (string)$request->get('date_to')   ?: date('Y-m-d', strtotime('+30 days'));

        if ($resourceId <= 0) {
            return ['success' => false, 'error' => 'resource_id mancante'];
        }

        $db = PearDatabase::getInstance();
        $result = $db->pquery(
            "SELECT s.id, s.slot_start, s.slot_end,
                    (s.capacity - s.booked_count) AS disponibili
             FROM atc_agenda_slots s
             WHERE s.resource_id  = ?
               AND s.is_active    = 1
               AND s.status       = 'available'
               AND s.booked_count < s.capacity
               AND s.slot_start BETWEEN ? AND ?
             ORDER BY s.slot_start ASC
             LIMIT 200",
            [$resourceId, $dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']
        );

        $slots = [];
        while ($row = $db->fetch_array($result)) {
            $dt    = new DateTime($row['slot_start']);
            $dtEnd = new DateTime($row['slot_end']);
            $slots[] = [
                'id'          => (int)$row['id'],
                'slot_start'  => $row['slot_start'],
                'date'        => $dt->format('Y-m-d'),
                'date_label'  => $dt->format('d/m/Y'),
                'time_from'   => $dt->format('H:i'),
                'time_to'     => $dtEnd->format('H:i'),
                'disponibili' => (int)$row['disponibili'],
            ];
        }

        return ['success' => true, 'slots' => $slots];
    }
}
