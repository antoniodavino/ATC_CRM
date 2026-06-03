<?php
define('VTIGER_ROOT', 'C:/xampp/htdocs/ATC_CRM');
chdir(VTIGER_ROOT);
require_once 'include/utils/utils.php';
require_once 'modules/ATCAgenda/AgendaManager.php';

$current_user = Users::getActiveAdminUser();
$manager = new AgendaManager();
header('Content-Type: application/json');
echo json_encode(['success' => true, 'result' => $manager->getAgendaTypes()]);
