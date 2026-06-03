<?php
/* HelpDesk EditView — cascade: resources/Edit.js, FAQ suggest: resources/FaqSuggest.js */
class HelpDesk_Edit_View extends Vtiger_Edit_View {

    public function getHeaderScripts(Vtiger_Request $request) {
        $scripts = parent::getHeaderScripts($request);
        $jsScriptInstances = $this->checkAndConvertJsScripts(array(
            'modules.HelpDesk.resources.FaqSuggest',
        ));
        return array_merge($scripts, $jsScriptInstances);
    }
}
