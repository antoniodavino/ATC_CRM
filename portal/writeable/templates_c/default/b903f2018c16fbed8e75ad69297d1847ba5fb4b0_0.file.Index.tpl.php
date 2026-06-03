<?php
/* Smarty version 3.1.39, created on 2026-05-15 17:03:45
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\Faq\Index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a0735d1cc05a9_24458524',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b903f2018c16fbed8e75ad69297d1847ba5fb4b0' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\Faq\\Index.tpl',
      1 => 1752039698,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a0735d1cc05a9_24458524 (Smarty_Internal_Template $_smarty_tpl) {
?>
<div class="container-fluid"  ng-controller="<?php echo portal_componentjs_class($_smarty_tpl->tpl_vars['MODULE']->value,'IndexView_Component');?>
">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php $_smarty_tpl->_subTemplateRender(portal_template_resolve($_smarty_tpl->tpl_vars['MODULE']->value,"partials/IndexContent.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
        </div>
    </div>
</div>
<?php }
}
