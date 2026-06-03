<?php
/* Smarty version 4.5.5, created on 2026-05-27 09:44:32
  from 'C:\xampp\htdocs\ATC_CRM\layouts\v7\modules\RecycleBin\ListViewRecordActions.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a16bd00e21e86_38585344',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'cd187b5a82fd8362f12901a04b235ed547716023' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\layouts\\v7\\modules\\RecycleBin\\ListViewRecordActions.tpl',
      1 => 1778327934,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a16bd00e21e86_38585344 (Smarty_Internal_Template $_smarty_tpl) {
?><!--LIST VIEW RECORD ACTIONS--><div class="table-actions"><?php if (!$_smarty_tpl->tpl_vars['SEARCH_MODE_RESULTS']->value) {?><span class="input" ><input type="checkbox" value="<?php echo $_smarty_tpl->tpl_vars['LISTVIEW_ENTRY']->value->getId();?>
" class="listViewEntriesCheckBox"/></span><?php }?><span class="restoreRecordButton"><i title="<?php echo vtranslate('LBL_RESTORE',$_smarty_tpl->tpl_vars['MODULE']->value);?>
" class="fa fa-refresh alignMiddle"></i></span><span class="deleteRecordButton"><i title="<?php echo vtranslate('LBL_DELETE',$_smarty_tpl->tpl_vars['MODULE']->value);?>
" class="fa fa-trash alignMiddle"></i></span></div><?php }
}
