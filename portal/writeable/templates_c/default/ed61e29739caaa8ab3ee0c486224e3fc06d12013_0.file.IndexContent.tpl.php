<?php
/* Smarty version 3.1.39, created on 2026-05-19 19:38:58
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\Products\partials\IndexContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a0ca0323ea551_84854755',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ed61e29739caaa8ab3ee0c486224e3fc06d12013' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\Products\\partials\\IndexContent.tpl',
      1 => 1778840345,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a0ca0323ea551_84854755 (Smarty_Internal_Template $_smarty_tpl) {
?>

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

<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file('HelpDesk');?>
"><?php echo '</script'; ?>
>
<?php }
}
