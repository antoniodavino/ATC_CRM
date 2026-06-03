<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_CancelBooking_API extends Portal_Default_API {

	// requireLogin() = true (default): l'utente deve essere autenticato

	public function process(Portal_Request $request) {
		$bookingId = (int)$request->get('booking_id');
		$ticketId  = trim((string)$request->get('ticket_id')); // webservice id (es. '17x123')

		if ($bookingId <= 0) {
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
			return self::errorResult('Prenotazione non trovata o già annullata');
		}
		$slotId = (int)$row['slot_id'];

		// 2. Marca prenotazione come annullata
		$stmt = $conn->prepare(
			"UPDATE atc_agenda_bookings SET status = 'cancelled' WHERE id = ? AND status != 'cancelled'"
		);
		$stmt->bind_param('i', $bookingId);
		$stmt->execute();
		$affected = $stmt->affected_rows;
		$stmt->close();

		if ($affected === 0) {
			$conn->close();
			return self::errorResult('Impossibile annullare la prenotazione');
		}

		// 3. Decrementa slot e ricalcola status
		//    booked_count - 1 < capacity → available; >= capacity → full (quasi impossibile dopo decremento)
		$stmt = $conn->prepare(
			"UPDATE atc_agenda_slots
			 SET booked_count = GREATEST(0, booked_count - 1),
			     status       = IF(GREATEST(0, booked_count - 1) >= capacity, 'full', 'available')
			 WHERE id = ? AND status != 'blocked'"
		);
		$stmt->bind_param('i', $slotId);
		$stmt->execute();
		$stmt->close();

		// 3b. Comunicazione strutturata appointment_cancelled
		$parts       = explode('x', (string)$ticketId);
		$ticketCrmId = (count($parts) === 2 && (int)$parts[1] > 0) ? (int)$parts[1] : (int)$ticketId;
		if ($ticketCrmId > 0) {
			$stmt2 = $conn->prepare(
				"INSERT INTO atc_ticket_communications (ticket_id, type, payload, created_by, created_at)
				 VALUES (?, 'appointment_cancelled', '{}', 'cliente', NOW())"
			);
			$stmt2->bind_param('i', $ticketCrmId);
			$stmt2->execute();
			$stmt2->close();
		}

		$conn->close();

		// 4. Aggiorna stato ticket via connector CRM
		if ($ticketId !== '') {
			Vtiger_Connector::getInstance()->saveRecord('HelpDesk', ['ticketstatus' => 'Annullato'], $ticketId);
		}

		$response = new Portal_Response();
		$response->setResult(['success' => true]);
		return $response;
	}

}
