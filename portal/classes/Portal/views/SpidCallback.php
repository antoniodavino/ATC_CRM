<?php
class Portal_SpidCallback_View extends Portal_Default_View {

    public function requireLogin() {
        return false;
    }

    public function preProcess(Portal_Request $request) {
        // redirect-only view — skip Header.tpl
    }

    public function postProcess(Portal_Request $request) {
        // skip Footer.tpl
    }

    public function process(Portal_Request $request) {
        $portalUrl = Portal_Config::get('portal.url');
        $idp = $request->get('idp') ?: 'demo';

        // Load SPID demo config
        $spidCfg = [];
        try {
            $portalCfg = Portal_Default_API::getPortalConfig();
            $spidCfg   = $portalCfg['portal']['spid'] ?? [];
        } catch (Exception $e) {}

        $cf    = $spidCfg['demo_cf']         ?? '';
        $email = $spidCfg['demo_username']   ?? '';

        if (!$cf || !$email) {
            header('Location: ' . $portalUrl . '/index.php?module=Portal&view=Login&spid_error=nocreds');
            exit;
        }

        if (!Portal_Session::has('language')) {
            Portal_Session::set('language', 'it_it');
        }

        // Ask CRM to find-or-create the contact and set up portal access
        $result = Vtiger_Connector::getInstance()->setupSpidUser([
            'cf'         => $cf,
            'firstname'  => $spidCfg['demo_firstname']  ?? '',
            'lastname'   => $spidCfg['demo_lastname']   ?? '',
            'email'      => $email,
            'phone'      => $spidCfg['demo_phone']      ?? '',
            'birth_date' => $spidCfg['demo_birth_date'] ?? '',
            'address'    => $spidCfg['demo_address']    ?? '',
            'city'       => $spidCfg['demo_city']       ?? '',
            'cap'        => $spidCfg['demo_cap']        ?? '',
        ]);

        if (!$result || empty($result['username']) || empty($result['password'])) {
            header('Location: ' . $portalUrl . '/index.php?module=Portal&view=Login&spid_error=setupfail');
            exit;
        }

        // Store credentials and build the full portal session
        Portal_Session::set('username', $result['username']);
        Portal_Session::set('password', $result['password']);

        $modules = Vtiger_Connector::getInstance()->fetchModules();

        if (!$modules) {
            header('Location: ' . $portalUrl . '/index.php?module=Portal&view=Login&spid_error=authfail');
            exit;
        }

        Vtiger_Connector::getInstance()->updateLoginDetails('Login');

        // Fetch contact profile for SPID session data (wizard prefill)
        $profile = Vtiger_Connector::getInstance()->fetchProfile();
        $contact = $profile['customer_details'] ?? [];
        Portal_Session::set('spid_user_data', [
            'nome'         => $contact['firstname'] ?: ($spidCfg['demo_firstname'] ?? ''),
            'cognome'      => $contact['lastname']  ?: ($spidCfg['demo_lastname']  ?? ''),
            'email'        => $result['username'],
            'telefono'     => $contact['mobile'] ?: ($contact['phone'] ?? ($spidCfg['demo_phone'] ?? '')),
            'cf'           => $cf,
            'data_nascita' => $spidCfg['demo_birth_date'] ?? '',
            'indirizzo'    => $spidCfg['demo_address']   ?? '',
            'comune'       => $spidCfg['demo_city']      ?? '',
            'cap'          => $spidCfg['demo_cap']       ?? '',
        ]);
        Portal_Session::set('is_spid_login', true);
        Portal_Session::set('spid_idp', $idp);

        header('Location: ' . $portalUrl . '/index.php');
        exit;
    }

}
