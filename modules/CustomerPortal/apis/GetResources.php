<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_GetResources extends CustomerPortal_API_Abstract {

	function process(CustomerPortal_API_Request $request) {
		$response = new CustomerPortal_API_Response();
		global $adb;

		$agendaTypeCode = trim((string)$request->get('agenda_type_code'));

		if ($agendaTypeCode === '') {
			$response->setResult([]);
			return $response;
		}

		$sql = "SELECT r.id, r.name
		        FROM atc_agenda_resources r
		        INNER JOIN atc_agenda_types t ON t.id = r.agenda_type_id
		        WHERE t.code = ? AND r.is_active = 1 AND t.is_active = 1
		        ORDER BY r.name ASC";

		$result = $adb->pquery($sql, array($agendaTypeCode));

		$resources = [];
		while ($row = $adb->fetch_array($result)) {
			$resources[] = [
				'id'   => (int)$row['id'],
				'name' => $row['name'],
			];
		}

		$response->setResult($resources);
		return $response;
	}

}
