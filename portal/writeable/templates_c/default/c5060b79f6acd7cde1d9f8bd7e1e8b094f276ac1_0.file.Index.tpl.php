<?php
/* Smarty version 3.1.39, created on 2026-05-15 17:00:40
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\HelpDesk\Index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a073518182631_92676867',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c5060b79f6acd7cde1d9f8bd7e1e8b094f276ac1' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\HelpDesk\\Index.tpl',
      1 => 1778851338,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a073518182631_92676867 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div ng-controller="HelpDesk_IndexView_Component" class="hd-page" ng-cloak>

    <!-- Hero -->
    <div class="hd-hero">
        <h1>
            <i class="ti ti-clipboard-list atc-icon-hero"></i>
            Sportello Digitale
        </h1>
        <p>Avvia una pratica, consulta le tue segnalazioni e gestisci gli appuntamenti</p>
    </div>

    <!-- Tab nav -->
    <div class="hd-tab-bar">
        <button class="hd-tab-btn" ng-class="{active: activeTab === 'services'}"
                ng-click="setTab('services')">
            <i class="ti ti-grid-dots atc-icon-mr6"></i>Avvia un servizio
        </button>
        <button class="hd-tab-btn" ng-class="{active: activeTab === 'tickets'}"
                ng-click="setTab('tickets')">
            <i class="ti ti-list atc-icon-mr6"></i>Le mie pratiche
        </button>
        <button class="hd-tab-btn" ng-class="{active: activeTab === 'appointments'}"
                ng-click="setTab('appointments')">
            <i class="ti ti-calendar-check atc-icon-mr6"></i>I miei appuntamenti
        </button>
        <!-- New ticket button on the right -->
        <span class="hd-toolbar-spacer"></span>
        <button class="btn btn-primary btn-sm" style="margin:8px 10px;"
                ng-if="isCreatable" ng-click="create()">
            <i class="ti ti-plus atc-icon-mr5"></i>Nuova pratica
        </button>
    </div>

    <!-- ══════════════════════════════════════════════════════════════ -->
    <!-- TAB 1 — Avvia un servizio                                      -->
    <!-- ══════════════════════════════════════════════════════════════ -->
    <div ng-show="activeTab === 'services'">

        <div class="svc-loading" ng-show="svc.loading">
            <i class="ti ti-refresh atc-icon-loading"></i>
            <p style="margin-top:10px;">Caricamento servizi...</p>
        </div>

        <div ng-show="!svc.loading">

            <div class="svc-tab-bar">
                <span ng-repeat="cat in svc.categoriesList track by $index"
                      class="svc-tab-pill"
                      ng-class="{'active': svc.activeCategory === cat}"
                      ng-click="setCategory(cat)">
                    {{cat}} <span class="svc-badge">{{svc.countByCat[cat]}}</span>
                </span>
            </div>

            <div class="svc-flat-grid">
                <a class="svc-card"
                   ng-repeat="s in svc.filteredServicesList track by s.id"
                   ng-href="{{s._href || 'index.php?module=HelpDesk&view=ServiceWizard&serviceId=' + s.id}}">
                    <div class="svc-card-icon-wrap">
                        <i class="ti" ng-class="s.icon" aria-hidden="true"></i>
                    </div>
                    <div class="svc-card-title" ng-bind="s.title"></div>
                    <div class="svc-card-desc"  ng-bind="s.description"></div>
                    <div class="svc-card-arrow"><i class="ti ti-chevron-right" aria-hidden="true"></i></div>
                </a>
            </div>

            <div ng-show="svc.flatServices.length === 0" class="hd-empty">
                Nessun servizio online disponibile al momento.
            </div>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════ -->
    <!-- TAB 2 — Le mie pratiche                                        -->
    <!-- ══════════════════════════════════════════════════════════════ -->
    <div ng-show="activeTab === 'tickets'">

        <!-- Toolbar -->
        <div class="hd-toolbar">
            <div ng-show="activateStatus" style="min-width:200px;">
                <hp-selectric items="ticketStatus" ng-model="searchQ.ticketstatus"></hp-selectric>
            </div>
            <span class="hd-toolbar-spacer"></span>
            <div class="text-center">
                <pagination total-items="totalPages" max-size="3"
                            ng-model="currentPage" ng-change="pageChanged(currentPage)"
                            boundary-links="true">
                </pagination>
            </div>
        </div>

        <div ng-hide="!pageInitialized || records.length"
             class="alert alert-warning" style="margin:4px 0;">
            Nessuna pratica trovata.
        </div>

        <div ng-show="records && records.length > 0">
            <div class="table-responsive">
                <table class="hd-ticket-table">
                    <thead>
                        <tr>
                            <th ng-repeat="header in headers | limitTo:10 track by $index"
                                ng-hide="header === 'id'">
                                <a href="javascript:void(0);" ng-click="setSortOrder(header)">
                                    {{header}}
                                    <span class="ti" ng-class="{'ti-chevron-down': header == OrderBy && !reverse,
                                                     'ti-chevron-up':   header == OrderBy && reverse}"></span>
                                </a>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="record in records track by record.id" ng-click="ChangeLocation(record)"
                            style="cursor:pointer;">
                            <td ng-repeat="header in headers | limitTo:10 track by $index"
                                ng-hide="header === 'id'">
                                {{record[header] | limitTo:40}}{{record[header].length > 40 ? '…' : ''}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════ -->
    <!-- TAB 3 — I miei appuntamenti                                    -->
    <!-- ══════════════════════════════════════════════════════════════ -->
    <div ng-show="activeTab === 'appointments'">

        <div class="svc-loading" ng-show="bk.loading">
            <i class="ti ti-refresh atc-icon-loading"></i>
            <p style="margin-top:10px;">Caricamento appuntamenti...</p>
        </div>

        <div ng-show="!bk.loading && bk.loaded && bk.items.length === 0" class="hd-empty">
            Nessun appuntamento attivo.
        </div>

        <div ng-show="!bk.loading && bk.items.length > 0">
            <div class="bk-card" ng-repeat="b in bk.items track by $index">
                <i class="ti ti-building-community bk-icon"></i>
                <div class="bk-body">
                    <div class="bk-office" ng-bind="b.resource_name"></div>
                    <div class="bk-datetime">
                        <i class="ti ti-calendar-event atc-icon-mr4"></i>
                        <span ng-bind="b.date_label"></span>
                        &nbsp;&mdash;&nbsp;
                        <i class="ti ti-clock" style="margin-right:2px;"></i>
                        <span ng-bind="b.time_from"></span> – <span ng-bind="b.time_to"></span>
                    </div>
                    <div class="bk-ticket">
                        Pratica&nbsp;
                        <a ng-href="index.php?module=HelpDesk&view=Detail&id={{b.ticket_ws_id}}"
                           ng-bind="b.ticket_no"></a>
                        &nbsp;&mdash;&nbsp;<span ng-bind="b.ticket_title"></span>
                    </div>
                    <div style="margin-top:6px;">
                        <span class="hd-badge" ng-class="b.statusClass"
                              ng-bind="b.statusLabel"></span>
                    </div>
                </div>
                <div class="bk-actions">
                    <button class="bk-btn bk-btn-cancel" ng-click="askCancelBooking(b)">
                        <i class="ti ti-x" style="margin-right:3px;"></i>Annulla
                    </button>
                </div>
            </div>
        </div>

        <!-- Cancel confirmation dialog -->
        <div class="hd-overlay" ng-show="bk.cancelTarget">
            <div class="hd-dialog">
                <h4><i class="ti ti-alert-triangle" style="margin-right:6px;color:#dc2626;"></i>Conferma annullamento</h4>
                <p>
                    Vuoi annullare l'appuntamento del
                    <strong ng-bind="bk.cancelTarget.date_label"></strong>
                    alle <strong ng-bind="bk.cancelTarget.time_from"></strong>
                    presso <strong ng-bind="bk.cancelTarget.resource_name"></strong>?
                </p>
                <div class="hd-dialog-btns">
                    <button class="btn btn-default btn-sm" ng-click="dismissCancel()"
                            ng-disabled="bk.cancelling">No, mantieni</button>
                    <button class="btn btn-danger btn-sm" ng-click="confirmCancelBooking()"
                            ng-disabled="bk.cancelling">
                        <span ng-if="!bk.cancelling">Sì, annulla</span>
                        <span ng-if="bk.cancelling">Annullamento...</span>
                    </button>
                </div>
            </div>
        </div>

    </div>

</div>

<?php $_smarty_tpl->_subTemplateRender(portal_template_resolve('HelpDesk',"partials/IndexContentAfter.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}
}
