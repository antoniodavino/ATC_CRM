<?php
/* Smarty version 4.5.5, created on 2026-05-11 21:16:13
  from 'C:\xampp\htdocs\ATC_CRM\layouts\v7\modules\ATCAgenda\List.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a02471d525860_23383486',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e1e4e8e793bf79a93a5a3be6fdd32537b6b87413' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\layouts\\v7\\modules\\ATCAgenda\\List.tpl',
      1 => 1778534125,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a02471d525860_23383486 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\ATC_CRM\\vendor\\smarty\\smarty\\libs\\plugins\\modifier.count.php','function'=>'smarty_modifier_count',),1=>array('file'=>'C:\\xampp\\htdocs\\ATC_CRM\\vendor\\smarty\\smarty\\libs\\plugins\\modifier.truncate.php','function'=>'smarty_modifier_truncate',),));
?>

<div class="container-fluid atcagenda-list" style="padding: 20px 30px;">

<?php if ($_smarty_tpl->tpl_vars['SHOW_SLOT_FORM']->value) {?>

    <div class="row" style="margin-bottom: 20px;">
    <div class="col-sm-8">
      <h3 style="margin:0; color:#2c3e50;">
        <span class="glyphicon glyphicon-<?php if ($_smarty_tpl->tpl_vars['SLOT_ID']->value > 0) {?>pencil<?php } else { ?>plus-sign<?php }?>" style="margin-right:8px; color:#1a3a6b;"></span>
        <?php if ($_smarty_tpl->tpl_vars['SLOT_ID']->value > 0) {?>Modifica Slot #<?php echo $_smarty_tpl->tpl_vars['SLOT_ID']->value;
} else { ?>Nuovo Slot<?php }?>
      </h3>
      <p style="color:#6c7a8d; margin-top:4px; font-size:13px;">
        <?php if ($_smarty_tpl->tpl_vars['SLOT_ID']->value > 0) {?>Modifica i dati dello slot selezionato.<?php } else { ?>Inserisci manualmente un nuovo slot agenda.<?php }?>
      </p>
    </div>
    <div class="col-sm-4 text-right" style="padding-top:6px;">
      <a href="index.php?module=ATCAgenda&view=List" class="btn btn-default btn-sm">
        <span class="glyphicon glyphicon-arrow-left" style="margin-right:4px;"></span>Torna alla lista
      </a>
    </div>
  </div>

    <?php if ($_smarty_tpl->tpl_vars['SLOT_FORM_ERROR']->value) {?>
    <div class="alert alert-danger" style="border-radius:6px;">
      <span class="glyphicon glyphicon-remove-circle" style="margin-right:6px;"></span>
      <strong>Errore:</strong> <?php echo $_smarty_tpl->tpl_vars['SLOT_FORM_ERROR']->value;?>

    </div>
  <?php }?>
  <?php if ($_smarty_tpl->tpl_vars['SLOT_FORM_OK']->value) {?>
    <div class="alert alert-success" style="border-radius:6px;">
      <span class="glyphicon glyphicon-ok-circle" style="margin-right:6px;"></span>
      <?php echo $_smarty_tpl->tpl_vars['SLOT_FORM_OK']->value;?>

      &nbsp;&nbsp;<a href="index.php?module=ATCAgenda&view=List" class="btn btn-success btn-xs" style="margin-left:8px;">Vedi lista slot</a>
    </div>
  <?php }?>

    <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:25px 28px;">
    <form method="POST" action="index.php?module=ATCAgenda&view=List" id="atcagenda-slot-form">
      <?php if ($_smarty_tpl->tpl_vars['SLOT_ID']->value > 0) {?>
        <input type="hidden" name="edit_slot" value="<?php echo $_smarty_tpl->tpl_vars['SLOT_ID']->value;?>
">
      <?php } else { ?>
        <input type="hidden" name="new_slot" value="1">
      <?php }?>
      <input type="hidden" name="slot_id" value="<?php echo $_smarty_tpl->tpl_vars['SLOT_ID']->value;?>
">

      <div class="row">
                <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Tipo Agenda</label>
            <select id="atcslot-type-select" class="form-control"
                    onchange="atcSlotFilterResources(this.value)">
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
            <p class="help-block" style="font-size:12px;">Filtra le risorse disponibili.</p>
          </div>
        </div>

                <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Risorsa <span class="text-danger">*</span></label>
            <select name="resource_id" id="atcslot-resource-select" class="form-control" required
                    onchange="atcSlotUpdateCapacity(this)">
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
                        data-default-capacity="<?php echo $_smarty_tpl->tpl_vars['res']->value['default_capacity'];?>
"
                        <?php if ($_smarty_tpl->tpl_vars['SLOT_FORM_DATA']->value['resource_id'] == $_smarty_tpl->tpl_vars['res']->value['id']) {?>selected<?php }?>
                        style="display:none;">
                  <?php echo $_smarty_tpl->tpl_vars['res']->value['name'];?>
 — <?php echo $_smarty_tpl->tpl_vars['res']->value['type_name'];?>

                </option>
              <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </select>
          </div>
        </div>
      </div>

      <div class="row">
                <div class="col-sm-4">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Data <span class="text-danger">*</span></label>
            <input type="date" name="slot_date" class="form-control" required
                   value="<?php echo $_smarty_tpl->tpl_vars['SLOT_FORM_DATA']->value['slot_date'];?>
">
          </div>
        </div>

                <div class="col-sm-2">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Ora inizio <span class="text-danger">*</span></label>
            <input type="time" name="time_from" class="form-control" required
                   value="<?php echo $_smarty_tpl->tpl_vars['SLOT_FORM_DATA']->value['time_from'];?>
" step="900">
          </div>
        </div>

                <div class="col-sm-2">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Ora fine <span class="text-danger">*</span></label>
            <input type="time" name="time_to" class="form-control" required
                   value="<?php echo $_smarty_tpl->tpl_vars['SLOT_FORM_DATA']->value['time_to'];?>
" step="900">
          </div>
        </div>

                <div class="col-sm-2">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Capienza <span class="text-danger">*</span></label>
            <input type="number" name="capacity" id="atcslot-capacity" class="form-control" required
                   min="1" value="<?php echo (($tmp = $_smarty_tpl->tpl_vars['SLOT_FORM_DATA']->value['capacity'] ?? null)===null||$tmp==='' ? 1 ?? null : $tmp);?>
">
          </div>
        </div>
      </div>

      <hr style="border-color:#e1e5ea; margin:20px 0;">

      <div style="display:flex; justify-content:flex-end; gap:10px;">
        <a href="index.php?module=ATCAgenda&view=List" class="btn btn-default">Annulla</a>
        <button type="submit" class="btn btn-primary">
          <span class="glyphicon glyphicon-floppy-disk" style="margin-right:5px;"></span>
          <?php if ($_smarty_tpl->tpl_vars['SLOT_ID']->value > 0) {?>Salva modifiche<?php } else { ?>Crea slot<?php }?>
        </button>
      </div>
    </form>
  </div>

    <?php echo '<script'; ?>
>
  var atcSlotResources = <?php echo json_encode($_smarty_tpl->tpl_vars['RESOURCES']->value);?>
;
  var atcSlotSelected  = <?php echo intval((($tmp = $_smarty_tpl->tpl_vars['SLOT_FORM_DATA']->value['resource_id'] ?? null)===null||$tmp==='' ? 0 ?? null : $tmp));?>
;
  <?php echo '</script'; ?>
>
  
  <?php echo '<script'; ?>
>
  function atcSlotFilterResources(typeCode) {
    var select = document.getElementById('atcslot-resource-select');
    var opts   = select.querySelectorAll('option[data-type-code]');
    var found  = 0;
    opts.forEach(function(opt) {
      var show = !typeCode || opt.getAttribute('data-type-code') === typeCode;
      opt.style.display = show ? '' : 'none';
      if (!show && opt.selected) opt.selected = false;
      if (show) found++;
    });
    select.options[0].textContent = found ? '— Seleziona risorsa —' : '— Nessuna risorsa per questo tipo —';
  }

  function atcSlotUpdateCapacity(selectEl) {
    var opt = selectEl.options[selectEl.selectedIndex];
    if (!opt) return;
    var cap = opt.getAttribute('data-default-capacity');
    var capInput = document.getElementById('atcslot-capacity');
    if (cap && capInput && !capInput.value) capInput.value = cap;
  }

  // Ripristina tipo + risorsa selezionati al caricamento (modalità modifica)
  (function() {
    if (!atcSlotSelected) return;
    var resSelect  = document.getElementById('atcslot-resource-select');
    var typeSelect = document.getElementById('atcslot-type-select');
    if (!resSelect) return;
    var selOpt = resSelect.querySelector('option[value="' + atcSlotSelected + '"]');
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
    atcSlotFilterResources(typeCode);
    resSelect.value = atcSlotSelected;
  }());
  <?php echo '</script'; ?>
>
  

<?php } elseif ($_smarty_tpl->tpl_vars['SHOW_CSV_IMPORT']->value) {?>

    <div class="row" style="margin-bottom: 20px;">
    <div class="col-sm-8">
      <h3 style="margin:0; color:#2c3e50;">
        <span class="glyphicon glyphicon-import" style="margin-right:8px; color:#1a3a6b;"></span>
        Importa Slot da CSV
      </h3>
      <p style="color:#6c7a8d; margin-top:4px; font-size:13px;">
        Carica un file CSV per creare più slot in una sola operazione.
      </p>
    </div>
    <div class="col-sm-4 text-right" style="padding-top:6px;">
      <a href="index.php?module=ATCAgenda&view=List" class="btn btn-default btn-sm">
        <span class="glyphicon glyphicon-arrow-left" style="margin-right:4px;"></span>Torna alla lista
      </a>
    </div>
  </div>

    <?php if ($_smarty_tpl->tpl_vars['CSV_ERROR']->value) {?>
    <div class="alert alert-danger" style="border-radius:6px;">
      <span class="glyphicon glyphicon-remove-circle" style="margin-right:6px;"></span>
      <strong>Errore:</strong> <?php echo $_smarty_tpl->tpl_vars['CSV_ERROR']->value;?>

    </div>
  <?php }?>
  <?php if ($_smarty_tpl->tpl_vars['CSV_RESULT']->value) {?>
    <div class="alert alert-<?php if ($_smarty_tpl->tpl_vars['CSV_RESULT']->value['created'] > 0) {?>success<?php } else { ?>warning<?php }?>" style="border-radius:6px;">
      <span class="glyphicon glyphicon-ok-circle" style="margin-right:6px;"></span>
      <strong>Import completato.</strong>
      Slot creati: <strong><?php echo $_smarty_tpl->tpl_vars['CSV_RESULT']->value['created'];?>
</strong> &nbsp;|&nbsp;
      Già esistenti (saltati): <strong><?php echo $_smarty_tpl->tpl_vars['CSV_RESULT']->value['skipped'];?>
</strong>
      <?php if ($_smarty_tpl->tpl_vars['CSV_RESULT']->value['created'] > 0) {?>
        &nbsp;&nbsp;<a href="index.php?module=ATCAgenda&view=List" class="btn btn-success btn-xs" style="margin-left:8px;">Vedi lista slot</a>
      <?php }?>
    </div>
    <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['CSV_RESULT']->value['row_errors']) > 0) {?>
      <div style="background:#fff3cd; border:1px solid #ffc107; border-radius:6px; padding:14px 18px; margin-bottom:18px;">
        <strong style="color:#856404;">Righe con errori (<?php echo smarty_modifier_count($_smarty_tpl->tpl_vars['CSV_RESULT']->value['row_errors']);?>
):</strong>
        <ul style="margin:8px 0 0; padding-left:20px; font-size:12px; color:#856404;">
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['CSV_RESULT']->value['row_errors'], 'rowErr');
$_smarty_tpl->tpl_vars['rowErr']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['rowErr']->value) {
$_smarty_tpl->tpl_vars['rowErr']->do_else = false;
?>
            <li><?php echo $_smarty_tpl->tpl_vars['rowErr']->value;?>
</li>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </ul>
      </div>
    <?php }?>
  <?php }?>

    <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:25px 28px;">
    <form method="POST" action="index.php?module=ATCAgenda&view=List" enctype="multipart/form-data">
      <input type="hidden" name="import_csv" value="1">

      <div class="form-group">
        <label style="font-weight:600; color:#2c3e50;">File CSV <span class="text-danger">*</span></label>
        <input type="file" name="csv_file" accept=".csv,text/csv" required class="form-control">
        <p class="help-block" style="font-size:12px;">File .csv con separatore virgola.</p>
      </div>

            <div style="background:#f7f9fc; border:1px solid #e1e5ea; border-radius:4px; padding:14px 18px; margin-bottom:20px;">
        <strong style="font-size:13px; color:#2c3e50;">Formato atteso (colonne):</strong>
        <table class="table table-bordered" style="margin:10px 0 0; font-size:12px; background:#fff;">
          <thead style="background:#e9ecef;">
            <tr>
              <th style="width:40px;">#</th>
              <th>Colonna</th>
              <th>Formato</th>
              <th>Esempio</th>
              <th>Note</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>1</td><td><code>resource_id</code></td><td>Intero</td><td><code>12</code></td><td>ID risorsa da atc_agenda_resources</td></tr>
            <tr><td>2</td><td><code>slot_start</code></td><td>YYYY-MM-DD HH:MM</td><td><code>2026-06-01 09:00</code></td><td>Separatore T supportato</td></tr>
            <tr><td>3</td><td><code>slot_end</code></td><td>YYYY-MM-DD HH:MM</td><td><code>2026-06-01 10:00</code></td><td>Separatore T supportato</td></tr>
            <tr><td>4</td><td><code>capacity</code></td><td>Intero (facolt.)</td><td><code>5</code></td><td>Default: 1 se omessa</td></tr>
          </tbody>
        </table>
        <p style="font-size:12px; color:#6c7a8d; margin:6px 0 0;">
          La prima riga viene saltata automaticamente se non è numerica (intestazione).
          Gli slot già esistenti per la stessa risorsa e orario vengono saltati.
        </p>
      </div>

      <div style="display:flex; justify-content:flex-end; gap:10px;">
        <a href="index.php?module=ATCAgenda&view=List" class="btn btn-default">Annulla</a>
        <button type="submit" class="btn btn-primary">
          <span class="glyphicon glyphicon-upload" style="margin-right:5px;"></span>
          Importa
        </button>
      </div>
    </form>
  </div>

<?php } else { ?>

    <div class="row" style="margin-bottom: 18px;">
    <div class="col-sm-7">
      <h3 style="margin:0; color:#2c3e50;">
        <span class="glyphicon glyphicon-calendar" style="margin-right:8px; color:#1a3a6b;"></span>
        Gestione Agenda
      </h3>
      <p style="color:#6c7a8d; margin-top:4px; font-size:13px;">
        Visualizza slot e prenotazioni — filtra per tipo, risorsa e periodo.
      </p>
    </div>
    <div class="col-sm-5 text-right" style="padding-top:6px;">
      <a href="index.php?module=ATCAgenda&view=List&new_slot=1" class="btn btn-success btn-sm">
        <span class="glyphicon glyphicon-plus" style="margin-right:4px;"></span>Nuovo Slot
      </a>
      <a href="index.php?module=ATCAgenda&view=List&import_csv=1" class="btn btn-default btn-sm">
        <span class="glyphicon glyphicon-import" style="margin-right:4px;"></span>Importa CSV
      </a>
      <a href="index.php?module=ATCAgenda&view=List&mode=generate" class="btn btn-primary btn-sm">
        <span class="glyphicon glyphicon-cog" style="margin-right:4px;"></span>Genera Slot
      </a>
    </div>
  </div>

    <div class="row" style="margin-bottom: 20px;">
    <div class="col-sm-4">
      <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:15px 20px; border-left:4px solid #1a3a6b;">
        <div style="font-size:28px; font-weight:700; color:#1a3a6b;"><?php echo $_smarty_tpl->tpl_vars['TOT_SLOTS']->value;?>
</div>
        <div style="font-size:12px; color:#6c7a8d; text-transform:uppercase; letter-spacing:.5px;">Slot nel periodo</div>
      </div>
    </div>
    <div class="col-sm-4">
      <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:15px 20px; border-left:4px solid #28a745;">
        <div style="font-size:28px; font-weight:700; color:#28a745;"><?php echo $_smarty_tpl->tpl_vars['TOT_AVAIL']->value;?>
</div>
        <div style="font-size:12px; color:#6c7a8d; text-transform:uppercase; letter-spacing:.5px;">Slot disponibili</div>
      </div>
    </div>
    <div class="col-sm-4">
      <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:15px 20px; border-left:4px solid #e67e22;">
        <div style="font-size:28px; font-weight:700; color:#e67e22;"><?php echo $_smarty_tpl->tpl_vars['TOT_BOOKINGS']->value;?>
</div>
        <div style="font-size:12px; color:#6c7a8d; text-transform:uppercase; letter-spacing:.5px;">Prenotazioni</div>
      </div>
    </div>
  </div>

    <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:18px 20px; margin-bottom:22px;">
    <form method="GET" action="index.php" id="atcagenda-filter-form">
      <input type="hidden" name="module" value="ATCAgenda">
      <input type="hidden" name="view" value="List">
      <div class="row">
        <div class="col-sm-3">
          <label style="font-size:12px; color:#6c7a8d; font-weight:600;">TIPO AGENDA</label>
          <select name="agenda_type_code" class="form-control input-sm"
                  onchange="atcAgendaFilterByType(this.value)">
            <option value="">— Tutti —</option>
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['AGENDA_TYPES']->value, 'type');
$_smarty_tpl->tpl_vars['type']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['type']->value) {
$_smarty_tpl->tpl_vars['type']->do_else = false;
?>
              <option value="<?php echo $_smarty_tpl->tpl_vars['type']->value['code'];?>
" <?php if ($_smarty_tpl->tpl_vars['SELECTED_TYPE']->value == $_smarty_tpl->tpl_vars['type']->value['code']) {?>selected<?php }?>>
                <?php echo $_smarty_tpl->tpl_vars['type']->value['name'];?>

              </option>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
          </select>
        </div>
        <div class="col-sm-3">
          <label style="font-size:12px; color:#6c7a8d; font-weight:600;">RISORSA</label>
          <select name="resource_id" id="atcagenda-resource-filter" class="form-control input-sm">
            <option value="">— Tutte —</option>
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
                      <?php if ($_smarty_tpl->tpl_vars['SELECTED_RESOURCE']->value == $_smarty_tpl->tpl_vars['res']->value['id']) {?>selected<?php }?>>
                <?php echo $_smarty_tpl->tpl_vars['res']->value['name'];?>

              </option>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
          </select>
        </div>
        <div class="col-sm-2">
          <label style="font-size:12px; color:#6c7a8d; font-weight:600;">DA</label>
          <input type="date" name="date_from" class="form-control input-sm" value="<?php echo $_smarty_tpl->tpl_vars['DATE_FROM']->value;?>
">
        </div>
        <div class="col-sm-2">
          <label style="font-size:12px; color:#6c7a8d; font-weight:600;">A</label>
          <input type="date" name="date_to" class="form-control input-sm" value="<?php echo $_smarty_tpl->tpl_vars['DATE_TO']->value;?>
">
        </div>
        <div class="col-sm-2" style="padding-top:18px;">
          <button type="submit" class="btn btn-default btn-sm btn-block">
            <span class="glyphicon glyphicon-filter"></span> Filtra
          </button>
        </div>
      </div>
    </form>
  </div>

    <ul class="nav nav-tabs" style="margin-bottom:0; border-color:#e1e5ea;">
    <li <?php if ($_smarty_tpl->tpl_vars['ACTIVE_TAB']->value == 'slots' || $_smarty_tpl->tpl_vars['ACTIVE_TAB']->value == '') {?>class="active"<?php }?>>
      <a href="index.php?module=ATCAgenda&view=List&tab=slots&agenda_type_code=<?php echo $_smarty_tpl->tpl_vars['SELECTED_TYPE']->value;?>
&resource_id=<?php echo $_smarty_tpl->tpl_vars['SELECTED_RESOURCE']->value;?>
&date_from=<?php echo $_smarty_tpl->tpl_vars['DATE_FROM']->value;?>
&date_to=<?php echo $_smarty_tpl->tpl_vars['DATE_TO']->value;?>
">
        <span class="glyphicon glyphicon-th-list" style="margin-right:4px;"></span>
        Slot <span class="badge"><?php echo $_smarty_tpl->tpl_vars['TOT_SLOTS']->value;?>
</span>
      </a>
    </li>
    <li <?php if ($_smarty_tpl->tpl_vars['ACTIVE_TAB']->value == 'bookings') {?>class="active"<?php }?>>
      <a href="index.php?module=ATCAgenda&view=List&tab=bookings&agenda_type_code=<?php echo $_smarty_tpl->tpl_vars['SELECTED_TYPE']->value;?>
&resource_id=<?php echo $_smarty_tpl->tpl_vars['SELECTED_RESOURCE']->value;?>
&date_from=<?php echo $_smarty_tpl->tpl_vars['DATE_FROM']->value;?>
&date_to=<?php echo $_smarty_tpl->tpl_vars['DATE_TO']->value;?>
">
        <span class="glyphicon glyphicon-bookmark" style="margin-right:4px;"></span>
        Prenotazioni <span class="badge"><?php echo $_smarty_tpl->tpl_vars['TOT_BOOKINGS']->value;?>
</span>
      </a>
    </li>
  </ul>

  <div class="tab-content" style="background:#fff; border:1px solid #e1e5ea; border-top:none; border-radius:0 0 6px 6px; padding:0;">

        <div class="tab-pane <?php if ($_smarty_tpl->tpl_vars['ACTIVE_TAB']->value == 'slots' || $_smarty_tpl->tpl_vars['ACTIVE_TAB']->value == '') {?>active<?php }?>" id="tab-slots">

      <?php if ($_smarty_tpl->tpl_vars['DELETE_MESSAGE']->value) {?>
        <div class="alert alert-<?php echo $_smarty_tpl->tpl_vars['DELETE_MESSAGE']->value['type'];?>
" style="margin:12px 15px 0; border-radius:4px;">
          <span class="glyphicon glyphicon-<?php if ($_smarty_tpl->tpl_vars['DELETE_MESSAGE']->value['type'] == 'success') {?>ok-circle<?php } else { ?>remove-circle<?php }?>" style="margin-right:6px;"></span>
          <?php echo $_smarty_tpl->tpl_vars['DELETE_MESSAGE']->value['text'];?>

        </div>
      <?php }?>

      <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['SLOTS']->value) > 0) {?>

        <form id="atcagenda-bulk-form" method="GET" action="index.php">
          <input type="hidden" name="module" value="ATCAgenda">
          <input type="hidden" name="view" value="List">
          <input type="hidden" name="tab" value="slots">
          <input type="hidden" name="agenda_type_code" value="<?php echo $_smarty_tpl->tpl_vars['SELECTED_TYPE']->value;?>
">
          <input type="hidden" name="resource_id" value="<?php echo $_smarty_tpl->tpl_vars['SELECTED_RESOURCE']->value;?>
">
          <input type="hidden" name="date_from" value="<?php echo $_smarty_tpl->tpl_vars['DATE_FROM']->value;?>
">
          <input type="hidden" name="date_to" value="<?php echo $_smarty_tpl->tpl_vars['DATE_TO']->value;?>
">
          <input type="hidden" name="delete_slots" id="atcagenda-delete-slots-input" value="">

                    <div style="padding:10px 15px; display:flex; gap:8px; align-items:center; border-bottom:1px solid #e1e5ea; flex-wrap:wrap;">
            <button type="button" id="atcagenda-bulk-delete-btn"
                    class="btn btn-danger btn-sm" disabled
                    onclick="atcAgendaBulkDelete()">
              <span class="glyphicon glyphicon-trash" style="margin-right:4px;"></span>
              Elimina selezionati
            </button>
            <a href="index.php?module=ATCAgenda&view=List&tab=slots&delete_filtered=1&agenda_type_code=<?php echo $_smarty_tpl->tpl_vars['SELECTED_TYPE']->value;?>
&resource_id=<?php echo $_smarty_tpl->tpl_vars['SELECTED_RESOURCE']->value;?>
&date_from=<?php echo $_smarty_tpl->tpl_vars['DATE_FROM']->value;?>
&date_to=<?php echo $_smarty_tpl->tpl_vars['DATE_TO']->value;?>
"
               class="btn btn-warning btn-sm"
               onclick="return confirm('Eliminare tutti gli slot corrispondenti ai filtri attivi?')">
              <span class="glyphicon glyphicon-remove-circle" style="margin-right:4px;"></span>
              Elimina tutti gli slot filtrati
            </a>
            <span id="atcagenda-selected-count" style="font-size:12px; color:#6c7a8d; margin-left:4px;"></span>
          </div>

          <div style="overflow-x:auto;">
            <table class="table table-bordered table-hover" style="margin:0; font-size:13px;">
              <thead style="background:#f7f9fc;">
                <tr>
                  <th style="width:32px; text-align:center;">
                    <input type="checkbox" id="atcagenda-select-all" title="Seleziona tutti"
                           onchange="atcAgendaToggleAll(this)">
                  </th>
                  <th style="width:30px;">#</th>
                  <th>Tipo</th>
                  <th>Risorsa</th>
                  <th>Data</th>
                  <th>Inizio</th>
                  <th>Fine</th>
                  <th class="text-center">Capienza</th>
                  <th class="text-center">Prenotati</th>
                  <th class="text-center">Disponibili</th>
                  <th class="text-center">Stato</th>
                  <th class="text-center" style="width:100px;">Azioni</th>
                </tr>
              </thead>
              <tbody>
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['SLOTS']->value, 'slot', false, NULL, 'slotloop', array (
  'iteration' => true,
));
$_smarty_tpl->tpl_vars['slot']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['slot']->value) {
$_smarty_tpl->tpl_vars['slot']->do_else = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_slotloop']->value['iteration']++;
?>
                  <tr>
                    <td class="text-center">
                      <input type="checkbox" class="atcagenda-slot-cb" value="<?php echo $_smarty_tpl->tpl_vars['slot']->value['id'];?>
"
                             onchange="atcAgendaUpdateBulkBtn()">
                    </td>
                    <td style="color:#aaa; font-size:11px;"><?php echo (isset($_smarty_tpl->tpl_vars['__smarty_foreach_slotloop']->value['iteration']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_slotloop']->value['iteration'] : null);?>
</td>
                    <td><?php echo $_smarty_tpl->tpl_vars['slot']->value['tipo'];?>
</td>
                    <td><strong><?php echo $_smarty_tpl->tpl_vars['slot']->value['risorsa'];?>
</strong></td>
                    <td><?php echo $_smarty_tpl->tpl_vars['slot']->value['data'];?>
</td>
                    <td><?php echo $_smarty_tpl->tpl_vars['slot']->value['ora_inizio'];?>
</td>
                    <td><?php echo $_smarty_tpl->tpl_vars['slot']->value['ora_fine'];?>
</td>
                    <td class="text-center"><?php echo $_smarty_tpl->tpl_vars['slot']->value['capacity'];?>
</td>
                    <td class="text-center"><?php echo $_smarty_tpl->tpl_vars['slot']->value['booked_count'];?>
</td>
                    <td class="text-center">
                      <span style="font-weight:600; color:<?php if ($_smarty_tpl->tpl_vars['slot']->value['disponibili'] > 0) {?>#28a745<?php } else { ?>#e74c3c<?php }?>;">
                        <?php echo $_smarty_tpl->tpl_vars['slot']->value['disponibili'];?>

                      </span>
                    </td>
                    <td class="text-center">
                      <?php if ($_smarty_tpl->tpl_vars['slot']->value['status'] == 'available') {?>
                        <span class="label label-success">Disponibile</span>
                      <?php } elseif ($_smarty_tpl->tpl_vars['slot']->value['status'] == 'full') {?>
                        <span class="label label-danger">Completo</span>
                      <?php } else { ?>
                        <span class="label label-default">Bloccato</span>
                      <?php }?>
                    </td>
                    <td class="text-center" style="white-space:nowrap;">
                      <a href="index.php?module=ATCAgenda&view=List&edit_slot=<?php echo $_smarty_tpl->tpl_vars['slot']->value['id'];?>
&agenda_type_code=<?php echo $_smarty_tpl->tpl_vars['SELECTED_TYPE']->value;?>
&resource_id=<?php echo $_smarty_tpl->tpl_vars['SELECTED_RESOURCE']->value;?>
&date_from=<?php echo $_smarty_tpl->tpl_vars['DATE_FROM']->value;?>
&date_to=<?php echo $_smarty_tpl->tpl_vars['DATE_TO']->value;?>
"
                         class="btn btn-default btn-xs"
                         title="Modifica slot">
                        <span class="glyphicon glyphicon-pencil"></span>
                      </a>
                      <a href="index.php?module=ATCAgenda&view=List&tab=slots&delete_slot=<?php echo $_smarty_tpl->tpl_vars['slot']->value['id'];?>
&agenda_type_code=<?php echo $_smarty_tpl->tpl_vars['SELECTED_TYPE']->value;?>
&resource_id=<?php echo $_smarty_tpl->tpl_vars['SELECTED_RESOURCE']->value;?>
&date_from=<?php echo $_smarty_tpl->tpl_vars['DATE_FROM']->value;?>
&date_to=<?php echo $_smarty_tpl->tpl_vars['DATE_TO']->value;?>
"
                         class="btn btn-danger btn-xs"
                         title="Elimina slot"
                         onclick="return confirm('Eliminare questo slot?')">
                        <span class="glyphicon glyphicon-trash"></span>
                      </a>
                    </td>
                  </tr>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
              </tbody>
            </table>
          </div>

        </form>
        <?php if ($_smarty_tpl->tpl_vars['TOT_SLOTS']->value == 500) {?>
          <div style="padding:8px 15px; background:#fff3cd; font-size:12px; color:#856404;">
            <span class="glyphicon glyphicon-info-sign"></span>
            Visualizzati i primi 500 risultati — restringi i filtri per vedere tutti gli slot.
          </div>
        <?php }?>

      <?php } else { ?>
        <div style="padding:40px; text-align:center; color:#6c7a8d;">
          <span class="glyphicon glyphicon-th-list" style="font-size:36px; opacity:.3; display:block; margin-bottom:10px;"></span>
          Nessuno slot trovato per i criteri selezionati.
          &nbsp;<a href="index.php?module=ATCAgenda&view=List&new_slot=1" class="btn btn-success btn-sm">+ Nuovo Slot</a>
        </div>
      <?php }?>
    </div>

        <div class="tab-pane <?php if ($_smarty_tpl->tpl_vars['ACTIVE_TAB']->value == 'bookings') {?>active<?php }?>" id="tab-bookings">
      <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['BOOKINGS']->value) > 0) {?>
        <div style="overflow-x:auto;">
          <table class="table table-bordered table-hover" style="margin:0; font-size:13px;">
            <thead style="background:#f7f9fc;">
              <tr>
                <th style="width:30px;">#</th>
                <th>Tipo</th>
                <th>Risorsa</th>
                <th>Data Slot</th>
                <th>Orario</th>
                <th>Entità</th>
                <th>Contatto ID</th>
                <th class="text-center">Stato</th>
                <th>Creata il</th>
                <th>Note</th>
              </tr>
            </thead>
            <tbody>
              <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['BOOKINGS']->value, 'book', false, NULL, 'bookloop', array (
  'iteration' => true,
));
$_smarty_tpl->tpl_vars['book']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['book']->value) {
$_smarty_tpl->tpl_vars['book']->do_else = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_bookloop']->value['iteration']++;
?>
                <tr>
                  <td style="color:#aaa; font-size:11px;"><?php echo (isset($_smarty_tpl->tpl_vars['__smarty_foreach_bookloop']->value['iteration']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_bookloop']->value['iteration'] : null);?>
</td>
                  <td><?php echo $_smarty_tpl->tpl_vars['book']->value['tipo'];?>
</td>
                  <td><strong><?php echo $_smarty_tpl->tpl_vars['book']->value['risorsa'];?>
</strong></td>
                  <td><?php echo $_smarty_tpl->tpl_vars['book']->value['data'];?>
</td>
                  <td><?php echo $_smarty_tpl->tpl_vars['book']->value['ora_inizio'];?>
 – <?php echo $_smarty_tpl->tpl_vars['book']->value['ora_fine'];?>
</td>
                  <td>
                    <?php echo $_smarty_tpl->tpl_vars['book']->value['entity_type'];?>

                    <?php if ($_smarty_tpl->tpl_vars['book']->value['entity_id']) {?>
                      &nbsp;<a href="index.php?module=<?php echo $_smarty_tpl->tpl_vars['book']->value['entity_type'];?>
&view=Detail&record=<?php echo $_smarty_tpl->tpl_vars['book']->value['entity_id'];?>
" style="font-size:11px;">#<?php echo $_smarty_tpl->tpl_vars['book']->value['entity_id'];?>
</a>
                    <?php }?>
                  </td>
                  <td><?php echo $_smarty_tpl->tpl_vars['book']->value['contact_id'];?>
</td>
                  <td class="text-center">
                    <?php if ($_smarty_tpl->tpl_vars['book']->value['status'] == 'confirmed') {?>
                      <span class="label label-success">Confermata</span>
                    <?php } elseif ($_smarty_tpl->tpl_vars['book']->value['status'] == 'pending') {?>
                      <span class="label label-warning">In attesa</span>
                    <?php } else { ?>
                      <span class="label label-default">Annullata</span>
                    <?php }?>
                  </td>
                  <td style="font-size:11px; color:#6c7a8d;"><?php echo $_smarty_tpl->tpl_vars['book']->value['creata_il'];?>
</td>
                  <td style="max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; font-size:11px;" title="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['book']->value['notes'], ENT_QUOTES, 'UTF-8', true);?>
">
                    <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['book']->value['notes'],60,'…');?>

                  </td>
                </tr>
              <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </tbody>
          </table>
        </div>
      <?php } else { ?>
        <div style="padding:40px; text-align:center; color:#6c7a8d;">
          <span class="glyphicon glyphicon-bookmark" style="font-size:36px; opacity:.3; display:block; margin-bottom:10px;"></span>
          Nessuna prenotazione trovata per i criteri selezionati.
        </div>
      <?php }?>
    </div>

  </div>
    <?php echo '<script'; ?>
>
  var atcAgendaAllResources = <?php echo json_encode($_smarty_tpl->tpl_vars['RESOURCES']->value);?>
;
  <?php echo '</script'; ?>
>
  
  <?php echo '<script'; ?>
>
  // Cascade tipo→risorsa nel form filtri
  function atcAgendaFilterByType(typeCode) {
    var resourceSelect = document.getElementById('atcagenda-resource-filter');
    if (!resourceSelect) return;
    var current = resourceSelect.value;
    var opts    = resourceSelect.querySelectorAll('option[data-type-code]');
    opts.forEach(function(opt) {
      var show = !typeCode || opt.getAttribute('data-type-code') === typeCode;
      opt.style.display = show ? '' : 'none';
      if (!show && opt.selected) opt.selected = false;
    });
    // Ripristina selezione se ancora visibile
    if (current) {
      var selOpt = resourceSelect.querySelector('option[value="' + current + '"]');
      if (selOpt && selOpt.style.display !== 'none') resourceSelect.value = current;
    }
  }

  // Applica cascade al caricamento (filtro attivo)
  (function() {
    var typeSelect = document.querySelector('[name="agenda_type_code"]');
    if (typeSelect && typeSelect.value) atcAgendaFilterByType(typeSelect.value);
  }());

  // Seleziona/deseleziona tutte le checkbox
  function atcAgendaToggleAll(masterCb) {
    var cbs = document.querySelectorAll('.atcagenda-slot-cb');
    cbs.forEach(function(cb) { cb.checked = masterCb.checked; });
    atcAgendaUpdateBulkBtn();
  }

  // Aggiorna stato pulsante bulk e contatore
  function atcAgendaUpdateBulkBtn() {
    var checked = document.querySelectorAll('.atcagenda-slot-cb:checked');
    var btn     = document.getElementById('atcagenda-bulk-delete-btn');
    var counter = document.getElementById('atcagenda-selected-count');
    var master  = document.getElementById('atcagenda-select-all');

    if (btn)     btn.disabled = checked.length === 0;
    if (counter) counter.textContent = checked.length > 0 ? checked.length + ' selezionati' : '';

    if (master) {
      var all = document.querySelectorAll('.atcagenda-slot-cb');
      master.indeterminate = checked.length > 0 && checked.length < all.length;
      master.checked       = all.length > 0 && checked.length === all.length;
    }
  }

  // Invia il form bulk delete
  function atcAgendaBulkDelete() {
    var checked = document.querySelectorAll('.atcagenda-slot-cb:checked');
    if (checked.length === 0) return;
    if (!confirm('Eliminare ' + checked.length + ' slot selezionati?')) return;
    var ids = Array.prototype.map.call(checked, function(cb) { return cb.value; });
    document.getElementById('atcagenda-delete-slots-input').value = ids.join(',');
    document.getElementById('atcagenda-bulk-form').submit();
  }
  <?php echo '</script'; ?>
>
  

<?php }?>
</div><?php }
}
