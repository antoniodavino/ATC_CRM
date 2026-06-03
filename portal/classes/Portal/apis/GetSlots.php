<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_GetSlots_API extends Portal_Default_API {

	public function requireLogin() {
		return false;
	}

	public function process(Portal_Request $request) {
		header('Cache-Control: no-cache, no-store');
		$resourceId = (int)$request->get('resource_id');
		$dateFrom   = trim((string)$request->get('date_from'));
		$dateTo     = trim((string)$request->get('date_to'));

		if ($resourceId <= 0 || $dateFrom === '' || $dateTo === '') {
			$response = new Portal_Response();
			$response->setResult([]);
			return $response;
		}

		if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) ||
		    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
			$response = new Portal_Response();
			$response->setResult([]);
			return $response;
		}

		$conn = self::openDb();

		$dateFromFull = $dateFrom . ' 00:00:00';
		$dateToFull   = $dateTo   . ' 23:59:59';

		$stmt = $conn->prepare(
			"SELECT s.id, s.slot_start, s.slot_end, s.capacity, s.booked_count,
			        (s.capacity - s.booked_count) AS available_seats
			 FROM atc_agenda_slots s
			 INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
			 WHERE s.resource_id = ?
			   AND s.status      = 'available'
			   AND s.is_active   = 1
			   AND r.is_active   = 1
			   AND s.booked_count < s.capacity
			   AND s.slot_start >= ?
			   AND s.slot_start <= ?
			 ORDER BY s.slot_start ASC"
		);
		$stmt->bind_param('iss', $resourceId, $dateFromFull, $dateToFull);
		$stmt->execute();
		$result = $stmt->get_result();

		$slots = [];
		while ($row = $result->fetch_assoc()) {
			$slots[] = [
				'id'              => (int)$row['id'],
				'slot_start'      => $row['slot_start'],
				'slot_end'        => $row['slot_end'],
				'capacity'        => (int)$row['capacity'],
				'booked_count'    => (int)$row['booked_count'],
				'available_seats' => (int)$row['available_seats'],
			];
		}

		$stmt->close();
		$conn->close();

		$response = new Portal_Response();
		$response->setResult($slots);
		return $response;
	}

}
