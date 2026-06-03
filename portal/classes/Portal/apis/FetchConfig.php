<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_FetchConfig_API extends Portal_Default_API {

	public function process(Portal_Request $request) {
		header('Cache-Control: private, max-age=600');
		$response = new Portal_Response();

		try {
			$config = self::getPortalConfig();
			$response->setResult(isset($config['portal']) ? $config['portal'] : []);
		} catch (Exception $e) {
			$response->setResult([]);
		}

		return $response;
	}

}
