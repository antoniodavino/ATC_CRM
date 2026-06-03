<?php
/**
 * ATCAgenda — Vista AJAX per lista risorse agenda (lato CRM).
 * GET index.php?module=ATCAgenda&view=GetResources
 * Risponde con JSON; non renderizza nessun layout HTML.
 */
class ATCAgenda_GetResources_View extends Vtiger_Index_View {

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

    function preProcess(\Vtiger_Request $request, $display = true) {
        return true;
    }

    function postProcess(\Vtiger_Request $request) {
        return true;
    }

    public function process(\Vtiger_Request $request) {
        header('Content-Type: application/json');

        try {
            $db = PearDatabase::getInstance();

            $typesResult = $db->pquery(
                "SELECT id, code, name FROM atc_agenda_types
                 WHERE is_active = 1
                 ORDER BY name ASC",
                []
            );

            $types = [];
            while ($typeRow = $db->fetch_array($typesResult)) {
                $typeId = (int)$typeRow['id'];

                $resResult = $db->pquery(
                    "SELECT id, name FROM atc_agenda_resources
                     WHERE agenda_type_id = ? AND is_active = 1
                     ORDER BY name ASC",
                    [$typeId]
                );

                $resources = [];
                while ($resRow = $db->fetch_array($resResult)) {
                    $resources[] = [
                        'id'   => (int)$resRow['id'],
                        'name' => $resRow['name'],
                    ];
                }

                if (!empty($resources)) {
                    $types[] = [
                        'id'        => $typeId,
                        'code'      => $typeRow['code'],
                        'name'      => $typeRow['name'],
                        'resources' => $resources,
                    ];
                }
            }

            echo json_encode(['success' => true, 'types' => $types]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }
}
