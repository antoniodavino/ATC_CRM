<?php
class Contacts_CzrmIstatLookup_Action extends Vtiger_Action_Controller {

    public function checkPermission(Vtiger_Request $request) {
        return true;
    }

    public function process(Vtiger_Request $request) {
        $db     = PearDatabase::getInstance();
        $codice = strtoupper(trim((string) $request->get('codice')));

        header('Content-Type: application/json');

        if (!$codice || strlen($codice) !== 4) {
            echo json_encode(['success' => false, 'error' => 'Codice non valido']);
            exit;
        }

        $result = $db->pquery(
            'SELECT comune, provincia, regione FROM czrm_comuni_istat WHERE codice_catastale = ?',
            [$codice]
        );

        if ($db->num_rows($result) === 0) {
            echo json_encode(['success' => false, 'error' => 'Comune non trovato']);
            exit;
        }

        $row = $db->query_result_rowdata($result, 0);
        echo json_encode([
            'success'   => true,
            'comune'    => $row['comune'],
            'provincia' => $row['provincia'],
            'regione'   => $row['regione'],
        ]);
        exit;
    }
}
