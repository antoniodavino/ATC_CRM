<?php
/* Smarty version 3.1.39, created on 2026-05-15 17:02:45
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\Portal\partials\DetailRelatedContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a073595a67a18_26219870',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ecdabc067d4c1676fba5294ba1d959560dffe59d' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\Portal\\partials\\DetailRelatedContent.tpl',
      1 => 1778855445,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Portal/partials/CommentContent.tpl' => 1,
    'file:Portal/partials/UpdatesContent.tpl' => 1,
    'file:Project/partials/ProjectTaskContent.tpl' => 1,
    'file:Project/partials/ProjectMilestoneContent.tpl' => 1,
    'file:Documents/partials/RelatedDocumentsContent.tpl' => 1,
  ),
),false)) {
function content_6a073595a67a18_26219870 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div ng-if="splitContentView" class="col-lg-7 col-md-7 col-sm-12 col-xs-12 rightEditContent">

    <ul class="nav nav-tabs" style="margin-bottom:12px;"
        role="tablist">
        <li class="nav-item"
            ng-repeat="relatedModule in relatedModules track by relatedModule.name"
            ng-if="relatedModule.value"
            role="presentation">
            <a class="nav-link"
               role="tab"
               ng-class="{'active': selection === relatedModule.name}"
               ng-attr-id="tab-hdr-{{relatedModule.name}}"
               ng-attr-aria-controls="tab-panel-{{relatedModule.name}}"
               ng-attr-aria-selected="{{selection === relatedModule.name ? 'true' : 'false'}}"
               ng-attr-tabindex="{{selection === relatedModule.name ? '0' : '-1'}}"
               ng-click="selectedTab(relatedModule.name)"
               href="javascript:void(0)">
                <strong translate="{{relatedModule.uiLabel}}">{{relatedModule.uiLabel}}</strong>
            </a>
        </li>
    </ul>

    <div class="tab-content">

        <div role="tabpanel"
             id="tab-panel-ModComments"
             aria-labelledby="tab-hdr-ModComments"
             ng-attr-tabindex="{{selection === 'ModComments' ? '0' : '-1'}}"
             ng-show="selection === 'ModComments'">

            <?php $_smarty_tpl->_subTemplateRender("file:Portal/partials/CommentContent.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

        </div>

        <div role="tabpanel"
             id="tab-panel-History"
             aria-labelledby="tab-hdr-History"
             ng-attr-tabindex="{{selection === 'History' ? '0' : '-1'}}"
             ng-show="selection === 'History'">

            <?php $_smarty_tpl->_subTemplateRender("file:Portal/partials/UpdatesContent.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

        </div>

        <div role="tabpanel"
             id="tab-panel-ProjectTask"
             aria-labelledby="tab-hdr-ProjectTask"
             ng-attr-tabindex="{{selection === 'ProjectTask' ? '0' : '-1'}}"
             ng-show="selection === 'ProjectTask'">

            <?php $_smarty_tpl->_subTemplateRender("file:Project/partials/ProjectTaskContent.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

        </div>

        <div role="tabpanel"
             id="tab-panel-ProjectMilestone"
             aria-labelledby="tab-hdr-ProjectMilestone"
             ng-attr-tabindex="{{selection === 'ProjectMilestone' ? '0' : '-1'}}"
             ng-show="selection === 'ProjectMilestone'">

            <?php $_smarty_tpl->_subTemplateRender("file:Project/partials/ProjectMilestoneContent.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

        </div>

        <div role="tabpanel"
             id="tab-panel-Documents"
             aria-labelledby="tab-hdr-Documents"
             ng-attr-tabindex="{{selection === 'Documents' ? '0' : '-1'}}"
             ng-show="selection === 'Documents'">

            <?php $_smarty_tpl->_subTemplateRender("file:Documents/partials/RelatedDocumentsContent.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

        </div>

    </div>
</div>

<?php }
}
