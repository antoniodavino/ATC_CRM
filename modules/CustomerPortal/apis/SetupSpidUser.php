<?php
/**
 * CustomerPortal API: SetupSpidUser
 *
 * Unauthenticated operation (like ForgotPassword) that:
 *  1. Searches for a Contact by czrm_codice_fiscale
 *  2. Creates the Contact if not found
 *  3. Ensures vtiger_portalinfo + vtiger_customerdetails are set up
 *  4. Returns { username, password } for immediate portal session creation
 *
 * Called by portal/classes/Portal/views/SpidCallback.php during SPID demo flow.
 */
class CustomerPortal_SetupSpidUser extends CustomerPortal_API_Abstract {

    function authenticatePortalUser($username, $password) {
        global $adb, $current_user;
        $current_user = CRMEntity::getInstance('Users');
        $userid = Users::getActiveAdminId();
        $current_user->retrieveCurrentUserInfoFromFile($userid);
        if (empty($current_user->roleid)) {
            $r = $adb->pquery("SELECT roleid FROM vtiger_user2role WHERE userid=?", [$userid]);
            if ($adb->num_rows($r) > 0) {
                $current_user->roleid = $adb->query_result($r, 0, 'roleid');
            }
        }
        $this->setActiveUser($current_user);
        return true;
    }

    function process(CustomerPortal_API_Request $request) {
        global $adb;

        $cf        = strtoupper(trim((string) ($request->get('cf')         ?? '')));
        $firstname = trim((string) ($request->get('firstname')  ?? ''));
        $lastname  = trim((string) ($request->get('lastname')   ?? ''));
        $email     = strtolower(trim((string) ($request->get('email') ?? '')));
        $phone     = trim((string) ($request->get('phone')      ?? ''));
        $birthDate = trim((string) ($request->get('birth_date') ?? ''));
        $address   = trim((string) ($request->get('address')    ?? ''));
        $city      = trim((string) ($request->get('city')       ?? ''));
        $cap       = trim((string) ($request->get('cap')        ?? ''));

        if (!$cf || !$email) {
            throw new Exception('Missing required SPID fields (cf, email)', 1412);
        }

        // Search for existing contact by codice fiscale
        $contactId      = null;
        $portalUsername = null;

        $res = $adb->pquery(
            "SELECT cf.contactid, cd.email
               FROM vtiger_contactscf cf
               JOIN vtiger_contactdetails cd ON cd.contactid = cf.contactid
               JOIN vtiger_crmentity e ON e.crmid = cf.contactid
              WHERE cf.czrm_codice_fiscale = ? AND e.deleted = 0
              LIMIT 1",
            [$cf]
        );

        if ($adb->num_rows($res) > 0) {
            $contactId      = (int) $adb->query_result($res, 0, 'contactid');
            $storedEmail    = $adb->query_result($res, 0, 'email');
            $portalUsername = $storedEmail ?: $email;
        } else {
            // Create new contact via CRM entity layer
            $contact = CRMEntity::getInstance('Contacts');
            $contact->column_fields['firstname']           = $firstname;
            $contact->column_fields['lastname']            = $lastname;
            $contact->column_fields['email']               = $email;
            $contact->column_fields['phone']               = $phone;
            $contact->column_fields['mailingstreet']       = $address;
            $contact->column_fields['mailingcity']         = $city;
            $contact->column_fields['mailingzip']          = $cap;
            $contact->column_fields['czrm_codice_fiscale'] = $cf;
            if ($birthDate) {
                $contact->column_fields['birthday'] = $birthDate;
            }
            $contact->save('Contacts');
            $contactId      = (int) $contact->id;
            $portalUsername = $email;
        }

        if (!$contactId) {
            throw new Exception('Failed to resolve or create contact', 1500);
        }

        // Generate a temporary session password and store it in portal tables
        $plainPassword = $this->generateTempPassword();
        $encPassword   = Vtiger_Functions::generateEncryptedPassword($plainPassword);

        $this->setupPortalAccess($contactId, $portalUsername, $encPassword);

        $response = new CustomerPortal_API_Response();
        $response->setResult([
            'username' => $portalUsername,
            'password' => $plainPassword,
        ]);
        return $response;
    }

    private function generateTempPassword($length = 16) {
        $pool = 'ABCDEFGHJKMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789!@#$';
        $pw = '';
        for ($i = 0; $i < $length; $i++) {
            $pw .= $pool[random_int(0, strlen($pool) - 1)];
        }
        return $pw;
    }

    private function setupPortalAccess($contactId, $email, $encPassword) {
        global $adb;
        $today   = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime('+10 years'));

        $existing = $adb->pquery("SELECT id FROM vtiger_portalinfo WHERE id=?", [$contactId]);
        if ($adb->num_rows($existing) > 0) {
            $adb->pquery(
                "UPDATE vtiger_portalinfo SET user_name=?, user_password=?, cryptmode='CRYPT', isactive=1 WHERE id=?",
                [$email, $encPassword, $contactId]
            );
        } else {
            $adb->pquery(
                "INSERT INTO vtiger_portalinfo (id, user_name, user_password, cryptmode, isactive, last_login_time)
                 VALUES (?, ?, ?, 'CRYPT', 1, NULL)",
                [$contactId, $email, $encPassword]
            );
        }

        $existingCd = $adb->pquery(
            "SELECT customerid FROM vtiger_customerdetails WHERE customerid=?",
            [$contactId]
        );
        if ($adb->num_rows($existingCd) > 0) {
            $adb->pquery(
                "UPDATE vtiger_customerdetails SET portal=1, support_start_date=?, support_end_date=? WHERE customerid=?",
                [$today, $endDate, $contactId]
            );
        } else {
            $adb->pquery(
                "INSERT INTO vtiger_customerdetails (customerid, portal, support_start_date, support_end_date)
                 VALUES (?, 1, ?, ?)",
                [$contactId, $today, $endDate]
            );
        }
    }

}
