<?php
/**
 * Portal_AcceptSlot_API
 *
 * POST index.php?module=ATCAgenda&api=AcceptSlot
 *   ticket_id : webservice id (es. '17x14')
 *   comm_id   : ID riga atc_ticket_communications (slot_proposal)
 *   slot_id   : ID slot accettato
 */
class Portal_AcceptSlot_API extends Portal_Default_API {

    private static function ok(Portal_Response $r, array $data) {
        $r->setResult(array_merge(['success' => true], $data));
        return $r;
    }

    public function process(Portal_Request $request) {
        $response = new Portal_Response();

        try {
            return $this->doAccept($request, $response);
        } catch (\Throwable $e) {
            // Catches both Exception and PHP 8 Error — sempre HTTP 200 con JSON
            $response->setResult(['success' => false, 'error' => $e->getMessage()]);
            return $response;
        }
    }

    private function doAccept(Portal_Request $request, Portal_Response $response) {
        $ticketWsId  = trim((string)$request->get('ticket_id'));
        $commId      = (int)$request->get('comm_id');
        $newSlotId   = (int)$request->get('slot_id');

        $parts       = explode('x', $ticketWsId);
        $ticketCrmId = (count($parts) === 2 && (int)$parts[1] > 0)
                       ? (int)$parts[1]
                       : (int)$ticketWsId;

        if ($ticketCrmId <= 0 || $commId <= 0 || $newSlotId <= 0) {
            return self::err($response, 'Parametri non validi');
        }

        $conn = self::openDb();

        // 1. Verifica comunicazione slot_proposal non ancora gestita
        $stmt = $conn->prepare(
            "SELECT id, action_taken_at
             FROM atc_ticket_communications
             WHERE id = ? AND ticket_id = ? AND type = 'slot_proposal'"
        );
        $stmt->bind_param('ii', $commId, $ticketCrmId);
        $stmt->execute();
        $commRow = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$commRow) {
            $conn->close();
            return self::err($response, 'Comunicazione non trovata');
        }
        if ($commRow['action_taken_at'] !== null) {
            $conn->close();
            return self::err($response, 'Proposta già gestita');
        }

        // 2. Prenotazione attiva esistente?
        $stmt = $conn->prepare(
            "SELECT id, slot_id FROM atc_agenda_bookings
             WHERE entity_type = 'HelpDesk' AND entity_id = ? AND status != 'cancelled'
             ORDER BY created_at DESC LIMIT 1"
        );
        $stmt->bind_param('i', $ticketCrmId);
        $stmt->execute();
        $existingBooking = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // 3. Incrementa nuovo slot (atomico)
        $stmt = $conn->prepare(
            "UPDATE atc_agenda_slots
             SET booked_count = booked_count + 1,
                 status       = IF(booked_count + 1 >= capacity, 'full', 'available')
             WHERE id = ? AND is_active = 1 AND booked_count < capacity AND status != 'blocked'"
        );
        $stmt->bind_param('i', $newSlotId);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        if ($affected === 0) {
            $conn->close();
            return self::err($response, 'Slot non disponibile o al completo');
        }

        // 4. Dettagli nuovo slot
        $stmt = $conn->prepare(
            "SELECT s.slot_start, s.slot_end, r.name AS resource_name
             FROM atc_agenda_slots s
             INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
             WHERE s.id = ?"
        );
        $stmt->bind_param('i', $newSlotId);
        $stmt->execute();
        $newSlotRow = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$newSlotRow) {
            $conn->close();
            return self::err($response, 'Dettagli slot non trovati');
        }

        $dt    = new DateTime($newSlotRow['slot_start']);
        $dtEnd = new DateTime($newSlotRow['slot_end']);

        // 5. Sposta o crea prenotazione
        if ($existingBooking) {
            $oldSlotId = (int)$existingBooking['slot_id'];

            $stmt = $conn->prepare(
                "UPDATE atc_agenda_slots
                 SET booked_count = GREATEST(0, booked_count - 1),
                     status       = IF(GREATEST(0, booked_count - 1) >= capacity, 'full', 'available')
                 WHERE id = ? AND status != 'blocked'"
            );
            $stmt->bind_param('i', $oldSlotId);
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare(
                "UPDATE atc_agenda_bookings SET slot_id = ? WHERE id = ? AND status != 'cancelled'"
            );
            $existingBookingId = (int)$existingBooking['id'];
            $stmt->bind_param('ii', $newSlotId, $existingBookingId);
            $stmt->execute();
            $stmt->close();
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO atc_agenda_bookings
                 (slot_id, entity_type, entity_id, contact_id, status, created_at)
                 VALUES (?, 'HelpDesk', ?, 0, 'confirmed', NOW())"
            );
            $stmt->bind_param('ii', $newSlotId, $ticketCrmId);
            $stmt->execute();
            $stmt->close();
        }

        // 6. Marca proposal come gestita
        $stmt = $conn->prepare(
            "UPDATE atc_ticket_communications SET action_taken_at = NOW() WHERE id = ?"
        );
        $stmt->bind_param('i', $commId);
        $stmt->execute();
        $stmt->close();

        // 7. Registra comunicazione slot_accepted
        $payload = json_encode([
            'slot_id'       => $newSlotId,
            'resource_name' => $newSlotRow['resource_name'],
            'date_label'    => $dt->format('d/m/Y'),
            'time_from'     => $dt->format('H:i'),
            'time_to'       => $dtEnd->format('H:i'),
        ], JSON_UNESCAPED_UNICODE);

        $stmt = $conn->prepare(
            "INSERT INTO atc_ticket_communications
             (ticket_id, type, payload, created_by, created_at)
             VALUES (?, 'slot_accepted', ?, 'cliente', NOW())"
        );
        $stmt->bind_param('is', $ticketCrmId, $payload);
        $stmt->execute();
        $stmt->close();

        $conn->close(); // chiudi PRIMA del connector CRM (operazione lenta)

        // 8. Aggiorna descrizione ticket via CRM connector (non-fatale)
        try {
            $description = "Appuntamento confermato dal cliente\n" .
                           "Servizio: " . $newSlotRow['resource_name'] . "\n" .
                           "Data: "     . $dt->format('d/m/Y') . "\n" .
                           "Ora: "      . $dt->format('H:i') . "\x96" . $dtEnd->format('H:i');
            Vtiger_Connector::getInstance()->saveRecord(
                'HelpDesk',
                ['description' => $description],
                $ticketWsId
            );
        } catch (\Throwable $e) {
            // non blocca la risposta — la prenotazione è già salvata nel DB
        }

        return self::ok($response, [
            'resource_name' => $newSlotRow['resource_name'],
            'date_label'    => $dt->format('d/m/Y'),
            'time_from'     => $dt->format('H:i'),
            'time_to'       => $dtEnd->format('H:i'),
        ]);
    }
}
