<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_MoveBooking_API extends Portal_Default_API {

	// requireLogin() = true (default): l'utente deve essere autenticato

	public function process(Portal_Request $request) {
		$bookingId = (int)$request->get('booking_id');
		$newSlotId = (int)$request->get('new_slot_id');
		$ticketId  = trim((string)$request->get('ticket_id')); // webservice id (es. '17x123')
		$newTitle  = trim((string)$request->get('new_title'));

		if ($bookingId <= 0 || $newSlotId <= 0) {
			return self::errorResult('Parametri non validi');
		}

		$conn = self::openDb();

		// 1. Recupera prenotazione attiva
		$stmt = $conn->prepare(
			"SELECT slot_id FROM atc_agenda_bookings WHERE id = ? AND status != 'cancelled'"
		);
		$stmt->bind_param('i', $bookingId);
		$stmt->execute();
		$row = $stmt->get_result()->fetch_assoc();
		$stmt->close();

		if (!$row) {
			$conn->close();
			return self::errorResult('Prenotazione non trovata');
		}
		$oldSlotId = (int)$row['slot_id'];

		// Leggi dettagli vecchio slot per lo storico
		$stmt = $conn->prepare(
			"SELECT s.slot_start, r.name AS resource_name
			 FROM atc_agenda_slots s
			 INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
			 WHERE s.id = ?"
		);
		$stmt->bind_param('i', $oldSlotId);
		$stmt->execute();
		$oldSlot = $stmt->get_result()->fetch_assoc();
		$stmt->close();

		if ($oldSlotId === $newSlotId) {
			$conn->close();
			return self::errorResult('Il nuovo slot è lo stesso del precedente');
		}

		// 2. Incrementa nuovo slot (atomico: solo se disponibile)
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
			return self::errorResult('Nuovo slot non disponibile o al completo');
		}

		// Leggi dettagli nuovo slot per la descrizione
		$stmt = $conn->prepare(
			"SELECT s.slot_start, r.name AS resource_name
			 FROM atc_agenda_slots s
			 INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
			 WHERE s.id = ?"
		);
		$stmt->bind_param('i', $newSlotId);
		$stmt->execute();
		$newSlot = $stmt->get_result()->fetch_assoc();
		$stmt->close();

		// 3. Decrementa vecchio slot e ricalcola status
		$stmt = $conn->prepare(
			"UPDATE atc_agenda_slots
			 SET booked_count = GREATEST(0, booked_count - 1),
			     status       = IF(GREATEST(0, booked_count - 1) >= capacity, 'full', 'available')
			 WHERE id = ? AND status != 'blocked'"
		);
		$stmt->bind_param('i', $oldSlotId);
		$stmt->execute();
		$stmt->close();

		// 4. Aggiorna prenotazione
		$stmt = $conn->prepare(
			"UPDATE atc_agenda_bookings SET slot_id = ? WHERE id = ? AND status != 'cancelled'"
		);
		$stmt->bind_param('ii', $newSlotId, $bookingId);
		$stmt->execute();
		$stmt->close();

		// 4b. Comunicazione strutturata appointment_modified
		$parts       = explode('x', (string)$ticketId);
		$ticketCrmId = (count($parts) === 2 && (int)$parts[1] > 0) ? (int)$parts[1] : (int)$ticketId;
		if ($ticketCrmId > 0 && $oldSlot && $newSlot) {
			$oldDt2 = new DateTime($oldSlot['slot_start']);
			$newDt2 = new DateTime($newSlot['slot_start']);
			$commPayload = json_encode([
				'resource_name'  => $newSlot['resource_name'],
				'old_date_label' => $oldDt2->format('d/m/Y'),
				'old_time_from'  => $oldDt2->format('H:i'),
				'new_date_label' => $newDt2->format('d/m/Y'),
				'new_time_from'  => $newDt2->format('H:i'),
			], JSON_UNESCAPED_UNICODE);
			$stmt2 = $conn->prepare(
				"INSERT INTO atc_ticket_communications (ticket_id, type, payload, created_by, created_at)
				 VALUES (?, 'appointment_modified', ?, 'cliente', NOW())"
			);
			$stmt2->bind_param('is', $ticketCrmId, $commPayload);
			$stmt2->execute();
			$stmt2->close();
		}

		$conn->close();

		// 5. Aggiorna titolo e descrizione ticket via connector CRM
		if ($ticketId !== '') {
			$values = [];

			if ($newTitle !== '') {
				$values['ticket_title'] = $newTitle;
			}

			if ($newSlot && $oldSlot) {
				$oldDt = new DateTime($oldSlot['slot_start']);
				$newDt = new DateTime($newSlot['slot_start']);
				$today = new DateTime();

				$values['description'] =
					"Appuntamento prenotato\n" .
					"Servizio: " . $newSlot['resource_name'] . "\n" .
					"Data: "     . $newDt->format('d/m/Y') . "\n" .
					"Ora: "      . $newDt->format('H:i') . "\n\n" .
					"--- Storico modifiche ---\n" .
					"Modificato il " . $today->format('d/m/Y') . ": " .
					$oldDt->format('d/m/Y') . " " . $oldDt->format('H:i') . " → " .
					$newDt->format('d/m/Y') . " " . $newDt->format('H:i');
			}

			if (!empty($values)) {
				Vtiger_Connector::getInstance()->saveRecord('HelpDesk', $values, $ticketId);
			}
		}

		$response = new Portal_Response();
		$response->setResult(['success' => true]);
		return $response;
	}

}
