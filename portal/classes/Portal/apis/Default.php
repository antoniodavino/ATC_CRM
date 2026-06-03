<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_Default_API {

	private static $portalConfigCache = null;

	protected static function loadDbConfig() {
		global $dbconfig;
		if (isset($dbconfig)) return;
		$crmRoot = realpath(__DIR__ . '/../../../../');
		if (file_exists($crmRoot . '/config.inc.php')) {
			$prevDir = getcwd();
			chdir($crmRoot);
			require_once $crmRoot . '/config.inc.php';
			chdir($prevDir);
		}
	}

	protected static function openDb() {
		global $dbconfig;
		self::loadDbConfig();
		$host = $dbconfig['db_server'] ?? 'localhost';
		$port = 3306;
		if (!empty($dbconfig['db_port'])) {
			$port = (int) ltrim($dbconfig['db_port'], ':');
			if ($port <= 0) $port = 3306;
		}
		$conn = new mysqli($host, $dbconfig['db_username'], $dbconfig['db_password'], $dbconfig['db_name'], $port);
		if ($conn->connect_errno) {
			throw new RuntimeException('DB connection failed: ' . $conn->connect_error);
		}
		return $conn;
	}

	protected static function errorResult($msg) {
		$r = new Portal_Response();
		$r->setResult(['success' => false, 'error' => $msg]);
		return $r;
	}

	protected static function err(Portal_Response $r, string $msg) {
		$r->setResult(['success' => false, 'error' => $msg]);
		return $r;
	}

	public static function getPortalConfig() {
		if (self::$portalConfigCache === null) {
			$configFile = __DIR__ . '/../../../portal-config.json';
			$raw = file_get_contents($configFile);
			if ($raw === false) {
				throw new Exception('portal-config.json non trovato');
			}
			if (substr($raw, 0, 3) === "\xEF\xBB\xBF") { $raw = substr($raw, 3); }
			self::$portalConfigCache = json_decode($raw, true);
			if (self::$portalConfigCache === null) {
				throw new Exception('portal-config.json non valido');
			}
		}
		return self::$portalConfigCache;
	}

	public function requireLogin() {
		return true;
	}

	public function process(Portal_Request $request) {
		$response = new Portal_Response();
		$response->setResult($request->getAll());
		return $response;
	}

	public function processResponse($module, $language=null) {
		if (empty($language)) {
			$language = Portal_Session::get('language'); // fix typo storico Vtiger
		}
		$moduleMeta = array();
		$currentMetaInfo = Portal_Session::get('moduleMeta');
		$cachedTs        = Portal_Session::get('moduleMetaTs');
		// Scade la cache dopo 30 minuti — forza il re-fetch di tutti i moduli
		if ($cachedTs && (time() - $cachedTs) >= 1800) {
			$currentMetaInfo = null;
		}
		if (isset($currentMetaInfo[$module])) {
			$recordMeta = $currentMetaInfo[$module];
		} else {
			$moduleMetaInfo = Vtiger_Connector::getInstance()->describeModule($module, $language);
			$moduleMeta[$module] = $moduleMetaInfo['describe']['fields'];
			$fieldInfo = array();
			$fieldInfo['labelField'] = $moduleMetaInfo['describe']['labelFields'];
			// For Leads module having two fields for name (firstname, lastname).
			if (strpos($fieldInfo['labelField'], ',')) {
				$labelFields = explode(',', $fieldInfo['labelField']);
				$fieldInfo['labelField'] = $labelFields[1];
			}
			if ($module == 'HelpDesk') {
				$fieldInfo['labelField'] = 'ticket_title';
			}
			if ($module == 'Documents') {
				$fieldInfo['labelField'] = 'notes_title';
			}
			foreach ($moduleMeta[$module] as $key => $value) {
				$fieldInfo['id']['label'] = 'id';
				$fieldInfo[$value['name']]['type'] = $value['type']['name'];
				$fieldInfo[$value['name']]['label'] = $value['label'];
				$fieldInfo[$value['name']]['editable'] = $value['editable'];
				if ($value['type']['name'] == 'picklist' || $value['type']['name'] == 'metricpicklist') {
					$fieldInfo[$value['name']]['picklistValues'] = $value['type']['picklistValues'];
				}
				if ($value['type']['name'] == 'multipicklist') {
					$fieldInfo[$value['name']]['picklistValues'] = $value['type']['picklistValues'];
				}
			}

			$identifierFieldLabel = $fieldInfo['labelField'];
			$fieldInfo['labelField'] = $fieldInfo[$identifierFieldLabel];
			$moduleMeta[$module] = $fieldInfo;
			Portal_Session::set('moduleMeta', $moduleMeta);
			Portal_Session::set('moduleMetaTs', time());
			$recordMeta = $moduleMeta[$module];
		}
		return $recordMeta;
	}

}
