<?php
/**
 * ATCAgenda — Vista AJAX per azioni su prenotazione (sposta / annulla / proponi slot).
 * POST index.php?module=ATCAgenda&view=BookingAction
 *   action=move    : booking_id, new_slot_id, ticket_id
 *   action=cancel  : booking_id, ticket_id
 *   action=propose : ticket_id, slot_ids[] (max 3)
 * Risponde con JSON; non renderizza nessun layout HTML.
 */
class ATCAgenda_BookingAction_View extends Vtiger_Index_View {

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
            $action = (string)$request->get('op');
            switch ($action) {
                case 'move':
                    echo json_encode($this->moveBooking($request));
                    break;
                case 'cancel':
                    echo json_encode($this->cancelBooking($request));
                    break;
                case 'propose':
                    echo json_encode($this->proposeSlots($request));
                    break;
                default:
                    echo json_encode(['success' => false, 'error' => 'Azione non valida']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    // =========================================================================
    // Move
    // =========================================================================

    private function moveBooking(\Vtiger_Request $request) {
        $bookingId = (int)$request->get('booking_id');
        $newSlotId = (int)$request->get('new_slot_id');
        $ticketId  = (int)$request->get('ticket_id');

        if ($bookingId <= 0 || $newSlotId <= 0) {
            return ['success' => false, 'error' => 'Parametri non validi'];
        }

        $db = PearDatabase::getInstance();

        // Recupera prenotazione attiva
        $r = $db->pquery(
            "SELECT slot_id FROM atc_agenda_bookings WHERE id = ? AND status != 'cancelled'",
            [$bookingId]
        );
        if ($db->num_rows($r) === 0) {
            return ['success' => false, 'error' => 'Prenotazione non trovata'];
        }
        $oldSlotId = (int)$db->query_result($r, 0, 'slot_id');

        if ($oldSlotId === $newSlotId) {
            return ['success' => false, 'error' => 'Nuovo slot identico al precedente'];
        }

        // Dettagli vecchio slot per lo storico
        $r = $db->pquery(
            "SELECT s.slot_start, r.name AS resource_name
             FROM atc_agenda_slots s
             INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
             WHERE s.id = ?",
            [$oldSlotId]
        );
        $oldSlot = $db->num_rows($r) > 0 ? $db->fetch_array($r) : null;

        // Incrementa nuovo slot (atomico)
        $incrResult = $db->pquery(
            "UPDATE atc_agenda_slots
             SET booked_count = booked_count + 1,
                 status       = IF(booked_count + 1 >= capacity, 'full', 'available')
             WHERE id = ? AND is_active = 1 AND booked_count < capacity AND status != 'blocked'",
            [$newSlotId]
        );
        if ($db->getAffectedRowCount($incrResult) === 0) {
            return ['success' => false, 'error' => 'Nuovo slot non disponibile o al completo'];
        }

        // Dettagli nuovo slot
        $r = $db->pquery(
            "SELECT s.slot_start, s.slot_end, r.name AS resource_name
             FROM atc_agenda_slots s
             INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
             WHERE s.id = ?",
            [$newSlotId]
        );
        $newSlot = $db->num_rows($r) > 0 ? $db->fetch_array($r) : null;

        // Decrementa vecchio slot
        $db->pquery(
            "UPDATE atc_agenda_slots
             SET booked_count = GREATEST(0, booked_count - 1),
                 status       = IF(GREATEST(0, booked_count - 1) >= capacity, 'full', 'available')
             WHERE id = ? AND status != 'blocked'",
            [$oldSlotId]
        );

        // Aggiorna prenotazione
        $db->pquery(
            "UPDATE atc_agenda_bookings SET slot_id = ? WHERE id = ? AND status != 'cancelled'",
            [$newSlotId, $bookingId]
        );

        // Aggiorna descrizione ticket
        if ($ticketId > 0 && $oldSlot && $newSlot) {
            $oldDt = new DateTime($oldSlot['slot_start']);
            $newDt = new DateTime($newSlot['slot_start']);
            $today = new DateTime();

            $description =
                "Appuntamento prenotato\n" .
                "Servizio: " . $newSlot['resource_name'] . "\n" .
                "Data: "     . $newDt->format('d/m/Y') . "\n" .
                "Ora: "      . $newDt->format('H:i') . "\n\n" .
                "--- Storico modifiche ---\n" .
                "Modificato il " . $today->format('d/m/Y') . ": " .
                $oldDt->format('d/m/Y') . " " . $oldDt->format('H:i') . " → " .
                $newDt->format('d/m/Y') . " " . $newDt->format('H:i');

            $db->pquery(
                "UPDATE vtiger_troubletickets SET description = ? WHERE ticketid = ?",
                [$description, $ticketId]
            );
        }

        // Restituisce i dati aggiornati per la UI
        $days   = ['', 'lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato', 'domenica'];
        $months = ['', 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno',
                   'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];

        $dt    = new DateTime($newSlot['slot_start']);
        $dtEnd = new DateTime($newSlot['slot_end']);
        $dateLabel = $days[(int)$dt->format('N')] . ' ' .
                     (int)$dt->format('j') . ' ' .
                     $months[(int)$dt->format('n')] . ' ' .
                     $dt->format('Y');

        // Comunicazione strutturata
        if ($ticketId > 0) {
            require_once 'modules/ATCAgenda/ATCCommunications.php';
            $oldDateLabel = $oldSlot
                ? $days[(int)(new DateTime($oldSlot['slot_start']))->format('N')] . ' ' .
                  (int)(new DateTime($oldSlot['slot_start']))->format('j') . ' ' .
                  $months[(int)(new DateTime($oldSlot['slot_start']))->format('n')] . ' ' .
                  (new DateTime($oldSlot['slot_start']))->format('Y')
                : '';
            ATCCommunications::add($ticketId, 'appointment_modified', [
                'resource_name'  => $newSlot['resource_name'],
                'old_date_label' => $oldDateLabel,
                'old_time_from'  => $oldSlot ? (new DateTime($oldSlot['slot_start']))->format('H:i') : '',
                'new_date_label' => $dateLabel,
                'new_time_from'  => $dt->format('H:i'),
                'new_time_to'    => $dtEnd->format('H:i'),
            ], 'operatore');
        }

        return [
            'success'      => true,
            'date_label'   => $dateLabel,
            'time_from'    => $dt->format('H:i'),
            'time_to'      => $dtEnd->format('H:i'),
            'resource_name' => $newSlot['resource_name'],
        ];
    }

    // =========================================================================
    // Cancel
    // =========================================================================

    private function cancelBooking(\Vtiger_Request $request) {
        $bookingId = (int)$request->get('booking_id');
        $ticketId  = (int)$request->get('ticket_id');

        if ($bookingId <= 0) {
            return ['success' => false, 'error' => 'booking_id mancante'];
        }

        $db = PearDatabase::getInstance();

        // Recupera slot_id
        $r = $db->pquery(
            "SELECT slot_id FROM atc_agenda_bookings WHERE id = ? AND status != 'cancelled'",
            [$bookingId]
        );
        if ($db->num_rows($r) === 0) {
            return ['success' => false, 'error' => 'Prenotazione non trovata o già annullata'];
        }
        $slotId = (int)$db->query_result($r, 0, 'slot_id');

        // Marca come annullata
        $cancelResult = $db->pquery(
            "UPDATE atc_agenda_bookings SET status = 'cancelled' WHERE id = ? AND status != 'cancelled'",
            [$bookingId]
        );
        if ($db->getAffectedRowCount($cancelResult) === 0) {
            return ['success' => false, 'error' => 'Impossibile annullare la prenotazione'];
        }

        // Decrementa slot
        $db->pquery(
            "UPDATE atc_agenda_slots
             SET booked_count = GREATEST(0, booked_count - 1),
                 status       = IF(GREATEST(0, booked_count - 1) >= capacity, 'full', 'available')
             WHERE id = ? AND status != 'blocked'",
            [$slotId]
        );

        // Aggiorna stato ticket
        if ($ticketId > 0) {
            $db->pquery(
                "UPDATE vtiger_troubletickets SET status = 'Annullato' WHERE ticketid = ?",
                [$ticketId]
            );

            require_once 'modules/ATCAgenda/ATCCommunications.php';
            ATCCommunications::add($ticketId, 'appointment_cancelled', [], 'operatore');
        }

        return ['success' => true];
    }

    // =========================================================================
    // Propose
    // =========================================================================

    private function proposeSlots(\Vtiger_Request $request) {
        $ticketId    = (int)$request->get('ticket_id');
        $rawSlotIds  = isset($_POST['slot_ids']) ? (array)$_POST['slot_ids'] : [];
        $proposedIds = array_slice(
            array_filter(array_map('intval', $rawSlotIds)),
            0, 3
        );

        if ($ticketId <= 0 || empty($proposedIds)) {
            return ['success' => false, 'error' => 'Parametri non validi'];
        }

        $db = PearDatabase::getInstance();

        $placeholders = implode(',', array_fill(0, count($proposedIds), '?'));
        $r = $db->pquery(
            "SELECT s.id, s.slot_start, s.slot_end, r.name AS resource_name
             FROM atc_agenda_slots s
             INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
             WHERE s.id IN ($placeholders)
               AND s.is_active = 1
               AND s.booked_count < s.capacity
             ORDER BY s.slot_start ASC",
            $proposedIds
        );

        $days   = ['', 'lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato', 'domenica'];
        $months = ['', 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno',
                   'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];

        $lines = ['Slot alternativi proposti (scegliere uno):'];
        $n = 1;
        while ($row = $db->fetch_array($r)) {
            $dt    = new DateTime($row['slot_start']);
            $dtEnd = new DateTime($row['slot_end']);
            $dateLabel = $days[(int)$dt->format('N')] . ' ' .
                         (int)$dt->format('j') . ' ' .
                         $months[(int)$dt->format('n')] . ' ' .
                         $dt->format('Y');
            $lines[] = "$n. " . $row['resource_name'] . ' — ' .
                       $dateLabel . ' ' .
                       $dt->format('H:i') . '–' . $dtEnd->format('H:i');
            $n++;
        }

        if ($n === 1) {
            return ['success' => false, 'error' => 'Nessuno slot trovato'];
        }

        $today = new DateTime();
        $description = implode("\n", $lines) .
                       "\n\n(Proposta inviata il " . $today->format('d/m/Y') . ')';

        $db->pquery(
            "UPDATE vtiger_troubletickets SET description = ? WHERE ticketid = ?",
            [$description, $ticketId]
        );

        require_once 'modules/ATCAgenda/ATCCommunications.php';
        ATCCommunications::add($ticketId, 'slot_proposal', json_encode([
            'slots'   => $proposedIds,
            'message' => 'Il comune propone i seguenti slot alternativi',
        ], JSON_UNESCAPED_UNICODE), 'comune');

        return [
            'success' => true,
            'message' => ($n - 1) . ' slot proposti salvati nel ticket.',
        ];
    }
}
