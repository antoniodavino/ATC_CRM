<?php
class Portal_GetSpidUserData_API extends Portal_Default_API {

	public function requireLogin() {
		return true;
	}

	public function process(Portal_Request $request) {
		$response = new Portal_Response();
		$isSpid   = (bool) Portal_Session::get('is_spid_login');
		$data     = $isSpid ? (Portal_Session::get('spid_user_data') ?: []) : [];
		$response->setResult(['is_spid' => $isSpid, 'user' => $data]);
		return $response;
	}

}
