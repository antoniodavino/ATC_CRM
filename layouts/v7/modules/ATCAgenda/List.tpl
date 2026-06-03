{*+************************************************************************************
 * ATCAgenda — Lista slot, form nuovo/modifica, import CSV
 * URL: index.php?module=ATCAgenda&view=List
 *************************************************************************************}

<div class="container-fluid atcagenda-list" style="padding: 20px 30px;">

{* ══════════════════════════════════════════════════════════════════════════════════ *}
{* FORM NUOVO / MODIFICA SLOT                                                        *}
{* ══════════════════════════════════════════════════════════════════════════════════ *}
{if $SHOW_SLOT_FORM}

  {* Intestazione *}
  <div class="row" style="margin-bottom: 20px;">
    <div class="col-sm-8">
      <h3 style="margin:0; color:#2c3e50;">
        <span class="glyphicon glyphicon-{if $SLOT_ID gt 0}pencil{else}plus-sign{/if}" style="margin-right:8px; color:#1a3a6b;"></span>
        {if $SLOT_ID gt 0}Modifica Slot #{$SLOT_ID}{else}Nuovo Slot{/if}
      </h3>
      <p style="color:#6c7a8d; margin-top:4px; font-size:13px;">
        {if $SLOT_ID gt 0}Modifica i dati dello slot selezionato.{else}Inserisci manualmente un nuovo slot agenda.{/if}
      </p>
    </div>
    <div class="col-sm-4 text-right" style="padding-top:6px;">
      <a href="index.php?module=ATCAgenda&view=List" class="btn btn-default btn-sm">
        <span class="glyphicon glyphicon-arrow-left" style="margin-right:4px;"></span>Torna alla lista
      </a>
    </div>
  </div>

  {* Esito operazione *}
  {if $SLOT_FORM_ERROR}
    <div class="alert alert-danger" style="border-radius:6px;">
      <span class="glyphicon glyphicon-remove-circle" style="margin-right:6px;"></span>
      <strong>Errore:</strong> {$SLOT_FORM_ERROR}
    </div>
  {/if}
  {if $SLOT_FORM_OK}
    <div class="alert alert-success" style="border-radius:6px;">
      <span class="glyphicon glyphicon-ok-circle" style="margin-right:6px;"></span>
      {$SLOT_FORM_OK}
      &nbsp;&nbsp;<a href="index.php?module=ATCAgenda&view=List" class="btn btn-success btn-xs" style="margin-left:8px;">Vedi lista slot</a>
    </div>
  {/if}

  {* Form *}
  <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:25px 28px;">
    <form method="POST" action="index.php?module=ATCAgenda&view=List" id="atcagenda-slot-form">
      {if $SLOT_ID gt 0}
        <input type="hidden" name="edit_slot" value="{$SLOT_ID}">
      {else}
        <input type="hidden" name="new_slot" value="1">
      {/if}
      <input type="hidden" name="slot_id" value="{$SLOT_ID}">

      <div class="row">
        {* Tipo agenda (solo per cascade JS — non inviato) *}
        <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Tipo Agenda</label>
            <select id="atcslot-type-select" class="form-control"
                    onchange="atcSlotFilterResources(this.value)">
              <option value="">— Seleziona tipo agenda —</option>
              {foreach from=$AGENDA_TYPES item=type}
                <option value="{$type.code}">{$type.name}</option>
              {/foreach}
            </select>
            <p class="help-block" style="font-size:12px;">Filtra le risorse disponibili.</p>
          </div>
        </div>

        {* Risorsa *}
        <div class="col-sm-6">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Risorsa <span class="text-danger">*</span></label>
            <select name="resource_id" id="atcslot-resource-select" class="form-control" required
                    onchange="atcSlotUpdateCapacity(this)">
              <option value="">— Seleziona prima il tipo agenda —</option>
              {foreach from=$RESOURCES item=res}
                <option value="{$res.id}"
                        data-type-code="{$res.type_code}"
                        data-default-capacity="{$res.default_capacity}"
                        {if $SLOT_FORM_DATA.resource_id eq $res.id}selected{/if}
                        style="display:none;">
                  {$res.name} — {$res.type_name}
                </option>
              {/foreach}
            </select>
          </div>
        </div>
      </div>

      <div class="row">
        {* Data *}
        <div class="col-sm-4">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Data <span class="text-danger">*</span></label>
            <input type="date" name="slot_date" class="form-control" required
                   value="{$SLOT_FORM_DATA.slot_date}">
          </div>
        </div>

        {* Ora inizio *}
        <div class="col-sm-2">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Ora inizio <span class="text-danger">*</span></label>
            <input type="time" name="time_from" class="form-control" required
                   value="{$SLOT_FORM_DATA.time_from}" step="900">
          </div>
        </div>

        {* Ora fine *}
        <div class="col-sm-2">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Ora fine <span class="text-danger">*</span></label>
            <input type="time" name="time_to" class="form-control" required
                   value="{$SLOT_FORM_DATA.time_to}" step="900">
          </div>
        </div>

        {* Capienza *}
        <div class="col-sm-2">
          <div class="form-group">
            <label style="font-weight:600; color:#2c3e50;">Capienza <span class="text-danger">*</span></label>
            <input type="number" name="capacity" id="atcslot-capacity" class="form-control" required
                   min="1" value="{$SLOT_FORM_DATA.capacity|default:1}">
          </div>
        </div>
      </div>

      <hr style="border-color:#e1e5ea; margin:20px 0;">

      <div style="display:flex; justify-content:flex-end; gap:10px;">
        <a href="index.php?module=ATCAgenda&view=List" class="btn btn-default">Annulla</a>
        <button type="submit" class="btn btn-primary">
          <span class="glyphicon glyphicon-floppy-disk" style="margin-right:5px;"></span>
          {if $SLOT_ID gt 0}Salva modifiche{else}Crea slot{/if}
        </button>
      </div>
    </form>
  </div>

  {* Dati JS — PRIMA di {literal} *}
  <script>
  var atcSlotResources = {$RESOURCES|@json_encode};
  var atcSlotSelected  = {$SLOT_FORM_DATA.resource_id|default:0|intval};
  </script>
  {literal}
  <script>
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
  </script>
  {/literal}

{* ══════════════════════════════════════════════════════════════════════════════════ *}
{* IMPORT CSV                                                                        *}
{* ══════════════════════════════════════════════════════════════════════════════════ *}
{elseif $SHOW_CSV_IMPORT}

  {* Intestazione *}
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

  {* Esito import *}
  {if $CSV_ERROR}
    <div class="alert alert-danger" style="border-radius:6px;">
      <span class="glyphicon glyphicon-remove-circle" style="margin-right:6px;"></span>
      <strong>Errore:</strong> {$CSV_ERROR}
    </div>
  {/if}
  {if $CSV_RESULT}
    <div class="alert alert-{if $CSV_RESULT.created gt 0}success{else}warning{/if}" style="border-radius:6px;">
      <span class="glyphicon glyphicon-ok-circle" style="margin-right:6px;"></span>
      <strong>Import completato.</strong>
      Slot creati: <strong>{$CSV_RESULT.created}</strong> &nbsp;|&nbsp;
      Già esistenti (saltati): <strong>{$CSV_RESULT.skipped}</strong>
      {if $CSV_RESULT.created gt 0}
        &nbsp;&nbsp;<a href="index.php?module=ATCAgenda&view=List" class="btn btn-success btn-xs" style="margin-left:8px;">Vedi lista slot</a>
      {/if}
    </div>
    {if $CSV_RESULT.row_errors|count gt 0}
      <div style="background:#fff3cd; border:1px solid #ffc107; border-radius:6px; padding:14px 18px; margin-bottom:18px;">
        <strong style="color:#856404;">Righe con errori ({$CSV_RESULT.row_errors|count}):</strong>
        <ul style="margin:8px 0 0; padding-left:20px; font-size:12px; color:#856404;">
          {foreach from=$CSV_RESULT.row_errors item=rowErr}
            <li>{$rowErr}</li>
          {/foreach}
        </ul>
      </div>
    {/if}
  {/if}

  {* Form upload *}
  <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:25px 28px;">
    <form method="POST" action="index.php?module=ATCAgenda&view=List" enctype="multipart/form-data">
      <input type="hidden" name="import_csv" value="1">

      <div class="form-group">
        <label style="font-weight:600; color:#2c3e50;">File CSV <span class="text-danger">*</span></label>
        <input type="file" name="csv_file" accept=".csv,text/csv" required class="form-control">
        <p class="help-block" style="font-size:12px;">File .csv con separatore virgola.</p>
      </div>

      {* Formato atteso *}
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

{* ══════════════════════════════════════════════════════════════════════════════════ *}
{* VISTA LISTA PRINCIPALE                                                            *}
{* ══════════════════════════════════════════════════════════════════════════════════ *}
{else}

  {* Intestazione modulo *}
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

  {* Card riepilogo *}
  <div class="row" style="margin-bottom: 20px;">
    <div class="col-sm-4">
      <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:15px 20px; border-left:4px solid #1a3a6b;">
        <div style="font-size:28px; font-weight:700; color:#1a3a6b;">{$TOT_SLOTS}</div>
        <div style="font-size:12px; color:#6c7a8d; text-transform:uppercase; letter-spacing:.5px;">Slot nel periodo</div>
      </div>
    </div>
    <div class="col-sm-4">
      <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:15px 20px; border-left:4px solid #28a745;">
        <div style="font-size:28px; font-weight:700; color:#28a745;">{$TOT_AVAIL}</div>
        <div style="font-size:12px; color:#6c7a8d; text-transform:uppercase; letter-spacing:.5px;">Slot disponibili</div>
      </div>
    </div>
    <div class="col-sm-4">
      <div style="background:#fff; border:1px solid #e1e5ea; border-radius:6px; padding:15px 20px; border-left:4px solid #e67e22;">
        <div style="font-size:28px; font-weight:700; color:#e67e22;">{$TOT_BOOKINGS}</div>
        <div style="font-size:12px; color:#6c7a8d; text-transform:uppercase; letter-spacing:.5px;">Prenotazioni</div>
      </div>
    </div>
  </div>

  {* Form filtri *}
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
            {foreach from=$AGENDA_TYPES item=type}
              <option value="{$type.code}" {if $SELECTED_TYPE eq $type.code}selected{/if}>
                {$type.name}
              </option>
            {/foreach}
          </select>
        </div>
        <div class="col-sm-3">
          <label style="font-size:12px; color:#6c7a8d; font-weight:600;">RISORSA</label>
          <select name="resource_id" id="atcagenda-resource-filter" class="form-control input-sm">
            <option value="">— Tutte —</option>
            {foreach from=$RESOURCES item=res}
              <option value="{$res.id}"
                      data-type-code="{$res.type_code}"
                      {if $SELECTED_RESOURCE eq $res.id}selected{/if}>
                {$res.name}
              </option>
            {/foreach}
          </select>
        </div>
        <div class="col-sm-2">
          <label style="font-size:12px; color:#6c7a8d; font-weight:600;">DA</label>
          <input type="date" name="date_from" class="form-control input-sm" value="{$DATE_FROM}">
        </div>
        <div class="col-sm-2">
          <label style="font-size:12px; color:#6c7a8d; font-weight:600;">A</label>
          <input type="date" name="date_to" class="form-control input-sm" value="{$DATE_TO}">
        </div>
        <div class="col-sm-2" style="padding-top:18px;">
          <button type="submit" class="btn btn-default btn-sm btn-block">
            <span class="glyphicon glyphicon-filter"></span> Filtra
          </button>
        </div>
      </div>
    </form>
  </div>

  {* Tabs *}
  <ul class="nav nav-tabs" style="margin-bottom:0; border-color:#e1e5ea;">
    <li {if $ACTIVE_TAB eq 'slots' or $ACTIVE_TAB eq ''}class="active"{/if}>
      <a href="index.php?module=ATCAgenda&view=List&tab=slots&agenda_type_code={$SELECTED_TYPE}&resource_id={$SELECTED_RESOURCE}&date_from={$DATE_FROM}&date_to={$DATE_TO}">
        <span class="glyphicon glyphicon-th-list" style="margin-right:4px;"></span>
        Slot <span class="badge">{$TOT_SLOTS}</span>
      </a>
    </li>
    <li {if $ACTIVE_TAB eq 'bookings'}class="active"{/if}>
      <a href="index.php?module=ATCAgenda&view=List&tab=bookings&agenda_type_code={$SELECTED_TYPE}&resource_id={$SELECTED_RESOURCE}&date_from={$DATE_FROM}&date_to={$DATE_TO}">
        <span class="glyphicon glyphicon-bookmark" style="margin-right:4px;"></span>
        Prenotazioni <span class="badge">{$TOT_BOOKINGS}</span>
      </a>
    </li>
  </ul>

  <div class="tab-content" style="background:#fff; border:1px solid #e1e5ea; border-top:none; border-radius:0 0 6px 6px; padding:0;">

    {* ── TAB SLOT ─────────────────────────────────────────────────────────────── *}
    <div class="tab-pane {if $ACTIVE_TAB eq 'slots' or $ACTIVE_TAB eq ''}active{/if}" id="tab-slots">

      {if $DELETE_MESSAGE}
        <div class="alert alert-{$DELETE_MESSAGE.type}" style="margin:12px 15px 0; border-radius:4px;">
          <span class="glyphicon glyphicon-{if $DELETE_MESSAGE.type eq 'success'}ok-circle{else}remove-circle{/if}" style="margin-right:6px;"></span>
          {$DELETE_MESSAGE.text}
        </div>
      {/if}

      {if $SLOTS|count gt 0}

        <form id="atcagenda-bulk-form" method="GET" action="index.php">
          <input type="hidden" name="module" value="ATCAgenda">
          <input type="hidden" name="view" value="List">
          <input type="hidden" name="tab" value="slots">
          <input type="hidden" name="agenda_type_code" value="{$SELECTED_TYPE}">
          <input type="hidden" name="resource_id" value="{$SELECTED_RESOURCE}">
          <input type="hidden" name="date_from" value="{$DATE_FROM}">
          <input type="hidden" name="date_to" value="{$DATE_TO}">
          <input type="hidden" name="delete_slots" id="atcagenda-delete-slots-input" value="">

          {* Toolbar bulk *}
          <div style="padding:10px 15px; display:flex; gap:8px; align-items:center; border-bottom:1px solid #e1e5ea; flex-wrap:wrap;">
            <button type="button" id="atcagenda-bulk-delete-btn"
                    class="btn btn-danger btn-sm" disabled
                    onclick="atcAgendaBulkDelete()">
              <span class="glyphicon glyphicon-trash" style="margin-right:4px;"></span>
              Elimina selezionati
            </button>
            <a href="index.php?module=ATCAgenda&view=List&tab=slots&delete_filtered=1&agenda_type_code={$SELECTED_TYPE}&resource_id={$SELECTED_RESOURCE}&date_from={$DATE_FROM}&date_to={$DATE_TO}"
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
                {foreach from=$SLOTS item=slot name=slotloop}
                  <tr>
                    <td class="text-center">
                      <input type="checkbox" class="atcagenda-slot-cb" value="{$slot.id}"
                             onchange="atcAgendaUpdateBulkBtn()">
                    </td>
                    <td style="color:#aaa; font-size:11px;">{$smarty.foreach.slotloop.iteration}</td>
                    <td>{$slot.tipo}</td>
                    <td><strong>{$slot.risorsa}</strong></td>
                    <td>{$slot.data}</td>
                    <td>{$slot.ora_inizio}</td>
                    <td>{$slot.ora_fine}</td>
                    <td class="text-center">{$slot.capacity}</td>
                    <td class="text-center">{$slot.booked_count}</td>
                    <td class="text-center">
                      <span style="font-weight:600; color:{if $slot.disponibili gt 0}#28a745{else}#e74c3c{/if};">
                        {$slot.disponibili}
                      </span>
                    </td>
                    <td class="text-center">
                      {if $slot.status eq 'available'}
                        <span class="label label-success">Disponibile</span>
                      {elseif $slot.status eq 'full'}
                        <span class="label label-danger">Completo</span>
                      {else}
                        <span class="label label-default">Bloccato</span>
                      {/if}
                    </td>
                    <td class="text-center" style="white-space:nowrap;">
                      <a href="index.php?module=ATCAgenda&view=List&edit_slot={$slot.id}&agenda_type_code={$SELECTED_TYPE}&resource_id={$SELECTED_RESOURCE}&date_from={$DATE_FROM}&date_to={$DATE_TO}"
                         class="btn btn-default btn-xs"
                         title="Modifica slot">
                        <span class="glyphicon glyphicon-pencil"></span>
                      </a>
                      <a href="index.php?module=ATCAgenda&view=List&tab=slots&delete_slot={$slot.id}&agenda_type_code={$SELECTED_TYPE}&resource_id={$SELECTED_RESOURCE}&date_from={$DATE_FROM}&date_to={$DATE_TO}"
                         class="btn btn-danger btn-xs"
                         title="Elimina slot"
                         onclick="return confirm('Eliminare questo slot?')">
                        <span class="glyphicon glyphicon-trash"></span>
                      </a>
                    </td>
                  </tr>
                {/foreach}
              </tbody>
            </table>
          </div>

        </form>{* /.atcagenda-bulk-form *}

        {if $TOT_SLOTS eq 500}
          <div style="padding:8px 15px; background:#fff3cd; font-size:12px; color:#856404;">
            <span class="glyphicon glyphicon-info-sign"></span>
            Visualizzati i primi 500 risultati — restringi i filtri per vedere tutti gli slot.
          </div>
        {/if}

      {else}
        <div style="padding:40px; text-align:center; color:#6c7a8d;">
          <span class="glyphicon glyphicon-th-list" style="font-size:36px; opacity:.3; display:block; margin-bottom:10px;"></span>
          Nessuno slot trovato per i criteri selezionati.
          &nbsp;<a href="index.php?module=ATCAgenda&view=List&new_slot=1" class="btn btn-success btn-sm">+ Nuovo Slot</a>
        </div>
      {/if}
    </div>

    {* ── TAB PRENOTAZIONI ──────────────────────────────────────────────────────── *}
    <div class="tab-pane {if $ACTIVE_TAB eq 'bookings'}active{/if}" id="tab-bookings">
      {if $BOOKINGS|count gt 0}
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
              {foreach from=$BOOKINGS item=book name=bookloop}
                <tr>
                  <td style="color:#aaa; font-size:11px;">{$smarty.foreach.bookloop.iteration}</td>
                  <td>{$book.tipo}</td>
                  <td><strong>{$book.risorsa}</strong></td>
                  <td>{$book.data}</td>
                  <td>{$book.ora_inizio} – {$book.ora_fine}</td>
                  <td>
                    {$book.entity_type}
                    {if $book.entity_id}
                      &nbsp;<a href="index.php?module={$book.entity_type}&view=Detail&record={$book.entity_id}" style="font-size:11px;">#{$book.entity_id}</a>
                    {/if}
                  </td>
                  <td>{$book.contact_id}</td>
                  <td class="text-center">
                    {if $book.status eq 'confirmed'}
                      <span class="label label-success">Confermata</span>
                    {elseif $book.status eq 'pending'}
                      <span class="label label-warning">In attesa</span>
                    {else}
                      <span class="label label-default">Annullata</span>
                    {/if}
                  </td>
                  <td style="font-size:11px; color:#6c7a8d;">{$book.creata_il}</td>
                  <td style="max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; font-size:11px;" title="{$book.notes|escape}">
                    {$book.notes|truncate:60:'…'}
                  </td>
                </tr>
              {/foreach}
            </tbody>
          </table>
        </div>
      {else}
        <div style="padding:40px; text-align:center; color:#6c7a8d;">
          <span class="glyphicon glyphicon-bookmark" style="font-size:36px; opacity:.3; display:block; margin-bottom:10px;"></span>
          Nessuna prenotazione trovata per i criteri selezionati.
        </div>
      {/if}
    </div>

  </div>{* /.tab-content *}

  {* Dati JS — PRIMA di {literal} *}
  <script>
  var atcAgendaAllResources = {$RESOURCES|@json_encode};
  </script>
  {literal}
  <script>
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
  </script>
  {/literal}

{/if}{* fine {if $SHOW_SLOT_FORM} ... {/if} *}

</div>{* /.container-fluid *}
