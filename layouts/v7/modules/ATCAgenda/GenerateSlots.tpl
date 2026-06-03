{*+************************************************************************************
 * ATCAgenda — Form generazione slot automatica
 * URL: index.php?module=ATCAgenda&view=List&_atc=generate
 *************************************************************************************}

<div class="container-fluid atcagenda-generate" style="padding: 20px 30px; max-width: 860px;">

  {* ── Intestazione ───────────────────────────────────────────────────────────── *}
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

  {* ── Esito generazione ──────────────────────────────────────────────────────── *}
  {if $IS_POST}
    {if $GENERATE_ERROR}
      <div class="alert alert-danger" style="border-radius:6px;">
        <span class="glyphicon glyphicon-remove-circle" style="margin-right:6px;"></span>
        <strong>Errore:</strong> {$GENERATE_ERROR}
      </div>
    {elseif $GENERATE_RESULT}
      {if $GENERATE_RESULT.success}
        <div class="alert alert-success" style="border-radius:6px;">
          <span class="glyphicon glyphicon-ok-circle" style="margin-right:6px;"></span>
          <strong>Generazione completata.</strong>
          Slot creati: <strong>{$GENERATE_RESULT.generated}</strong> &nbsp;|&nbsp;
          Slot già esistenti saltati: <strong>{$GENERATE_RESULT.skipped}</strong>
          &nbsp;&nbsp;
          <a href="index.php?module=ATCAgenda&view=List" class="btn btn-success btn-xs" style="margin-left:10px;">
            Vedi lista slot
          </a>
        </div>
      {else}
        <div class="alert alert-danger" style="border-radius:6px;">
          <span class="glyphicon glyphicon-remove-circle" style="margin-right:6px;"></span>
          <strong>Errore:</strong> {$GENERATE_RESULT.error}
        </div>
      {/if}
    {/if}
  {/if}

  {* ── Form ───────────────────────────────────────────────────────────────────── *}
  <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:25px 28px;">
    <form method="POST" action="index.php?module=ATCAgenda&view=List" id="atcagenda-generate-form">
<input type="hidden" name="mode" value="generate">

      {* ── Selezione tipo agenda ─────────────────────────────────────────────── *}
      <div class="form-group">
        <label style="font-weight:600; color:#2c3e50;">
          Tipo Agenda <span class="text-danger">*</span>
        </label>
        <select id="atcagenda-type-select" class="form-control"
                onchange="atcAgendaFilterResources(this.value)">
          <option value="">— Seleziona tipo agenda —</option>
          {foreach from=$AGENDA_TYPES item=type}
            <option value="{$type.code}">{$type.name}</option>
          {/foreach}
        </select>
        <p class="help-block" style="font-size:12px;">
          Seleziona il tipo per filtrare le risorse disponibili.
        </p>
      </div>

      {* ── Selezione risorsa ─────────────────────────────────────────────────── *}
      <div class="form-group">
        <label style="font-weight:600; color:#2c3e50;">
          Risorsa <span class="text-danger">*</span>
        </label>
        <select name="resource_id" id="atcagenda-resource-select" class="form-control" required>
          <option value="">— Seleziona prima il tipo agenda —</option>
          {foreach from=$RESOURCES item=res}
            <option value="{$res.id}"
                    data-type-code="{$res.type_code}"
                    data-effective-capacity="{$res.effective_capacity}"
                    data-duration="{$res.slot_duration_minutes}"
                    {if $FORM_DATA.resource_id eq $res.id}selected{/if}
                    style="display:none;">
              {$res.name} — {$res.type_name}
              (durata: {$res.slot_duration_minutes} min, cap.: {$res.effective_capacity})
            </option>
          {/foreach}
        </select>
      </div>

      <hr style="border-color:#e1e5ea; margin: 20px 0;">

      {* ── Periodo ───────────────────────────────────────────────────────────── *}
      <div class="row">
        <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">
              Data inizio <span class="text-danger">*</span>
            </label>
            <input type="date" name="date_from" class="form-control" required
                   value="{$FORM_DATA.date_from}">
          </div>
        </div>
        <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">
              Data fine <span class="text-danger">*</span>
            </label>
            <input type="date" name="date_to" class="form-control" required
                   value="{$FORM_DATA.date_to}">
          </div>
        </div>
      </div>

      {* ── Orari ─────────────────────────────────────────────────────────────── *}
      <div class="row">
        <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">
              Ora inizio <span class="text-danger">*</span>
            </label>
            <input type="time" name="time_from" class="form-control" required
                   value="{$FORM_DATA.time_from}" step="900">
            <p class="help-block" style="font-size:12px;">Inizio della finestra giornaliera.</p>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">
              Ora fine <span class="text-danger">*</span>
            </label>
            <input type="time" name="time_to" class="form-control" required
                   value="{$FORM_DATA.time_to}" step="900">
            <p class="help-block" style="font-size:12px;">Fine della finestra giornaliera.</p>
          </div>
        </div>
      </div>

      <hr style="border-color:#e1e5ea; margin: 20px 0;">

      {* ── Giorni della settimana ─────────────────────────────────────────────── *}
      <div class="form-group">
        <label style="font-weight:600; color:#2c3e50; display:block; margin-bottom:10px;">
          Giorni della settimana <span class="text-danger">*</span>
        </label>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
          {assign var=dayLabels value=['','Lun','Mar','Mer','Gio','Ven','Sab','Dom']}
          {foreach from=[1,2,3,4,5,6,7] item=dayNum}
            <label style="
              display:inline-flex; align-items:center; gap:5px;
              padding:6px 14px; border:1px solid #ced4da; border-radius:4px;
              cursor:pointer; font-weight:normal; font-size:13px;
              background:{if in_array($dayNum, $FORM_DATA.days_of_week)}#1a3a6b{else}#fff{/if};
              color:{if in_array($dayNum, $FORM_DATA.days_of_week)}#fff{else}#2c3e50{/if};
            " class="atcagenda-day-label">
              <input type="checkbox"
                     name="days_of_week[]"
                     value="{$dayNum}"
                     style="display:none;"
                     {if in_array($dayNum, $FORM_DATA.days_of_week)}checked{/if}
                     onchange="atcAgendaToggleDay(this)">
              {$dayLabels[$dayNum]}
            </label>
          {/foreach}
        </div>
        <p class="help-block" style="font-size:12px; margin-top:8px;">
          1 = Lunedì … 7 = Domenica. La durata degli slot è definita dal tipo agenda.
        </p>
      </div>

      <hr style="border-color:#e1e5ea; margin: 20px 0;">

      {* ── Azioni ─────────────────────────────────────────────────────────────── *}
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

</div>{* /.container-fluid *}

{* ── Variabili JS con dati Smarty — PRIMA di {literal} ──────────────────────── *}
<script>
var atcAgendaResources = {$RESOURCES|@json_encode};
var atcAgendaSelected  = {$FORM_DATA.resource_id|default:0|intval};
</script>

{* ── JavaScript puro — TUTTO dentro {literal} ───────────────────────────────── *}
{literal}
<script>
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
</script>
{/literal}
