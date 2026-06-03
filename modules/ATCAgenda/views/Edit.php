<?php
/**
 * ATCAgenda — Vista generazione slot automatica.
 * URL: index.php?module=ATCAgenda&view=GenerateSlots
 */
class ATCAgenda_Edit_View extends Vtiger_Index_View {

    function __construct() {
        parent::__construct();
    }

    public function requiresPermission(\Vtiger_Request $request) {
        return array();
    }

    public function checkPermission($request) {
        $moduleName  = $request->getModule();
        $moduleModel = Vtiger_Module_Model::getInstance($moduleName);
        if (!$moduleModel->isActive()) {
            return false;
        }
        return true;
    }

    public function getPageTitle(Vtiger_Request $request) {
        return 'Genera Slot Agenda';
    }

    public function process(Vtiger_Request $request) {
        $db     = PearDatabase::getInstance();
        $viewer = $this->getViewer($request);

        $isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
        $result = null;
        $error  = null;

        // ── Tipi agenda ──────────────────────────────────────────────────────
        $typesResult = $db->pquery(
            "SELECT id, code, name FROM atc_agenda_types WHERE is_active = 1 ORDER BY name",
            []
        );
        $agendaTypes = [];
        while ($row = $db->fetch_array($typesResult)) {
            $agendaTypes[] = $row;
        }

        // ── Risorse (con capacità effettiva) ─────────────────────────────────
        $resResult = $db->pquery(
            "SELECT r.id,
                    r.name,
                    r.capacity_override,
                    t.id   AS type_id,
                    t.code AS type_code,
                    t.name AS type_name,
                    t.slot_duration_minutes,
                    t.capacity_default,
                    COALESCE(r.capacity_override, t.capacity_default) AS effective_capacity
             FROM atc_agenda_resources r
             INNER JOIN atc_agenda_types t ON t.id = r.agenda_type_id
             WHERE r.is_active = 1 AND t.is_active = 1
             ORDER BY t.name, r.name",
            []
        );
        $resources = [];
        while ($row = $db->fetch_array($resResult)) {
            $resources[] = $row;
        }

        // ── Elaborazione POST ─────────────────────────────────────────────────
        if ($isPost) {
            require_once dirname(__FILE__) . '/../../AgendaManager.php';

            $resourceId = (int)(isset($_POST['resource_id']) ? $_POST['resource_id'] : 0);
            $dateFrom   = trim(isset($_POST['date_from'])  ? $_POST['date_from']  : '');
            $dateTo     = trim(isset($_POST['date_to'])    ? $_POST['date_to']    : '');
            $timeFrom   = trim(isset($_POST['time_from'])  ? $_POST['time_from']  : '');
            $timeTo     = trim(isset($_POST['time_to'])    ? $_POST['time_to']    : '');
            $daysOfWeek = (isset($_POST['days_of_week']) && is_array($_POST['days_of_week']))
                ? array_map('intval', $_POST['days_of_week'])
                : [];

            if ($resourceId <= 0) {
                $error = 'Selezionare una risorsa.';
            } elseif (!$dateFrom || !$dateTo) {
                $error = 'Data inizio e data fine sono obbligatorie.';
            } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                $error = 'Formato data non valido — richiesto YYYY-MM-DD.';
            } elseif ($dateFrom > $dateTo) {
                $error = 'La data di inizio deve essere precedente alla data di fine.';
            } elseif (!$timeFrom || !$timeTo) {
                $error = 'Ora inizio e ora fine sono obbligatorie.';
            } elseif (!preg_match('/^\d{2}:\d{2}$/', $timeFrom) || !preg_match('/^\d{2}:\d{2}$/', $timeTo)) {
                $error = 'Formato ora non valido — richiesto HH:MM.';
            } elseif ($timeFrom >= $timeTo) {
                $error = 'L\'ora di inizio deve essere precedente all\'ora di fine.';
            } elseif (empty($daysOfWeek)) {
                $error = 'Selezionare almeno un giorno della settimana.';
            } else {
                $result = (new AgendaManager())->generateSlots(
                    $resourceId,
                    $dateFrom,
                    $dateTo,
                    $timeFrom,
                    $timeTo,
                    $daysOfWeek
                );
            }
        }

        // ── Valori form per re-populate ───────────────────────────────────────
        $formData = [
            'resource_id'  => $isPost ? (int)(isset($_POST['resource_id']) ? $_POST['resource_id'] : 0) : '',
            'date_from'    => $isPost ? (isset($_POST['date_from']) ? $_POST['date_from'] : '') : date('Y-m-d'),
            'date_to'      => $isPost ? (isset($_POST['date_to'])   ? $_POST['date_to']   : '') : date('Y-m-d', strtotime('+30 days')),
            'time_from'    => $isPost ? (isset($_POST['time_from']) ? $_POST['time_from'] : '') : '09:00',
            'time_to'      => $isPost ? (isset($_POST['time_to'])   ? $_POST['time_to']   : '') : '13:00',
            'days_of_week' => $isPost ? (isset($_POST['days_of_week']) ? array_map('intval', (array)$_POST['days_of_week']) : []) : [1, 2, 3, 4, 5],
        ];

        $viewer->assign('AGENDA_TYPES',     $agendaTypes);
        $viewer->assign('RESOURCES',        $resources);
        $viewer->assign('GENERATE_RESULT',  $result);
        $viewer->assign('GENERATE_ERROR',   $error);
        $viewer->assign('IS_POST',          $isPost);
        $viewer->assign('FORM_DATA',        $formData);
        $viewer->assign('MODULE',           'ATCAgenda');

        $viewer->view('Edit.tpl', 'ATCAgenda');
    }
}
