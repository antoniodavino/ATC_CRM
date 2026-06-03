<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_GetSlots extends CustomerPortal_API_Abstract {

	function process(CustomerPortal_API_Request $request) {
		$response = new CustomerPortal_API_Response();
		global $adb;

		$resourceId = (int)$request->get('resource_id');
		$dateFrom   = trim((string)$request->get('date_from'));
		$dateTo     = trim((string)$request->get('date_to'));

		if ($resourceId <= 0 || $dateFrom === '' || $dateTo === '') {
			$response->setResult([]);
			return $response;
		}

		if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) ||
		    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
			$response->setResult([]);
			return $response;
		}

		$dateFromFull = $dateFrom . ' 00:00:00';
		$dateToFull   = $dateTo   . ' 23:59:59';

		$sql = "SELECT s.id, s.slot_start, s.slot_end, s.capacity, s.booked_count,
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
		        ORDER BY s.slot_start ASC";

		$result = $adb->pquery($sql, array($resourceId, $dateFromFull, $dateToFull));

		$slots = [];
		while ($row = $adb->fetch_array($result)) {
			$slots[] = [
				'id'              => (int)$row['id'],
				'slot_start'      => $row['slot_start'],
				'slot_end'        => $row['slot_end'],
				'capacity'        => (int)$row['capacity'],
				'booked_count'    => (int)$row['booked_count'],
				'available_seats' => (int)$row['available_seats'],
			];
		}

		$response->setResult($slots);
		return $response;
	}

}
