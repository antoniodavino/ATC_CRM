<?php
class Portal_SpidLogin_View extends Portal_Default_View {

    public function requireLogin() {
        return false;
    }

    public function process(Portal_Request $request) {
        $viewer = $this->getViewer($request);
        // Lista ufficiale AGID — https://registry.spid.gov.it/identity-providers
        $viewer->assign('SPID_IDPS', [
            ['id' => 'arubaid',    'name' => 'Aruba ID',       'logo' => 'AR'],
            ['id' => 'infocertid', 'name' => 'InfoCert ID',    'logo' => 'IC'],
            ['id' => 'lepidaid',   'name' => 'Lepida ID',      'logo' => 'LE'],
            ['id' => 'namirialid', 'name' => 'Namirial ID',    'logo' => 'NM'],
            ['id' => 'posteid',    'name' => 'Poste ID',       'logo' => 'PO'],
            ['id' => 'registerid', 'name' => 'Register.it ID', 'logo' => 'RG'],
            ['id' => 'sielteid',   'name' => 'Sielte ID',      'logo' => 'SI'],
            ['id' => 'spiditalia', 'name' => 'SpidItalia',     'logo' => 'SP'],
            ['id' => 'timid',      'name' => 'TIM ID',         'logo' => 'TM'],
        ]);
        $viewer->display('SpidLogin/IndexContent.tpl');
    }

}
