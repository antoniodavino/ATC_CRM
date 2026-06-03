<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_SaveRecord_API extends Portal_Default_API {

	public function process(Portal_Request $request) {
		$module = $request->getModule();
		$requestParams = $request->get('record');
		$recordId = $request->get('recordId');
		if ($module == 'Contacts') {
			$recordId = Portal_Session::get('contact_id');
		}
		if ($module == 'Accounts') {
			$recordId = Portal_Session::get('parent_id');
		}

		// Estrai campi agenda prima di passare a Vtiger (non sono campi CRM reali)
		$agendaSlotId = 0;
		if (!empty($requestParams['agenda_slot_id'])) {
			$agendaSlotId = (int)$requestParams['agenda_slot_id'];
		}
		unset($requestParams['agenda_slot_id'], $requestParams['agenda_resource_id']);

		$result = Vtiger_Connector::getInstance()->saveRecord($module, $requestParams, $recordId);

		// Prenota lo slot se è un nuovo ticket HelpDesk con slot selezionato
		if ($agendaSlotId > 0 && $module === 'HelpDesk' && !$recordId) {
			// L'id restituito è un webservice id tipo "17x123"; il CRM id è la parte dopo la "x"
			$ticketId = 0;
			if (is_array($result) && isset($result['record']['id'])) {
				$wsId  = $result['record']['id'];
				$parts = explode('x', $wsId);
				if (count($parts) === 2 && (int)$parts[1] > 0) {
					$ticketId = (int)$parts[1];
				}
			}
			if ($ticketId > 0) {
				$contactId = (int)Portal_Session::get('contact_id');
				self::bookSlot($agendaSlotId, 'HelpDesk', $ticketId, $contactId);
			}
		}

		$response = new Portal_Response();
		$response->setResult($result);

		return $response;
	}

	// -------------------------------------------------------------------------
	// Booking diretto via mysqli — AgendaManager dipende da PearDatabase che
	// non è disponibile nel contesto portale.
	// -------------------------------------------------------------------------

	/**
	 * Prenota uno slot in modo atomico e registra in atc_agenda_bookings.
	 * Replica la logica di AgendaManager::bookSlot() usando mysqli diretto
	 * perché PearDatabase non è disponibile nel contesto portale.
	 */
	private static function bookSlot($slotId, $entityType, $entityId, $contactId) {
		$conn = self::openDb();

		// 1. Verifica disponibilità
		$chk = $conn->prepare(
			"SELECT capacity, booked_count, status
			 FROM atc_agenda_slots
			 WHERE id = ? AND is_active = 1"
		);
		$chk->bind_param('i', $slotId);
		$chk->execute();
		$chkRes = $chk->get_result();
		if ($chkRes->num_rows === 0) {
			$chk->close();
			$conn->close();
			return;
		}
		$slot = $chkRes->fetch_assoc();
		$chk->close();

		if ($slot['status'] === 'blocked' ||
		    $slot['status'] === 'full'    ||
		    (int)$slot['booked_count'] >= (int)$slot['capacity']) {
			$conn->close();
			return;
		}

		// 2. UPDATE atomico: incrementa solo se ancora disponibile
		$upd = $conn->prepare(
			"UPDATE atc_agenda_slots
			 SET booked_count = booked_count + 1,
			     status       = IF(booked_count + 1 >= capacity, 'full', 'available')
			 WHERE id = ? AND is_active = 1 AND booked_count < capacity AND status != 'blocked'"
		);
		$upd->bind_param('i', $slotId);
		$upd->execute();
		$affected = $upd->affected_rows;
		$upd->close();

		if ($affected === 0) {
			$conn->close();
			return;
		}

		// 3. Inserisci prenotazione
		$ins = $conn->prepare(
			"INSERT INTO atc_agenda_bookings
			    (slot_id, entity_type, entity_id, contact_id, status, notes, created_at)
			 VALUES (?, ?, ?, ?, 'confirmed', '', NOW())"
		);
		$ins->bind_param('isii', $slotId, $entityType, $entityId, $contactId);
		$ins->execute();
		$ins->close();

		// 4. Comunicazione appointment_confirmed
		$slotInfo = $conn->prepare(
			"SELECT s.slot_start, s.slot_end, r.name AS resource_name
			 FROM atc_agenda_slots s
			 INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
			 WHERE s.id = ?"
		);
		$slotInfo->bind_param('i', $slotId);
		$slotInfo->execute();
		$slotRow = $slotInfo->get_result()->fetch_assoc();
		$slotInfo->close();

		if ($slotRow && $entityType === 'HelpDesk') {
			$dt    = new DateTime($slotRow['slot_start']);
			$dtEnd = new DateTime($slotRow['slot_end']);
			$commPayload = json_encode([
				'resource_name' => $slotRow['resource_name'],
				'date_label'    => $dt->format('d/m/Y'),
				'time_from'     => $dt->format('H:i'),
				'time_to'       => $dtEnd->format('H:i'),
			], JSON_UNESCAPED_UNICODE);
			$commStmt = $conn->prepare(
				"INSERT INTO atc_ticket_communications (ticket_id, type, payload, created_by, created_at)
				 VALUES (?, 'appointment_confirmed', ?, 'cliente', NOW())"
			);
			$commStmt->bind_param('is', $entityId, $commPayload);
			$commStmt->execute();
			$commStmt->close();
		}

		$conn->close();
	}

}
