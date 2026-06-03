<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
/**
 * ATCAgenda_ServiceWizardCRM_View
 * Pagina wizard CRM per avviare un servizio per conto di un contatto.
 * GET:  index.php?module=ATCAgenda&view=ServiceWizardCRM&serviceId=X&contactId=N
 * POST: index.php?module=ATCAgenda&view=ServiceWizardCRM&action_type=save  → JSON
 */
class ATCAgenda_ServiceWizardCRM_View extends Vtiger_Index_View {

    public function requiresPermission(Vtiger_Request $request) { return []; }
    public function checkPermission($request) { return true; }

    private function isSaveRequest(Vtiger_Request $request): bool {
        return $request->get('action_type') === 'save';
    }

    // Header/Footer solo per la vista pagina, non per il save AJAX
    public function preProcess(Vtiger_Request $request, $display = true) {
        if (!$this->isSaveRequest($request)) {
            parent::preProcess($request);
        }
    }

    public function postProcess(Vtiger_Request $request, $display = true) {
        if (!$this->isSaveRequest($request)) {
            parent::postProcess($request);
        }
    }

    public function getPageTitle(Vtiger_Request $request) {
        return 'Avvia servizio — Sportello Digitale';
    }

    public function process(Vtiger_Request $request) {
        if ($this->isSaveRequest($request)) {
            $this->handleSave($request);
            return;
        }
        $this->renderWizard($request);
    }

    // ── Render pagina wizard ──────────────────────────────────────────────────
    private function renderWizard(Vtiger_Request $request) {
        $serviceId = $request->get('serviceId');
        $contactId = (int) $request->get('contactId');

        // Carica config dal portal-config.json
        $root       = realpath(dirname(__FILE__) . '/../../..');
        $configFile = $root . '/portal/portal-config.json';
        $config     = file_exists($configFile)
            ? (json_decode(file_get_contents($configFile), true) ?: []) : [];
        $portal   = $config['portal'] ?? $config;
        $services = $portal['services'] ?? [];

        // Lista servizi attivi per la schermata di selezione
        $activeServices = array_values(array_filter($services, fn($s) => !empty($s['active'])));
        $servicesList   = array_map(fn($s) => [
            'id'          => $s['id']          ?? '',
            'label'       => $s['title']        ?? ($s['label'] ?? ''),
            'description' => $s['description']  ?? '',
            'category'    => $s['category']     ?? '',
            'icon'        => $s['icon']         ?? 'ti-grid-dots',
        ], $activeServices);

        $serviceConfig = null;
        foreach ($services as $s) {
            if (($s['id'] ?? '') === $serviceId) { $serviceConfig = $s; break; }
        }

        // Dati contatto
        $db  = PearDatabase::getInstance();
        $res = $db->pquery(
            "SELECT c.firstname, c.lastname, c.birthday, c.mobile, c.phone
             FROM vtiger_contactdetails c
             WHERE c.contactid = ?",
            [$contactId]
        );
        $contact = $db->fetch_array($res) ?: [];

        $contactName = trim(
            ($contact['firstname'] ?? '') . ' ' . ($contact['lastname'] ?? '')
        );
        $viewer->assign('CONTACT_NAME', $contactName ?: 'Contatto #' . $contactId);

        $viewer = $this->getViewer($request);
        $viewer->assign('SHOW_SERVICE_LIST', !$serviceId);
        $viewer->assign('SERVICES',          $servicesList);
        $viewer->assign('SERVICE_CONFIG',    $serviceConfig);
        $viewer->assign('SERVICE_CONFIG_JS', json_encode($serviceConfig, JSON_UNESCAPED_UNICODE));
        $viewer->assign('CONTACT_DATA_JS',   json_encode($contact,       JSON_UNESCAPED_UNICODE));
        $viewer->assign('SERVICE_LABEL',     $serviceConfig ? ($serviceConfig['title'] ?? ($serviceConfig['label'] ?? '')) : '');
        $viewer->assign('CONTACT_ID',        $contactId);
        $viewer->assign('SERVICE_ID',        $serviceId);
        $viewer->assign('MODULE',            'ATCAgenda');
        $viewer->view('ServiceWizardCRM/IndexContent.tpl', 'ATCAgenda');
    }

    // ── Save AJAX: crea ticket HelpDesk ──────────────────────────────────────
    private function handleSave(Vtiger_Request $request) {
        try {
            $contactId = (int) $request->get('contact_id');
            $title     = trim(strip_tags($request->get('service_label') ?: ''));
            $desc      = trim(strip_tags($request->get('description')   ?: ''));
            $priority  = $request->get('ticket_priority') ?: 'Normal';
            $category  = $request->get('ticket_category') ?: 'Richiesta Servizio Comunale';

            if (!$title || !$contactId) {
                throw new Exception('Dati obbligatori mancanti (titolo o contatto).');
            }

            // Verifica valori picklist validi per sicurezza
            $allowedPriority = ['Normal', 'High', 'Medium', 'Low'];
            if (!in_array($priority, $allowedPriority, true)) $priority = 'Normal';

            $recordModel = Vtiger_Record_Model::getCleanInstance('HelpDesk');
            $recordModel->set('title',            $title);
            $recordModel->set('ticketstatus',     'Open');
            $recordModel->set('ticketpriorities', $priority);
            $recordModel->set('ticketcategories', $category);
            $recordModel->set('description',
                "Pratica avviata dallo Sportello Digitale CRM.\n\n" . $desc);
            $recordModel->set('contact_id', $contactId);
            $recordModel->save();

            $newId = $recordModel->getId();

            $db  = PearDatabase::getInstance();
            $res = $db->pquery(
                "SELECT ticket_no FROM vtiger_troubletickets WHERE ticketid = ?",
                [$newId]
            );
            $row = $db->fetch_array($res);

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success'   => true,
                'ticket_id' => $newId,
                'ticket_no' => $row['ticket_no'] ?? ('TT-' . $newId),
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }
}
