<?php
/* Smarty version 4.5.5, created on 2026-05-11 20:33:14
  from 'C:\xampp\htdocs\ATC_CRM\layouts\v7\modules\ATCAgenda\Edit.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a023d0acca2a0_29590885',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f1694da0c220fae62348bf2e917962dfd9236682' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\layouts\\v7\\modules\\ATCAgenda\\Edit.tpl',
      1 => 1778531138,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a023d0acca2a0_29590885 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="container-fluid" style="padding:30px;">
    <h3>Genera Slot Agenda</h3>
    <form method="POST">
        <p>Tipo Agenda:
        <select name="agenda_type_id">
        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['AGENDA_TYPES']->value, 'type');
$_smarty_tpl->tpl_vars['type']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['type']->value) {
$_smarty_tpl->tpl_vars['type']->do_else = false;
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['type']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['type']->value['name'];?>
</option>
        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </select></p>
        <p><input type="submit" value="Genera"></p>
    </form>
</div>
<?php }
}
