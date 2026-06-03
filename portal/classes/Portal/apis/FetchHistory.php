<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_FetchHistory_API extends Portal_Default_API {

	public function process(Portal_Request $request) {
		$module = $request->getModule();
		$pageNo = $request->get('page');
		$language = $request->getLanguage();
		$pageLimit = $request->get('pageLimit');
		$parentId = $request->get('parentId');
		$parent = ($parentId !== '') ? $parentId : null;
		if (empty($pageNo)) {
			$pageNo = 0;
		}
		if (empty($pageLimit)) {
			$pageLimit = 10;
		}
		$result = Vtiger_Connector::getInstance()->fetchHistory($module, $request->get('id'), $pageNo, $pageLimit, $parent);
		$response = new Portal_Response();
		$response->setResult($this->processHistoryResponse($result, $module, $language));

		return $response;
	}

	public function processHistoryResponse($result, $module, $language) {
		$recordMeta = parent::processResponse($module, $language);
		$history = null;
		if (!empty($result['history'])) {
			$history = array();
			foreach ($result['history'] as $key => $valueArray) {
				$status = $valueArray['status'];
				if ($valueArray['values']) {
					$new = array();
					$new['modifiedtime'] = $valueArray['modifiedtime'];
					$createCount = 0;
					$updateCount = 0;
					foreach ($valueArray['values'] as $fieldname => $values) {
						$fieldType = $recordMeta[$fieldname]['type'] ?? '';
						if ($fieldType == 'picklist') {
							foreach (($recordMeta[$fieldname]['picklistValues'] ?? []) as $labelValue => $label) {
								if (!empty($values['previous']) && $values['previous'] == $label['value']) {
									$values['previous'] = $label['label'];
								}
								if (!empty($values['current']) && $values['current'] == $label['value']) {
									$values['current'] = $label['label'];
								}
							}
						}
						if ($fieldType == 'multipicklist') {
							if (!empty($values['previous'])) {
								$values['previous'] = str_replace(' |##| ', ',', $values['previous']);
							}
							if ($values['previous'] == 0) {
								$values['previous'] = '';
							}
							if (!empty($values['current'])) {
								$values['current'] = str_replace(' |##| ', ',', $values['current']);
							}
						}
						if ($fieldType == 'text' || $fieldType == 'string') {
							if (!empty($values['previous'])) {
								if ($values['previous'] == 0) {
									$values['previous'] = '';
								}
							}
						}

						if ($fieldType == 'date') {
							if ($values['current'] == '') {
								$values['previous'] = '';
							}
						}

						if ($fieldType == 'url') {
							if (!empty($values['previous'])) {
								if ($values['previous'] == 0) {
									$values['previous'] = '';
								}
							}
						}

						if ($fieldType == 'time') {
							if ($values['current'] == '') {
								$values['previous'] = '';
							}
						}

						if ($fieldType == 'phone') {
							if ($values['current'] == '') {
								$values['previous'] = '';
							}
						}

						if ($fieldType == 'email') {
							if (!empty($values['previous'])) {
								if ($values['previous'] == 0) {
									$values['previous'] = '';
								}
							}
						}

						if ($fieldType == 'double' || $fieldType == 'currency') {
							if (!empty($values['previous'])) {
								$values['previous'] = round($values['previous'], 2);
							}
							if (!empty($values['current'])) {
								$values['current'] = round($values['current'], 2);
							}
						}
						if ($fieldType == 'boolean') {
							if ($values['previous'] !== '') {
								$values['previous'] = $values['previous'] == 0 ? 'No' : 'Yes';
							}
							if ($values['current'] !== '') {
								$values['current'] = $values['current'] == 1 ? 'Yes' : 'No';
							}
						}

						if ($fieldType == 'reference') {
							if ($values['previous'] !== '') {
								if ($values['previous'] == 0) {
									$values['previous'] = '';
								}
							}
						}

						if ($fieldType == 'text') {
							$values['previous'] = str_replace("\n", '', $values['previous']);
							$values['current'] = str_replace("\n", '', $values['current']);
							$values['previous'] = preg_replace('/<br(\s+)?\/?>/i', "\n", $values['previous']);
							$values['current'] = preg_replace('/<br(\s+)?\/?>/i', "\n", $values['current']);
							$values['previous'] = strip_tags($values['previous']);
							$values['current'] = strip_tags($values['current']);
						}

						$fieldname = $recordMeta[$fieldname]['label'] ?? $fieldname;
						foreach ($values as $k => $val) {
							if ($status == 'updated') {
								$createCount = count($valueArray['values']);
								$new[$fieldname]['updateStatus'] = $status;
								$new[$fieldname][$k] = html_entity_decode((html_entity_decode($values[$k], ENT_QUOTES, 'utf-8')));
							} elseif ($status == 'created') {
								$new['id']['updateStatus'] = $status;
								$updateCount = count($valueArray['values']);
								$new['created']['user'] = $valueArray['modifieduser']['label'];
								$history['records'][] = $new;
								break;
							}
						}
						$new['count'] = $createCount + $updateCount;
					}
				}
				$history['records'][] = $new;
				$history['records']['count'] = $new['count'];
			}
		}

		return $history;
	}

}
