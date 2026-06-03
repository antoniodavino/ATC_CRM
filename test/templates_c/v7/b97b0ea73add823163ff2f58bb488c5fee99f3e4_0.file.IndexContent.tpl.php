<?php
/* Smarty version 4.5.5, created on 2026-05-15 18:08:26
  from 'C:\xampp\htdocs\ATC_CRM\layouts\v7\modules\HelpDesk\ServiceWizardCRM\IndexContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a07611a31fa39_52382810',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b97b0ea73add823163ff2f58bb488c5fee99f3e4' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\layouts\\v7\\modules\\HelpDesk\\ServiceWizardCRM\\IndexContent.tpl',
      1 => 1778779947,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a07611a31fa39_52382810 (Smarty_Internal_Template $_smarty_tpl) {
if ($_smarty_tpl->tpl_vars['SHOW_SERVICE_LIST']->value) {?>
<div class="main-container clearfix">
  <div class="editViewPageDiv viewContent">

    <div class="editViewHeader">
      <h4 class="editViewTitle">
        <span class="glyphicon glyphicon-th-large"></span>
        &nbsp;Sportello Digitale — Seleziona il servizio
      </h4>
      <div class="pull-right">
        <a href="javascript:history.back()" class="btn btn-default">
          <span class="glyphicon glyphicon-arrow-left"></span>
          Torna al contatto
        </a>
      </div>
    </div>

    <div class="editViewBody">
      <div class="editViewContents">

                <div class="alert alert-info" style="margin-bottom:20px;">
          <span class="glyphicon glyphicon-user"></span>
          &nbsp;Stai avviando un servizio per: <strong><?php echo $_smarty_tpl->tpl_vars['CONTACT_NAME']->value;?>
</strong>
        </div>

                <div class="row" style="margin:0;">
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['SERVICES']->value, 'svc', false, NULL, 'svcloop', array (
  'index' => true,
));
$_smarty_tpl->tpl_vars['svc']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['svc']->value) {
$_smarty_tpl->tpl_vars['svc']->do_else = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_svcloop']->value['index']++;
?>

            <?php if ((isset($_smarty_tpl->tpl_vars['__smarty_foreach_svcloop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_svcloop']->value['index'] : null)%3 == 0 && (isset($_smarty_tpl->tpl_vars['__smarty_foreach_svcloop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_svcloop']->value['index'] : null) > 0) {?>
              </div><div class="row" style="margin:0 0 16px;">
            <?php }?>

            <div class="col-md-4" style="margin-bottom:16px;">
              <a href="index.php?module=HelpDesk&view=ServiceWizardCRM&serviceId=<?php echo $_smarty_tpl->tpl_vars['svc']->value['id'];?>
&contactId=<?php echo $_GET['contactId'];?>
"
                 style="display:block; text-decoration:none; color:inherit;">
                <div class="panel panel-default"
                     style="cursor:pointer; transition:border-color 0.15s; height:100%;"
                     onmouseover="this.style.borderColor='#337ab7'"
                     onmouseout="this.style.borderColor='#ddd'">
                  <div class="panel-body text-center">
                    <div style="font-size:28px; color:#337ab7; margin-bottom:10px;">
                      <i class="ti <?php echo $_smarty_tpl->tpl_vars['svc']->value['icon'];?>
"></i>
                    </div>
                    <div style="font-weight:600; font-size:13px; color:#333; margin-bottom:6px;">
                      <?php echo $_smarty_tpl->tpl_vars['svc']->value['label'];?>

                    </div>
                    <div class="text-muted" style="font-size:11px; line-height:1.4;">
                      <?php echo $_smarty_tpl->tpl_vars['svc']->value['description'];?>

                    </div>
                    <div style="margin-top:10px;">
                      <span class="label label-default"><?php echo $_smarty_tpl->tpl_vars['svc']->value['category'];?>
</span>
                    </div>
                  </div>
                </div>
              </a>
            </div>

          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </div>

      </div>
    </div>

  </div>
</div>

<?php } elseif ($_smarty_tpl->tpl_vars['SERVICE_CONFIG']->value) {?>
<div class="main-container clearfix">
  <div class="editViewPageDiv viewContent">

    <div class="editViewHeader">
      <h4 class="editViewTitle">
        <span class="glyphicon glyphicon-th-large"></span>
        &nbsp;Sportello Digitale — <?php echo $_smarty_tpl->tpl_vars['SERVICE_LABEL']->value;?>

      </h4>
      <div class="pull-right">
        <a href="index.php?module=HelpDesk&view=ServiceWizardCRM&contactId=<?php echo $_GET['contactId'];?>
"
           class="btn btn-default">
          <span class="glyphicon glyphicon-arrow-left"></span>
          Cambia servizio
        </a>
        &nbsp;
        <a href="index.php?module=Contacts&view=Detail&record=<?php echo $_GET['contactId'];?>
"
           class="btn btn-default">
          Torna al contatto
        </a>
      </div>
    </div>

    <div class="editViewBody">
      <div class="editViewContents">

                <div class="alert alert-info">
          <span class="glyphicon glyphicon-user"></span>
          &nbsp;Servizio per: <strong><?php echo $_smarty_tpl->tpl_vars['CONTACT_NAME']->value;?>
</strong>
        </div>

                <div class="row" id="wizard-progress" style="margin-bottom:20px;">
        </div>

                <div id="wizard-container">
          <div class="text-center" style="padding:40px;">
            <span class="glyphicon glyphicon-refresh spinning"></span>
            &nbsp;Caricamento wizard...
          </div>
        </div>

                <div id="wizard-summary" style="display:none;">
          <div class="panel panel-default">
            <div class="panel-heading">
              <h4 class="panel-title">Riepilogo richiesta</h4>
            </div>
            <div class="panel-body" id="summary-content"></div>
          </div>
          <div class="alert alert-warning">
            <span class="glyphicon glyphicon-warning-sign"></span>
            Stai aprendo una pratica per conto di <strong><?php echo $_smarty_tpl->tpl_vars['CONTACT_NAME']->value;?>
</strong>.
            La pratica sarà visibile sul portale del cittadino.
          </div>
          <div class="form-group">
            <button class="btn btn-default" onclick="wizardPrevStep()">
              <span class="glyphicon glyphicon-arrow-left"></span> Indietro
            </button>
            <button class="btn btn-success" id="btn-submit" onclick="wizardSubmit()">
              <span class="glyphicon glyphicon-ok"></span> Crea pratica
            </button>
          </div>
        </div>

                <div id="wizard-done" style="display:none; text-align:center; padding:40px;">
          <span class="glyphicon glyphicon-ok-circle"
                style="font-size:60px; color:#5cb85c;"></span>
          <h3 style="margin-top:16px; color:#3c763d;">Pratica creata con successo</h3>
          <p class="text-muted" id="ticket-number"></p>
          <p class="text-muted">
            Il cittadino potrà seguire l'evoluzione della pratica dal portale.
          </p>
          <a id="link-to-ticket" href="#" class="btn btn-success">
            <span class="glyphicon glyphicon-file"></span>
            Vai alla pratica
          </a>
          &nbsp;
          <a href="index.php?module=Contacts&view=Detail&record=<?php echo $_GET['contactId'];?>
"
             class="btn btn-default">
            Torna al contatto
          </a>
        </div>

      </div>
    </div>

  </div>
</div>

<?php } else { ?>
<div class="main-container clearfix">
  <div class="editViewPageDiv viewContent">
    <div class="editViewBody">
      <div class="alert alert-danger">
        <span class="glyphicon glyphicon-exclamation-sign"></span>
        &nbsp;<?php echo (($tmp = $_smarty_tpl->tpl_vars['ERROR']->value ?? null)===null||$tmp==='' ? 'Servizio non trovato.' ?? null : $tmp);?>

      </div>
      <a href="javascript:history.back()" class="btn btn-default">
        <span class="glyphicon glyphicon-arrow-left"></span> Indietro
      </a>
    </div>
  </div>
</div>
<?php }?>

<link rel="stylesheet" href="portal/libraries/tabler-icons/tabler-icons.min.css">

<?php echo '<script'; ?>
>
(function() {
  var serviceConfig = <?php echo (($tmp = $_smarty_tpl->tpl_vars['SERVICE_CONFIG_JS']->value ?? null)===null||$tmp==='' ? 'null' ?? null : $tmp);?>
;
  var contactData   = <?php echo (($tmp = $_smarty_tpl->tpl_vars['CONTACT_DATA_JS']->value ?? null)===null||$tmp==='' ? '{}' ?? null : $tmp);?>
;
  var contactId     = <?php echo (($tmp = $_smarty_tpl->tpl_vars['CONTACT_ID']->value ?? null)===null||$tmp==='' ? 0 ?? null : $tmp);?>
;

  if (!serviceConfig) return;

  var currentStep = 0;
  var formData    = {};
  var steps       = serviceConfig.steps.filter(function(s) {
    return s.type !== 'info';
  });

  // Pre-compila dati anagrafici
  if (contactData.firstname) {
    formData['nome']           = contactData.firstname;
    formData['cognome']        = contactData.lastname;
    formData['data_nascita']   = contactData.birthday || '';
    formData['telefono']       = contactData.mobile || contactData.phone || '';
    formData['nome_bambino']   = contactData.firstname;
    formData['cognome_bambino']= contactData.lastname;
  }

  function fieldVisible(field) {
    if (!field.show_if) return true;
    var dep = formData[field.show_if.field];
    if (field.show_if.value)     return dep === field.show_if.value;
    if (field.show_if.value_not) return dep !== field.show_if.value_not;
    return true;
  }

  function renderProgress() {
    var html = '';
    steps.forEach(function(step, idx) {
      var active  = idx === currentStep;
      var done    = idx < currentStep;
      var bg      = done ? '#dff0d8' : (active ? '#337ab7' : '#f5f5f5');
      var color   = done ? '#3c763d' : (active ? '#fff' : '#777');
      var border  = done ? '#d6e9c6' : (active ? '#337ab7' : '#ddd');
      html += '<div class="col-md-' + Math.floor(12/steps.length) + '">' +
              '<div style="padding:8px; text-align:center; font-size:12px; font-weight:' +
              (active ? '600' : '400') + '; background:' + bg + '; color:' + color +
              '; border:1px solid ' + border + '; border-radius:4px;">' +
              (done ? '<span class="glyphicon glyphicon-ok"></span> ' : '') +
              step.title + '</div></div>';
    });
    jQuery('#wizard-progress').html(html);
  }

  function renderField(field) {
    if (!fieldVisible(field)) return '';

    var required = field.required ?
      '<span class="text-danger" title="Obbligatorio"> *</span>' : '';
    var val = formData[field.name] || '';
    var html = '<div class="form-group col-md-6" data-field="' + field.name + '">' +
               '<label class="control-label">' + field.label + required + '</label>';

    if (field.type === 'select') {
      html += '<select class="form-control" data-name="' + field.name + '">' +
              '<option value="">— Seleziona —</option>';
      (field.options || []).forEach(function(opt) {
        var val = (typeof opt === 'object') ? (opt.value || opt.label || JSON.stringify(opt)) : opt;
        html += '<option value="' + val + '"' + (formData[field.name] === val ? ' selected' : '') +
                '>' + val + '</option>';
      });
      html += '</select>';
    } else if (field.type === 'radio') {
      html += '<div>';
      (field.options || []).forEach(function(opt) {
        var val = (typeof opt === 'object') ? (opt.value || opt.label || JSON.stringify(opt)) : opt;
        html += '<div class="radio"><label>' +
                '<input type="radio" name="' + field.name + '" value="' + val + '"' +
                (formData[field.name] === val ? ' checked' : '') + '> ' + val +
                '</label></div>';
      });
      html += '</div>';
    } else if (field.type === 'textarea') {
      html += '<textarea class="form-control" rows="3" data-name="' + field.name +
              '">' + val + '</textarea>';
    } else if (field.type === 'file') {
      html += '<input type="file" class="form-control" data-name="' + field.name +
              '" accept="' + (field.accept || '') + '">';
    } else {
      html += '<input type="' + (field.type || 'text') + '" class="form-control"' +
              ' data-name="' + field.name + '" value="' + val + '">';
    }

    html += '</div>';
    return html;
  }

  function renderStep() {
    var step = steps[currentStep];
    if (!step) { showSummary(); return; }

    var html = '<div class="row">';
    if (step.info) {
      html += '<div class="col-md-12"><div class="alert alert-info">' +
              '<span class="glyphicon glyphicon-info-sign"></span> ' +
              step.info + '</div></div>';
    }
    (step.fields || []).forEach(function(f) { html += renderField(f); });
    html += '</div>';
    html += '<div class="form-group" style="margin-top:16px;">';
    if (currentStep > 0) {
      html += '<button class="btn btn-default" onclick="wizardPrev()">' +
              '<span class="glyphicon glyphicon-arrow-left"></span> Indietro</button> ';
    }
    if (step.optional) {
      html += '<button class="btn btn-default" onclick="wizardSkip()">Salta</button> ';
    }
    html += '<button class="btn btn-success" onclick="wizardNext()">' +
            'Avanti <span class="glyphicon glyphicon-arrow-right"></span></button>';
    html += '</div>';

    jQuery('#wizard-container').show().html(html);
    jQuery('#wizard-summary').hide();
    bindFieldEvents();
    renderProgress();
  }

  function bindFieldEvents() {
    jQuery('#wizard-container [data-name]').on('change keyup', function() {
      var name = jQuery(this).data('name');
      formData[name] = jQuery(this).val();
      steps.forEach(function(step) {
        (step.fields || []).forEach(function(f) {
          var el = jQuery('#wizard-container [data-field="' + f.name + '"]');
          if (el.length) el.toggle(fieldVisible(f));
        });
      });
    });
    jQuery('#wizard-container input[type="radio"]').on('change', function() {
      formData[jQuery(this).attr('name')] = jQuery(this).val();
    });
  }

  function validateStep() {
    var step = steps[currentStep];
    if (!step) return true;
    var valid = true;
    (step.fields || []).forEach(function(f) {
      if (f.required && fieldVisible(f) && !formData[f.name]) {
        jQuery('#wizard-container [data-name="' + f.name + '"]')
          .closest('.form-group').addClass('has-error');
        valid = false;
      } else {
        jQuery('#wizard-container [data-name="' + f.name + '"]')
          .closest('.form-group').removeClass('has-error');
      }
    });
    return valid;
  }

  function showSummary() {
    var lines = '';
    (serviceConfig.summary_template || []).forEach(function(entry) {
      var val = '';
      if (entry.fields) {
        val = entry.fields.map(function(f) { return formData[f] || ''; })
              .filter(Boolean).join(' ');
      } else {
        val = formData[entry.field] || '';
      }
      if (val) {
        lines += '<tr><td style="font-weight:600; padding:8px; width:40%;">' +
                 entry.label + '</td>' +
                 '<td style="padding:8px;">' + val + '</td></tr>';
      }
    });
    jQuery('#summary-content').html(
      '<table class="table table-condensed"><tbody>' + lines + '</tbody></table>'
    );
    jQuery('#wizard-container').hide();
    jQuery('#wizard-summary').show();
    renderProgress();
  }

  window.wizardNext = function() {
    if (!validateStep()) return;
    currentStep++;
    if (currentStep >= steps.length) { showSummary(); }
    else { renderStep(); }
  };
  window.wizardPrev = function() {
    if (currentStep > 0) { currentStep--; renderStep(); }
  };
  window.wizardSkip = function() {
    currentStep++;
    if (currentStep >= steps.length) { showSummary(); }
    else { renderStep(); }
  };
  window.wizardPrevStep = function() {
    currentStep = steps.length - 1;
    renderStep();
  };

  window.wizardSubmit = function() {
    var btn = jQuery('#btn-submit');
    btn.prop('disabled', true).html(
      '<span class="glyphicon glyphicon-refresh spinning"></span> Creazione in corso...'
    );

    var lines = [];
    (serviceConfig.summary_template || []).forEach(function(entry) {
      var val = '';
      if (entry.fields) {
        val = entry.fields.map(function(f) { return formData[f] || ''; })
              .filter(Boolean).join(' ');
      } else { val = formData[entry.field] || ''; }
      if (val) lines.push(entry.label + ': ' + val);
    });

    jQuery.post('index.php', {
      module:           'HelpDesk',
      view:             'ServiceWizardCRM',
      action_type:      'save',
      contact_id:       contactId,
      service_id:       serviceConfig.id,
      service_label:    serviceConfig.label || serviceConfig.title || serviceConfig.id || 'Servizio',
      ticket_category:  serviceConfig.ticket ? serviceConfig.ticket.category : 'Richiesta Servizio Comunale',
      ticket_priority:  serviceConfig.ticket ? serviceConfig.ticket.priority : 'Normal',
      description:      lines.join('\n')
    }, function(res) {
      if (res && res.success && res.ticket_id) {
        jQuery('#ticket-number').text('Numero pratica: ' + (res.ticket_no || res.ticket_id));
        jQuery('#link-to-ticket').attr(
          'href',
          'index.php?module=HelpDesk&view=DetailView&record=' + res.ticket_id
        );
        jQuery('#wizard-summary').hide();
        jQuery('#wizard-done').show();
      } else {
        alert('Errore nella creazione della pratica: ' + (res.error || 'Riprova.'));
        btn.prop('disabled', false).html(
          '<span class="glyphicon glyphicon-ok"></span> Crea pratica'
        );
      }
    }, 'json').fail(function() {
      alert('Errore di rete. Riprova.');
      btn.prop('disabled', false).html(
        '<span class="glyphicon glyphicon-ok"></span> Crea pratica'
      );
    });
  };

  jQuery(document).ready(function() { renderStep(); });

})();
<?php echo '</script'; ?>
>

<style>
.spinning { animation: spin 1s linear infinite; display:inline-block; }
@keyframes spin { from { transform:rotate(0deg); } to { transform:rotate(360deg); } }
.form-group.has-error .form-control { border-color:#a94442; }
.form-group.has-error select        { border-color:#a94442; }
</style>
<?php }
}
