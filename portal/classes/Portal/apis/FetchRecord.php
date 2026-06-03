<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_FetchRecord_API extends Portal_Default_API {

	public function process(Portal_Request $request) {

		$module = $request->getModule();
		$language = $request->getLanguage();
		if (null !== ($request->get('parentId'))) {
			$parentId = $request->get('parentId');
			$result = Vtiger_Connector::getInstance()->fetchRecord($request->get('id'), $module, $parentId);
		} else {
			$result = Vtiger_Connector::getInstance()->fetchRecord($request->get('id'), $module, '');
		}

		$response = new Portal_Response();
		$response->setResult($this->processRecordResponse($result, $module, $language));
		return $response;
	}

	public function processRecordResponse($result, $module, $language) {
		$moduleMeta = array();
		$recordMeta = parent::processResponse($module, $language);
		$editFieldNames = array();
		if (!empty($result) && isset($result['record'])) {
			$docExists = false;
			foreach ($result['record'] as $key => $value) {
				$result['record']['identifierName'] = $recordMeta['labelField'];
				$fieldType = $recordMeta[$key]['type'] ?? '';
				$name = $recordMeta[$key]['label'] ?? $key;
				$editFieldNames[$key] = $name;
				if ($fieldType == 'double' || $fieldType == 'currency') {
					$value = round($value, 2);
				}
				if ($fieldType == 'picklist' || $fieldType == 'metricpicklist') {
					foreach (($recordMeta[$key]['picklistValues'] ?? []) as $key1 => $value1) {
						if ($module == 'HelpDesk' && $key == 'ticketstatus') {
							$result['HelpDesk']['isStatusEditable'] = $recordMeta[$key]['editable'] ?? false;
							if ($value1['value'] == 'Closed') {
								$result['HelpDesk']['closeLabel'] = $value1['label'];
							}
						}

						if ($module == 'Quotes' && $key == 'quotestage') {
							if ($value1['value'] == 'Accepted') {
								$result['Quotes']['acceptLabel'] = $value1['label'];
							}
						}
						if ($result['record'][$key] == $value1['value']) {

							if ($module == 'HelpDesk' && $key == 'ticketstatus' && $value == 'Closed') {
								$result['HelpDesk']['status'] = 'Closed';
							}
							if ($module == 'HelpDesk' && $key == 'ticketstatus' && $value !== 'Closed') {
								$result['HelpDesk']['status'] = 'Open';
							}

							if ($module == 'Quotes' && $key == 'quotestage' && $value == 'Accepted') {
								$result['Quotes']['stage'] = 'Accepted';
							}
							if ($module == 'Quotes' && $key == 'quotestage' && $value !== 'Accepted') {
								$result['Quotes']['stage'] = 'Created';
							}
							$value = $value1['label'];
						}
					}
				}
				if ($fieldType == 'multipicklist') {
					$value = str_replace(' |##| ', ",", $value);
				}
				if ($fieldType == 'text') {
					$value = strip_tags($value);
					$value = preg_replace('/<br(\s+)?\/?>/i', "\n", $value);
				}
				if ($fieldType == 'boolean') {
					$value = $value == 1 ? "Yes" : "No";
				}
				if ($fieldType == 'integer' && $module == "Documents" && $key == 'filesize') {
					$value = round(($value / 1024), 2).'KB';
				}
				if ($fieldType == 'string' && $key == 'filelocationtype' && $module == 'Documents') {
					if ($value !== '' && $value == "I") {
						$value = "Internal";
					}
					if ($value !== '' && $value == "E") {
						$value = "External";
					}
				}
				if ($fieldType == 'file' && $key == 'filename' && $module == 'Documents') {
					$docExists = ($value !== '');
				}

				if ($fieldType == 'reference') {
					$result[$module]['referenceFields'][$name] = $value;
					if (is_string($value) && preg_match('/^\d+x(\d+)$/', $value, $m)) {
						$resolved = self::resolveEntityLabel((int)$m[1]);
						if ($resolved !== null) $value = $resolved;
					}
				}

				if ($fieldType == 'string') {
					$value = strip_tags($value);
				}

				if ($key !== 'id') {
					$result['record'][$name] = $value;
					unset($result['record'][$key]);
				}
				if (is_array($value)) {
					$result['record'][$name] = $value['label'] ?? reset($value);
					unset($result['record'][$key]);
				}
				if ($docExists && $module == 'Documents') {
					$result['record']['documentExists'] = true;
				}
			}
			$result['editLabels'] = $editFieldNames;
		}
		return $result;
	}

	private static function resolveEntityLabel($crmid) {
		try {
			$conn = self::openDb();
			$stmt = $conn->prepare(
				'SELECT label FROM vtiger_crmentity WHERE crmid = ? AND deleted = 0 LIMIT 1'
			);
			if (!$stmt) return null;
			$stmt->bind_param('i', $crmid);
			$stmt->execute();
			$result = $stmt->get_result();
			$row = $result->fetch_assoc();
			$stmt->close();
			return ($row && $row['label'] !== '') ? $row['label'] : null;
		} catch (Exception $e) {
			return null;
		}
	}

}
