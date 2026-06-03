<?php
/* Smarty version 4.5.5, created on 2026-05-11 20:54:52
  from 'C:\xampp\htdocs\ATC_CRM\layouts\v7\modules\ATCAgenda\GenerateSlots.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a02421c019843_61531714',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5478c2cd67b18384535de63da2a81d4e25168628' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\layouts\\v7\\modules\\ATCAgenda\\GenerateSlots.tpl',
      1 => 1778532652,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a02421c019843_61531714 (Smarty_Internal_Template $_smarty_tpl) {
?>
<div class="container-fluid atcagenda-generate" style="padding: 20px 30px; max-width: 860px;">

    <div class="row" style="margin-bottom: 20px;">
    <div class="col-sm-8">
      <h3 style="margin:0; color:#2c3e50;">
        <span class="glyphicon glyphicon-plus-sign" style="margin-right:8px; color:#1a3a6b;"></span>
        Genera Slot Automaticamente
      </h3>
      <p style="color:#6c7a8d; margin-top:4px; font-size:13px;">
        Crea slot ricorrenti per una risorsa su un intervallo di date.
        Gli slot già esistenti vengono saltati automaticamente.
      </p>
    </div>
    <div class="col-sm-4 text-right" style="padding-top:6px;">
      <a href="index.php?module=ATCAgenda&view=List" class="btn btn-default btn-sm">
        <span class="glyphicon glyphicon-arrow-left" style="margin-right:4px;"></span>Torna alla lista
      </a>
    </div>
  </div>

    <?php if ($_smarty_tpl->tpl_vars['IS_POST']->value) {?>
    <?php if ($_smarty_tpl->tpl_vars['GENERATE_ERROR']->value) {?>
      <div class="alert alert-danger" style="border-radius:6px;">
        <span class="glyphicon glyphicon-remove-circle" style="margin-right:6px;"></span>
        <strong>Errore:</strong> <?php echo $_smarty_tpl->tpl_vars['GENERATE_ERROR']->value;?>

      </div>
    <?php } elseif ($_smarty_tpl->tpl_vars['GENERATE_RESULT']->value) {?>
      <?php if ($_smarty_tpl->tpl_vars['GENERATE_RESULT']->value['success']) {?>
        <div class="alert alert-success" style="border-radius:6px;">
          <span class="glyphicon glyphicon-ok-circle" style="margin-right:6px;"></span>
          <strong>Generazione completata.</strong>
          Slot creati: <strong><?php echo $_smarty_tpl->tpl_vars['GENERATE_RESULT']->value['generated'];?>
</strong> &nbsp;|&nbsp;
          Slot già esistenti saltati: <strong><?php echo $_smarty_tpl->tpl_vars['GENERATE_RESULT']->value['skipped'];?>
</strong>
          &nbsp;&nbsp;
          <a href="index.php?module=ATCAgenda&view=List" class="btn btn-success btn-xs" style="margin-left:10px;">
            Vedi lista slot
          </a>
        </div>
      <?php } else { ?>
        <div class="alert alert-danger" style="border-radius:6px;">
          <span class="glyphicon glyphicon-remove-circle" style="margin-right:6px;"></span>
          <strong>Errore:</strong> <?php echo $_smarty_tpl->tpl_vars['GENERATE_RESULT']->value['error'];?>

        </div>
      <?php }?>
    <?php }?>
  <?php }?>

    <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:25px 28px;">
    <form method="POST" action="index.php?module=ATCAgenda&view=List" id="atcagenda-generate-form">
<input type="hidden" name="mode" value="generate">

            <div class="form-group">
        <label style="font-weight:600; color:#2c3e50;">
          Tipo Agenda <span class="text-danger">*</span>
        </label>
        <select id="atcagenda-type-select" class="form-control"
                onchange="atcAgendaFilterResources(this.value)">
          <option value="">— Seleziona tipo agenda —</option>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['AGENDA_TYPES']->value, 'type');
$_smarty_tpl->tpl_vars['type']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['type']->value) {
$_smarty_tpl->tpl_vars['type']->do_else = false;
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['type']->value['code'];?>
"><?php echo $_smarty_tpl->tpl_vars['type']->value['name'];?>
</option>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </select>
        <p class="help-block" style="font-size:12px;">
          Seleziona il tipo per filtrare le risorse disponibili.
        </p>
      </div>

            <div class="form-group">
        <label style="font-weight:600; color:#2c3e50;">
          Risorsa <span class="text-danger">*</span>
        </label>
        <select name="resource_id" id="atcagenda-resource-select" class="form-control" required>
          <option value="">— Seleziona prima il tipo agenda —</option>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['RESOURCES']->value, 'res');
$_smarty_tpl->tpl_vars['res']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['res']->value) {
$_smarty_tpl->tpl_vars['res']->do_else = false;
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['res']->value['id'];?>
"
                    data-type-code="<?php echo $_smarty_tpl->tpl_vars['res']->value['type_code'];?>
"
                    data-effective-capacity="<?php echo $_smarty_tpl->tpl_vars['res']->value['effective_capacity'];?>
"
                    data-duration="<?php echo $_smarty_tpl->tpl_vars['res']->value['slot_duration_minutes'];?>
"
                    <?php if ($_smarty_tpl->tpl_vars['FORM_DATA']->value['resource_id'] == $_smarty_tpl->tpl_vars['res']->value['id']) {?>selected<?php }?>
                    style="display:none;">
              <?php echo $_smarty_tpl->tpl_vars['res']->value['name'];?>
 — <?php echo $_smarty_tpl->tpl_vars['res']->value['type_name'];?>

              (durata: <?php echo $_smarty_tpl->tpl_vars['res']->value['slot_duration_minutes'];?>
 min, cap.: <?php echo $_smarty_tpl->tpl_vars['res']->value['effective_capacity'];?>
)
            </option>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </select>
      </div>

      <hr style="border-color:#e1e5ea; margin: 20px 0;">

            <div class="row">
        <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">
              Data inizio <span class="text-danger">*</span>
            </label>
            <input type="date" name="date_from" class="form-control" required
                   value="<?php echo $_smarty_tpl->tpl_vars['FORM_DATA']->value['date_from'];?>
">
          </div>
        </div>
        <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">
              Data fine <span class="text-danger">*</span>
            </label>
            <input type="date" name="date_to" class="form-control" required
                   value="<?php echo $_smarty_tpl->tpl_vars['FORM_DATA']->value['date_to'];?>
">
          </div>
        </div>
      </div>

            <div class="row">
        <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">
              Ora inizio <span class="text-danger">*</span>
            </label>
            <input type="time" name="time_from" class="form-control" required
                   value="<?php echo $_smarty_tpl->tpl_vars['FORM_DATA']->value['time_from'];?>
" step="900">
            <p class="help-block" style="font-size:12px;">Inizio della finestra giornaliera.</p>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">
              Ora fine <span class="text-danger">*</span>
            </label>
            <input type="time" name="time_to" class="form-control" required
                   value="<?php echo $_smarty_tpl->tpl_vars['FORM_DATA']->value['time_to'];?>
" step="900">
            <p class="help-block" style="font-size:12px;">Fine della finestra giornaliera.</p>
          </div>
        </div>
      </div>

      <hr style="border-color:#e1e5ea; margin: 20px 0;">

            <div class="form-group">
        <label style="font-weight:600; color:#2c3e50; display:block; margin-bottom:10px;">
          Giorni della settimana <span class="text-danger">*</span>
        </label>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
          <?php $_smarty_tpl->_assignInScope('dayLabels', array('','Lun','Mar','Mer','Gio','Ven','Sab','Dom'));?>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, array(1,2,3,4,5,6,7), 'dayNum');
$_smarty_tpl->tpl_vars['dayNum']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['dayNum']->value) {
$_smarty_tpl->tpl_vars['dayNum']->do_else = false;
?>
            <label style="
              display:inline-flex; align-items:center; gap:5px;
              padding:6px 14px; border:1px solid #ced4da; border-radius:4px;
              cursor:pointer; font-weight:normal; font-size:13px;
              background:<?php if (in_array($_smarty_tpl->tpl_vars['dayNum']->value,$_smarty_tpl->tpl_vars['FORM_DATA']->value['days_of_week'])) {?>#1a3a6b<?php } else { ?>#fff<?php }?>;
              color:<?php if (in_array($_smarty_tpl->tpl_vars['dayNum']->value,$_smarty_tpl->tpl_vars['FORM_DATA']->value['days_of_week'])) {?>#fff<?php } else { ?>#2c3e50<?php }?>;
            " class="atcagenda-day-label">
              <input type="checkbox"
                     name="days_of_week[]"
                     value="<?php echo $_smarty_tpl->tpl_vars['dayNum']->value;?>
"
                     style="display:none;"
                     <?php if (in_array($_smarty_tpl->tpl_vars['dayNum']->value,$_smarty_tpl->tpl_vars['FORM_DATA']->value['days_of_week'])) {?>checked<?php }?>
                     onchange="atcAgendaToggleDay(this)">
              <?php echo $_smarty_tpl->tpl_vars['dayLabels']->value[$_smarty_tpl->tpl_vars['dayNum']->value];?>

            </label>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </div>
        <p class="help-block" style="font-size:12px; margin-top:8px;">
          1 = Lunedì … 7 = Domenica. La durata degli slot è definita dal tipo agenda.
        </p>
      </div>

      <hr style="border-color:#e1e5ea; margin: 20px 0;">

            <div style="display:flex; justify-content:flex-end; gap:10px; padding-top:5px;">
        <a href="index.php?module=ATCAgenda&view=List" class="btn btn-default">
          Annulla
        </a>
        <button type="submit" class="btn btn-primary" id="atcagenda-submit-btn">
          <span class="glyphicon glyphicon-cog" style="margin-right:5px;"></span>
          Genera Slot
        </button>
      </div>

    </form>
  </div>

</div>
<?php echo '<script'; ?>
>
var atcAgendaResources = <?php echo json_encode($_smarty_tpl->tpl_vars['RESOURCES']->value);?>
;
var atcAgendaSelected  = <?php echo intval((($tmp = $_smarty_tpl->tpl_vars['FORM_DATA']->value['resource_id'] ?? null)===null||$tmp==='' ? 0 ?? null : $tmp));?>
;
<?php echo '</script'; ?>
>


<?php echo '<script'; ?>
>
function atcAgendaFilterResources(typeCode) {
  var select = document.getElementById('atcagenda-resource-select');
  var opts   = select.querySelectorAll('option[data-type-code]');
  var found  = 0;

  opts.forEach(function(opt) {
    var show = !typeCode || opt.getAttribute('data-type-code') === typeCode;
    opt.style.display = show ? '' : 'none';
    if (!show && opt.selected) opt.selected = false;
    if (show) found++;
  });

  select.options[0].textContent = found
    ? '— Seleziona risorsa —'
    : '— Nessuna risorsa per questo tipo —';
}

function atcAgendaToggleDay(cb) {
  var label = cb.closest ? cb.closest('label') : cb.parentElement;
  if (cb.checked) {
    label.style.background  = '#1a3a6b';
    label.style.color       = '#fff';
    label.style.borderColor = '#1a3a6b';
  } else {
    label.style.background  = '#fff';
    label.style.color       = '#2c3e50';
    label.style.borderColor = '#ced4da';
  }
}

// Ripristina tipo e risorsa selezionati al caricamento (re-populate POST)
(function() {
  if (!atcAgendaSelected) return;

  var resSelect  = document.getElementById('atcagenda-resource-select');
  var typeSelect = document.getElementById('atcagenda-type-select');
  if (!resSelect) return;

  var selOpt = resSelect.querySelector('option[value="' + atcAgendaSelected + '"]');
  if (!selOpt) return;

  var typeCode = selOpt.getAttribute('data-type-code');

  if (typeSelect) {
    for (var i = 0; i < typeSelect.options.length; i++) {
      if (typeSelect.options[i].value === typeCode) {
        typeSelect.selectedIndex = i;
        break;
      }
    }
  }

  atcAgendaFilterResources(typeCode);
  resSelect.value = atcAgendaSelected;
}());

// Feedback submit
document.getElementById('atcagenda-generate-form').addEventListener('submit', function() {
  var btn = document.getElementById('atcagenda-submit-btn');
  btn.disabled  = true;
  btn.innerHTML = '<span class="glyphicon glyphicon-refresh" style="animation:spin 1s linear infinite; margin-right:5px;"></span> Generazione in corso…';
});

// Animazione spin
(function() {
  if (document.querySelector('#atcagenda-spin-style')) return;
  var s = document.createElement('style');
  s.id  = 'atcagenda-spin-style';
  s.textContent = '@keyframes spin { 100% { transform: rotate(360deg); } }';
  document.head.appendChild(s);
}());
<?php echo '</script'; ?>
>

<?php }
}
