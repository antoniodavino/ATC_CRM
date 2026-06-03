<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_GetBooking_API extends Portal_Default_API {

	public function requireLogin() {
		return false;
	}

	private static function emptyResponse() {
		$r = new Portal_Response();
		$r->setResult(null);
		return $r;
	}

	public function process(Portal_Request $request) {
		$ticketWsId = trim((string)$request->get('ticket_id'));
		if ($ticketWsId === '') return self::emptyResponse();

		// Estrai CRM id dal webservice id (es. '17x123' → 123)
		$parts      = explode('x', $ticketWsId);
		$ticketCrmId = (count($parts) === 2 && (int)$parts[1] > 0) ? (int)$parts[1] : (int)$ticketWsId;
		if ($ticketCrmId <= 0) return self::emptyResponse();

		$conn = self::openDb();

		$stmt = $conn->prepare(
			"SELECT b.id          AS booking_id,
			        b.slot_id,
			        b.status      AS booking_status,
			        s.slot_start,
			        s.slot_end,
			        r.id          AS resource_id,
			        r.name        AS resource_name
			 FROM atc_agenda_bookings b
			 INNER JOIN atc_agenda_slots     s ON s.id = b.slot_id
			 INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
			 WHERE b.entity_type = 'HelpDesk'
			   AND b.entity_id   = ?
			   AND b.status     != 'cancelled'
			 ORDER BY b.created_at DESC
			 LIMIT 1"
		);
		$stmt->bind_param('i', $ticketCrmId);
		$stmt->execute();
		$row = $stmt->get_result()->fetch_assoc();
		$stmt->close();
		$conn->close();

		if (!$row) return self::emptyResponse();

		$days   = ['', 'lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato', 'domenica'];
		$months = ['', 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno',
		           'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];

		$dt    = new DateTime($row['slot_start']);
		$dtEnd = new DateTime($row['slot_end']);

		$dateLabel = $days[(int)$dt->format('N')] . ' ' .
		             (int)$dt->format('j') . ' ' .
		             $months[(int)$dt->format('n')] . ' ' .
		             $dt->format('Y');

		$response = new Portal_Response();
		$response->setResult([
			'booking_id'    => (int)$row['booking_id'],
			'slot_id'       => (int)$row['slot_id'],
			'resource_id'   => (int)$row['resource_id'],
			'resource_name' => $row['resource_name'],
			'slot_start'    => $row['slot_start'],
			'slot_end'      => $row['slot_end'],
			'date_label'    => $dateLabel,
			'time_from'     => $dt->format('H:i'),
			'time_to'       => $dtEnd->format('H:i'),
			'status'        => $row['booking_status'],
		]);
		return $response;
	}

}
