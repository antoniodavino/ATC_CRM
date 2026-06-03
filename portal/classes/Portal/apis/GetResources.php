<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_GetResources_API extends Portal_Default_API {

	public function requireLogin() {
		return false;
	}

	public function process(Portal_Request $request) {
		header('Cache-Control: private, max-age=300');
		$agendaTypeCode = trim((string)$request->get('agenda_type_code'));

		if ($agendaTypeCode === '') {
			$response = new Portal_Response();
			$response->setResult([]);
			return $response;
		}

		$response   = new Portal_Response();
		$cacheKey   = 'atc_resources_cache_' . $agendaTypeCode;
		$cacheTsKey = 'atc_resources_cache_ts_' . $agendaTypeCode;
		$TTL        = 300;

		$cached   = Portal_Session::get($cacheKey);
		$cachedTs = Portal_Session::get($cacheTsKey);
		if ($cached !== null && $cachedTs && (time() - $cachedTs) < $TTL) {
			$response->setResult($cached);
			return $response;
		}

		$conn = self::openDb();

		$stmt = $conn->prepare(
			"SELECT r.id, r.name
			 FROM atc_agenda_resources r
			 INNER JOIN atc_agenda_types t ON t.id = r.agenda_type_id
			 WHERE t.code = ? AND r.is_active = 1 AND t.is_active = 1
			 ORDER BY r.name ASC
			 LIMIT 100"
		);
		$stmt->bind_param('s', $agendaTypeCode);
		$stmt->execute();
		$result = $stmt->get_result();

		$resources = [];
		while ($row = $result->fetch_assoc()) {
			$resources[] = ['id' => (int)$row['id'], 'name' => $row['name']];
		}

		$stmt->close();
		$conn->close();

		$response->setResult($resources);
		Portal_Session::set($cacheKey, $resources);
		Portal_Session::set($cacheTsKey, time());
		return $response;
	}

}
