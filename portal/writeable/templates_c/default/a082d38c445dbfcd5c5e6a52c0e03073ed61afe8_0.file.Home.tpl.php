<?php
/* Smarty version 3.1.39, created on 2026-05-15 17:00:22
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\Portal\Home.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a0735069d1068_69981675',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a082d38c445dbfcd5c5e6a52c0e03073ed61afe8' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\Portal\\Home.tpl',
      1 => 1778840345,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a0735069d1068_69981675 (Smarty_Internal_Template $_smarty_tpl) {
?>
<div ng-controller="Home_Component" class="pa-home-wrapper" ng-cloak>
<h1 class="visually-hidden" ng-bind="portalConfig.name || 'Portale Servizi al Cittadino'"></h1>
    <!-- Hero Section -->
    <div class="pa-hero">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-9 col-md-8 col-sm-8 col-xs-12">
                    <h2 ng-if="profileFetched">
                        <i class="ti ti-home atc-icon-hero-glyph"></i>
                        Benvenuto nel {{portalConfig.name || 'Portale Servizi al Cittadino'}}
                    </h2>
                    <p class="pa-hero-sub">{{portalConfig.subtitle || 'Gestisci le tue pratiche e accedi ai servizi online'}}</p>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12" ng-if="supportNotification">
                    <div class="alert alert-danger alert-dismissible portal-alert" role="alert" style="margin-top:10px;">
                        <button type="button" class="btn-close support-notification-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
                        <strong class="support-notification">{{'Your support ends on' | translate}}&nbsp;{{notification}}</strong>
                    </div>
                </div>
            </div>
            <div ng-if="announcementExists" class="pa-announcement-hero">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
                <i class="ti ti-info-circle atc-icon-mr6"></i>
                <span ng-bind-html="announcement"></span>
            </div>
        </div>
    </div>

    <div class="container-fluid" style="padding:0 30px 30px;" ng-hide="globalLoading">

        <!-- Azioni Rapide -->
        <div class="pa-section-label">
            <i class="ti ti-layout-grid atc-icon-mr5"></i>
            {{'Accesso Rapido' | translate}}
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                <a class="pa-action-card" ng-click="openShortcut('HelpDesk','LBL_CREATE_TICKET')" style="cursor:pointer;">
                    <i class="ti ti-circle-plus pa-action-icon"></i>
                    <span class="pa-action-label">{{'Nuova Pratica' | translate}}</span>
                    <span class="pa-action-desc">{{'Apri una nuova segnalazione' | translate}}</span>
                </a>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                <a class="pa-action-card" href="index.php?module=HelpDesk">
                    <i class="ti ti-list pa-action-icon"></i>
                    <span class="pa-action-label">{{'Le Mie Pratiche' | translate}}</span>
                    <span class="pa-action-desc">{{'Visualizza tutte le pratiche' | translate}}</span>
                </a>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                <a class="pa-action-card" href="index.php?module=Faq">
                    <i class="ti ti-help-circle pa-action-icon"></i>
                    <span class="pa-action-label">{{'FAQ' | translate}}</span>
                    <span class="pa-action-desc">{{'Domande frequenti e guide' | translate}}</span>
                </a>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                <a class="pa-action-card" href="index.php?module=Documents">
                    <i class="ti ti-folder-open pa-action-icon"></i>
                    <span class="pa-action-label">{{'Documenti' | translate}}</span>
                    <span class="pa-action-desc">{{'Accedi ai tuoi documenti' | translate}}</span>
                </a>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                <a class="pa-action-card pa-action-card-accent" href="index.php?module=HelpDesk&view=BookAppointment">
                    <i class="ti ti-calendar pa-action-icon"></i>
                    <span class="pa-action-label">{{'Prenota Appuntamento' | translate}}</span>
                    <span class="pa-action-desc">{{'Prenota un appuntamento allo sportello' | translate}}</span>
                </a>
            </div>
        </div>

        <!-- Contenuto principale + Sidebar -->
        <div class="row">

            <!-- Colonna principale -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                <!-- Pratiche Recenti -->
                <div ng-if="activateRecentTickets">
                    <div class="pa-section-label">
                        <i class="ti ti-clock atc-icon-mr5"></i>
                        {{'Pratiche Recenti' | translate}} &mdash; {{ticketsUiLabel}}
                    </div>
                    <div ng-if="recentTickets.length == 0" class="pa-ticket-card" style="color:#6C7A8D;font-size:13px;">
                        {{'Nessuna pratica recente.' | translate}}
                    </div>
                    <div ng-repeat="recentTicket in recentTickets track by recentTicket.id" ng-if="recentTickets.length > 0">
                        <div class="pa-ticket-card">
                            <div class="row">
                                <div class="col-sm-9">
                                    <a ng-click="loadRecentRecord(ticketsUiLabel, recentTicket.id)">{{recentTicket.label}}</a>
                                    <div class="pa-ticket-desc" ng-if="recentTicket.description">{{recentTicket.description}}</div>
                                </div>
                                <div class="col-sm-3 text-right" style="padding-top:2px;">
                                    <span class="label" ng-class="determineStatus(recentTicket.status)">{{recentTicket.statuslabel}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grafici -->
                <div class="pa-charts-wrapper" ng-if="enabledCharts">
                    <div class="pa-section-label">
                        <i class="ti ti-chart-bar atc-icon-mr5"></i>
                        {{'Statistiche' | translate}}
                    </div>
                    <div class="row charts-container">
                        <div ng-repeat="(name,value) in enabledCharts" ng-if="name != 'language' && name != 'count'">
                            <ng-switch on="value.type">
                                <div ng-class="applyChartClass($index)">
                                    <div ng-switch-when="spline">
                                        <div class="panel panel-default">
                                            <div class="panel-heading separator">
                                                <div class="panel-title" translate="{{name}}">{{name}}</div>
                                            </div>
                                            <cp-line items="value.data"></cp-line>
                                        </div>
                                    </div>
                                    <div ng-switch-when="pie">
                                        <div class="panel panel-default">
                                            <div class="panel-heading separator">
                                                <div class="panel-title" translate="{{name}}">{{name}}</div>
                                            </div>
                                            <cp-pie items="value.data"></cp-pie>
                                        </div>
                                    </div>
                                </div>
                            </ng-switch>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>


<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file('HelpDesk');?>
"><?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender(portal_template_resolve('HelpDesk',"partials/IndexContentAfter.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file('Documents');?>
"><?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender(portal_template_resolve('Documents',"partials/IndexContentAfter.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</div>
<?php }
}
