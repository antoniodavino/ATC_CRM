{*+**********************************************************************************
* Portale Servizi al Cittadino – Catalogo Servizi (modulo Products)
************************************************************************************}
{literal}

<div ng-controller="HelpDesk_IndexView_Component" class="svc-page" ng-cloak>

    <div class="svc-hero">
        <h2>
            <i class="ti ti-grid-dots atc-icon-hero"></i>
            Servizi al Cittadino
        </h2>
        <p>Seleziona un servizio per avviare la tua pratica online</p>
    </div>

    <div class="svc-loading" ng-show="svc.loading">
        <i class="ti ti-refresh atc-icon-loading"></i>
        <p style="margin-top:10px;">Caricamento servizi...</p>
    </div>

    <div ng-show="!svc.loading">

        <div class="svc-tab-bar">
            <span ng-repeat="cat in getCategories() track by $index"
                  class="svc-tab-pill"
                  ng-class="{'active': svc.activeCategory === cat}"
                  ng-click="setCategory(cat)">
                {{cat}} <span class="svc-badge">{{countByCategory(cat)}}</span>
            </span>
        </div>

        <div class="svc-flat-grid">
            <a class="svc-card"
               ng-repeat="s in filteredServices() track by s.id"
               ng-href="{{s._href || 'index.php?module=HelpDesk&view=ServiceWizard&serviceId=' + s.id}}">
                <div class="svc-card-icon-wrap">
                    <i class="ti" ng-class="s.icon" aria-hidden="true"></i>
                </div>
                <div class="svc-card-title" ng-bind="s.title"></div>
                <div class="svc-card-desc"  ng-bind="s.description"></div>
                <div class="svc-card-arrow"><i class="ti ti-chevron-right" aria-hidden="true"></i></div>
            </a>
        </div>

        <div ng-show="svc.flatServices.length === 0" class="svc-empty">
            Nessun servizio online disponibile al momento.
        </div>
    </div>

</div>
{/literal}
<script type="text/javascript" src="{portal_componentjs_file('HelpDesk')}"></script>
