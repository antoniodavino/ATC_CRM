<?php
class Faq_FaqSuggest_Action extends Vtiger_Action_Controller {

    public function requiresPermission(\Vtiger_Request $request) {
        return array();
    }

    public function validateRequest(\Vtiger_Request $request) {
        $request->validateReadAccess();
    }

    public function process(\Vtiger_Request $request) {
        header('Content-Type: application/json; charset=utf-8');

        $servizio       = $request->get('servizio');
        $categoria      = $request->get('categoria');
        $sottocategoria = $request->get('sottocategoria');

        if (empty($servizio) && empty($categoria)) {
            echo json_encode(array('success' => 1, 'faqs' => array()));
            return;
        }

        $db = PearDatabase::getInstance();

        // vtiger_faq PK=id, answer col=answer, status col=status
        // Filtro su servizio+categoria: le FAQ coprono un topic, la sottocategoria
        // è troppo granulare (varia per ticket, non per FAQ).
        $sql = 'SELECT f.id AS faqid, f.question, f.answer AS faq_answer
                FROM vtiger_faq f
                INNER JOIN vtiger_faqcf cf ON cf.faqid = f.id
                INNER JOIN vtiger_crmentity e ON e.crmid = f.id
                WHERE e.deleted = 0
                  AND f.status IN (?, ?)
                  AND (? = \'\' OR cf.czrm_servizio = ?)
                  AND (? = \'\' OR cf.czrm_categoria = ?)
                LIMIT 5';

        $params = array('Salvato', 'Reviewed',
                        $servizio,  $servizio,
                        $categoria, $categoria);

        $result = $db->pquery($sql, $params);

        $faqs = array();
        while ($row = $db->fetch_array($result)) {
            $faqs[] = array(
                'id'       => (int) $row['faqid'],
                'domanda'  => htmlspecialchars($row['question'],   ENT_QUOTES, 'UTF-8'),
                'soluzione'=> htmlspecialchars($row['faq_answer'], ENT_QUOTES, 'UTF-8'),
            );
        }

        echo json_encode(array('success' => 1, 'faqs' => $faqs));
    }
}
