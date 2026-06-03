<?php
/* Smarty version 3.1.39, created on 2026-05-27 12:34:28
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\HelpDesk\partials\DetailContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a16c8b4192189_07011166',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5fb88c9db4ae10a25ddb3f087a77790e11fe1830' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\HelpDesk\\partials\\DetailContentBefore.tpl',
      1 => 1778855146,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a16c8b4192189_07011166 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="ticket-detail-header-row">
    <h3 class="fsmall">
        <detail-navigator>
            <span>
                <a ng-click="navigateBack(module)" style="font-size:small;">{{ptitle}}</a>
            </span>
        </detail-navigator>
        {{record[header]}}
        <button ng-if="(closeButtonDisabled && HelpDeskIsStatusEditable && isEditable)"
                translate="Mark as closed"
                class="btn btn-success close-ticket"
                ng-click="close();"></button>
        <button ng-if="closeButtonDisabled && documentsEnabled"
                translate="Attach document to this ticket"
                class="btn btn-primary attach-files-ticket"
                ng-click="attachDocument('Documents','LBL_ADD_DOCUMENT')"></button>
        <button translate="Edit Ticket"
                class="btn btn-primary attach-files-ticket"
                ng-if="isEditable"
                ng-click="edit(module,id)"></button>
    </h3>
</div>

<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file('Documents');?>
"><?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender(portal_template_resolve('Documents',"partials/IndexContentAfter.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}
}
