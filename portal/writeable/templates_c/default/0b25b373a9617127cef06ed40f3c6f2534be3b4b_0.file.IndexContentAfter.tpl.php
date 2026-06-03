<?php
/* Smarty version 3.1.39, created on 2026-05-21 12:12:21
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\HelpDesk\partials\IndexContentAfter.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a0eda8596a538_83657160',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0b25b373a9617127cef06ed40f3c6f2534be3b4b' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\HelpDesk\\partials\\IndexContentAfter.tpl',
      1 => 1779358318,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a0eda8596a538_83657160 (Smarty_Internal_Template $_smarty_tpl) {
?>

<?php echo '<script'; ?>
 type="text/ng-template" id="editRecordModalHelpDesk-index.template">
<form class="form form-vertical" novalidate="novalidate" name="ticketForm">

  <!-- ── Header ── -->
  <div class="modal-header atc-modal-hdr">
    <button type="button" class="btn-close atc-modal-close" ng-click="cancel()" aria-label="Chiudi"></button>
    <h4 class="modal-title">
      <i class="ti ti-ticket atc-icon-mr6"></i>
      <span ng-show="editRecord.id">{{editRecord.ticket_title}}</span>
      <span ng-show="!editRecord.id">{{'Apri Nuova Pratica'|translate}}</span>
    </h4>
  </div>

  <!-- ── Body ── -->
  <div class="modal-body atc-modal-body" scroll-me="{'height':'520px'}">

    <!-- Titolo (full-width, obbligatorio) -->
    <div class="form-group atc-fgroup" ng-class="{'has-error': ticketForm.ticket_title.$error.required && submit}" ng-if="!disabledFields['ticket_title']">
      <label class="atc-fld-lbl">{{ticketTitleLabel}} <span class="text-danger">*</span></label>
      <input type="text" class="form-control" name="ticket_title"
             ng-model="data['ticket_title']" required ng-disabled="!!editRecord.id">
      <span class="help-block" ng-show="ticketForm.ticket_title.$error.required && submit">
        {{'Campo obbligatorio.'|translate}}
      </span>
    </div>

    <!-- Separatore sezione classificazione -->
    <div class="atc-section-sep">
      <span class="atc-section-label"><i class="ti ti-tags atc-icon-mr5"></i>{{'Classificazione'|translate}}</span>
    </div>

    <!-- Servizio (full-width, obbligatorio) -->
    <div class="form-group atc-fgroup">
      <label class="atc-fld-lbl">{{'Servizio'|translate}} <span class="text-danger">*</span></label>
      <select class="form-control" ng-model="data.czrm_servizio"
              ng-options="o.value as o.label for o in czrmServizioOptions"
              ng-disabled="!!editRecord.id">
        <option value="">{{'-- Seleziona Servizio --'|translate}}</option>
      </select>
    </div>

    <!-- Categoria + Sottocategoria (half-width ciascuna) -->
    <div class="row atc-cascade-row">
      <div class="col-sm-6">
        <div class="form-group atc-fgroup">
          <label class="atc-fld-lbl">{{'Categoria'|translate}}</label>
          <select class="form-control" ng-model="data.czrm_categoria"
                  ng-options="o.value as o.label for o in czrmCategoriaOptions"
                  ng-disabled="!!editRecord.id || !data.czrm_servizio">
            <option value="">{{'-- Seleziona Categoria --'|translate}}</option>
          </select>
        </div>
      </div>
      <div class="col-sm-6">
        <div class="form-group atc-fgroup">
          <label class="atc-fld-lbl">{{'Sottocategoria'|translate}}</label>
          <select class="form-control" ng-model="data.czrm_sottocategoria1"
                  ng-options="o.value as o.label for o in czrmS1Options"
                  ng-disabled="!!editRecord.id || !data.czrm_categoria">
            <option value="">{{'-- Seleziona Sottocategoria --'|translate}}</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Separatore campi generici -->
    <div class="atc-section-sep">
      <span class="atc-section-label"><i class="ti ti-adjustments atc-icon-mr5"></i>{{'Dettagli'|translate}}</span>
    </div>

    <!-- Campi generici in griglia 2 colonne (czrm_ esclusi: hanno la propria sezione sopra) -->
    <div class="row atc-field-row" ng-repeat="editables in fields track by $index">
      <div class="col-sm-6 atc-fgroup"
           ng-repeat="editable in editables track by $index"
           ng-hide="(!editRecord.id && (editable.name === 'ticket_no' || editable.name === 'ticketstatus')) || editable.name === 'czrm_servizio' || editable.name === 'czrm_categoria' || editable.name === 'czrm_sottocategoria1' || editable.name === 'ticketcategories'">
        <ng-switch on="editable.type.name">

          <div ng-switch-when="picklist">
            <ng-form name="innerForm" ng-class="{'has-error': innerForm.name.$error.required && submit}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger mandatory-label">*</span>
              <select class="form-control" name="name" ng-model="data[$parent.editable.name]"
                      ng-required="{{editable.mandatory}}"
                      ng-options="picklistValue.value as picklistValue.label for picklistValue in (editable.name === 'czrm_categoria' ? czrmCategoriaOptions : (editable.name === 'czrm_sottocategoria1' ? czrmS1Options : editable.type.picklistValues))"
                      ng-disabled="!!editRecord.id || (editable.name === 'czrm_categoria' && !data.czrm_servizio) || (editable.name === 'czrm_sottocategoria1' && !data.czrm_categoria)">
              </select>
            </ng-form>
          </div>

          <div ng-switch-when="multipicklist">
            <ng-form name="innerForm" ng-class="{'has-error': innerForm.name.$error.required && submit}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger mandatory-label">*</span>
              <ui-select multiple name="name" ng-model="data[$parent.editable.name]" ng-required="{{editable.mandatory}}" ng-disabled="!!editRecord.id" portal-select>
                <ui-select-match>{{$item.label}}</ui-select-match>
                <ui-select-choices repeat="picklistValue in editable.type.picklistValues|propsFilter: {label: $select.search,value: $select.search} track by picklistValue.label">
                  {{picklistValue.label}}
                </ui-select-choices>
              </ui-select>
            </ng-form>
          </div>

          <div ng-switch-when="string">
            <ng-form name="innerForm" ng-class="{'has-error': innerForm.name.$error.required && submit}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <input type="text" name="name" class="form-control" ng-model="data[$parent.editable.name]" ng-required="{{editable.mandatory}}" ng-disabled="!!editRecord.id">
            </ng-form>
          </div>

          <div ng-switch-when="integer">
            <ng-form name="innerForm" ng-class="{'has-error': (innerForm.name.$error.required && submit) || innerForm.name.$error.pattern}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <input type="double" name="name" class="form-control" ng-model-options="{updateOn:'blur'}" ng-pattern="/^[\-\+\ ]?\d+$/" ng-trim="false" ng-model="data[$parent.editable.name]" ng-required="{{editable.mandatory}}" ng-disabled="!!editRecord.id">
            </ng-form>
            <span ng-show="innerForm.name.$error.pattern" class="text-danger pull-right" translate="Please enter a integer value."></span>
          </div>

          <div ng-switch-when="skype">
            <ng-form name="innerForm" ng-class="{'has-error': innerForm.name.$error.required && submit}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <input type="text" name="name" class="form-control" ng-model="data[$parent.editable.name]" ng-required="{{editable.mandatory}}" ng-disabled="!!editRecord.id">
            </ng-form>
          </div>

          <div ng-switch-when="email">
            <ng-form name="innerForm" ng-class="{'has-error': (innerForm.name.$error.required && submit) || innerForm.name.$error.pattern}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <input type="text" name="name" ng-model-options="{updateOn:'blur'}" ng-pattern='/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/' class="form-control" ng-trim="false" ng-model="data[$parent.editable.name]" ng-required="{{editable.mandatory}}" ng-disabled="!!editRecord.id">
            </ng-form>
            <span ng-show="innerForm.name.$error.pattern" class="text-danger pull-right" translate="Please enter a valid E-mail address."></span>
          </div>

          <div ng-switch-when="double">
            <ng-form name="innerForm" ng-class="{'has-error': (innerForm.name.$error.required && submit) || innerForm.name.$error.pattern}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <input type="double" name="name" ng-model-options="{updateOn:'blur'}" ng-pattern="/^-?\d*(\.\d*)?$/" class="form-control" ng-model="data[$parent.editable.name]" ng-trim="false" ng-required="{{editable.mandatory}}" ng-disabled="!!editRecord.id">
            </ng-form>
            <span ng-show="innerForm.name.$error.pattern" class="text-danger pull-right" translate="Please enter integer value."></span>
          </div>

          <div ng-switch-when="phone">
            <ng-form name="innerForm" ng-class="{'has-error': innerForm.name.$error.required && submit}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <input type="text" name="name" class="form-control" ng-model="data[$parent.editable.name]" ng-required="{{editable.mandatory}}" ng-disabled="!!editRecord.id">
            </ng-form>
          </div>

          <div ng-switch-when="time">
            <ng-form name="innerForm" ng-class="{'has-error': innerForm.name.$error.required && submit}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <p class="input-group timepicker">
                <input type="text" class="form-control" name="name" timepicker-popup minute-step="15" hour-step="1" ng-model="data[$parent.editable.name]" is-open="timemodel[$parent.editable.name]" enable-date="false" show-meridian="true" ng-required="{{editable.mandatory}}" show-button-bar="false" ng-disabled="!!editRecord.id" portal-time>
                <span class="input-group-btn">
                  <button type="button" class="btn btn-default" ng-click="openTimePicker($event,$parent.editable.name)"><i class="ti ti-clock"></i></button>
                </span>
              </p>
            </ng-form>
          </div>

          <div ng-switch-when="currency">
            <ng-form name="innerForm" ng-class="{'has-error': (innerForm.name.$error.required && submit) || innerForm.name.$error.pattern}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <div class="input-group">
                <span class="input-group-addon">$</span>
                <input type="text" name="name" ng-model-options="{updateOn:'blur'}" ng-pattern="/^\d*\.?\d*$/" class="form-control" ng-model="data[$parent.editable.name]" ng-trim="false" ng-required="{{editable.mandatory}}" ng-disabled="!!editRecord.id">
              </div>
              <span ng-show="innerForm.name.$error.pattern" class="text-danger pull-right field-error" translate="Please enter positive numbers."></span>
            </ng-form>
          </div>

          <div ng-switch-when="date">
            <ng-form name="innerForm" ng-class="{'has-error': innerForm.name.$error.required && submit}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <p class="input-group datepicker">
                <input type="text" class="form-control" name="name" datepicker-popup="yyyy-MM-dd" show-weeks="false" ng-model="data[$parent.editable.name]" is-open="datemodel[$parent.editable.name]" min-date="minDates[data.$parent.editable.name]" close-text="Close" ng-required="{{editable.mandatory}}" show-button-bar="false" close-on-date-selection="true" ng-disabled="!!editRecord.id" portal-date>
                <span class="input-group-btn">
                  <button type="button" class="btn btn-default" ng-click="openDatePicker($event,$parent.editable.name)"><i class="ti ti-calendar"></i></button>
                </span>
              </p>
            </ng-form>
          </div>

          <div ng-switch-when="url">
            <ng-form name="innerForm" ng-class="{'has-error': (innerForm.name.$error.required && submit) || innerForm.name.$error.url}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <input type="url" name="name" class="form-control" ng-model-options="{updateOn:'blur'}" ng-model="data[$parent.editable.name]" ng-trim="false" ng-required="{{editable.mandatory}}" ng-disabled="!!editRecord.id">
            </ng-form>
            <span ng-show="innerForm.name.$error.url" class="text-danger pull-right field-error" translate="Please enter a valid Url."></span>
          </div>

          <div ng-switch-when="boolean">
            <ng-form name="innerForm" ng-class="{'has-error': innerForm.name.$error.required && submit}">
              <div class="checkbox" style="margin-top:24px;">
                <label style="font-weight:normal;">
                  <input type="checkbox" name="name" ng-model="data[$parent.editable.name]" ng-required="{{editable.mandatory}}" ng-disabled="!!editRecord.id">
                  {{editable.label}}<span ng-show="{{editable.mandatory}}" class="text-danger mandatory-label">*</span>
                </label>
              </div>
            </ng-form>
          </div>

          <div ng-switch-when="reference">
            <ng-form name="innerForm" ng-class="{'has-error': (innerForm.name.$error.required || innerForm.name.$error.editable) && submit}">
              <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger field-error mandatory-label">*</span>
              <input type="text" name="name" ng-model="data[$parent.editable.name]"
                     typeahead="record as record.label for record in fetchReferenceRecords(editable.type.refersTo[0],$viewValue)"
                     typeahead-min-length="3" typeahead-wait-ms="300" typeahead-editable="false"
                     class="form-control" placeholder="{{'Type 3 characters'|translate}}"
                     typeahead-loading="loadingRecords" ng-required="{{editable.mandatory}}"
                     ng-trim="false" ng-disabled="!!editRecord.id">
              <i ng-show="loadingRecords" class="ti ti-refresh"></i>
            </ng-form>
            <span ng-show="innerForm.name.$error.editable && submit" class="text-danger pull-right field-error" translate="Record not found."></span>
          </div>

        </ng-switch>
      </div>
    </div>

    <!-- Separatore descrizione -->
    <div class="atc-section-sep">
      <span class="atc-section-label"><i class="ti ti-align-left atc-icon-mr5"></i>{{'Descrizione'|translate}}</span>
    </div>

    <!-- Descrizione textarea (full-width) -->
    <div ng-if="textFieldsEnabled">
      <div class="form-group atc-fgroup" ng-repeat="editable in editableText track by $index">
        <ng-form name="innerForm" ng-class="{'has-error': innerForm.name.$error.required && submit}">
          <label class="atc-fld-lbl">{{editable.label}}</label><span ng-show="{{editable.mandatory}}" class="text-danger mandatory-label">*</span>
          <textarea msd-elastic class="form-control" name="name"
                    style="resize:vertical; min-height:90px;"
                    ng-model="data[editable.name]"
                    ng-required="{{editable.mandatory}}"
                    ng-disabled="!!editRecord.id"></textarea>
        </ng-form>
      </div>
    </div>

    <!-- Sezione Appuntamento (solo se categoria = Appuntamento) -->
    <div ng-if="data['ticketcategories'] === 'Appuntamento' && !editRecord.id" style="margin-top:8px;">
      <div class="atc-section-sep">
        <span class="atc-section-label"><i class="ti ti-calendar-event atc-icon-mr5"></i>{{'Prenotazione appuntamento'|translate}}</span>
      </div>
      <div class="form-group atc-fgroup">
        <label class="atc-fld-lbl">Servizio <span class="text-danger">*</span></label>
        <select class="form-control"
                ng-model="atc.selectedResourceId"
                ng-change="atcOnServiceChange(atc.selectedResourceId)"
                ng-disabled="atc.loadingResources"
                ng-options="r.id as r.name for r in atc.resources">
          <option value="">{{atc.loadingResources ? 'Caricamento servizi...' : '— Seleziona un servizio —'}}</option>
        </select>
      </div>
      <div ng-if="atc.selectedResourceId">
        <p ng-if="atc.loadingSlots" style="font-size:13px; color:#6c7a8d; margin-bottom:10px;">
          <i class="ti ti-refresh"></i> Caricamento disponibilità...
        </p>
        <div ng-if="!atc.loadingSlots && atc.slotsLoaded && atc.days.length === 0"
             class="alert alert-warning" style="padding:8px 12px; font-size:13px; margin-bottom:10px;">
          Nessuna disponibilità nei prossimi 30 giorni.
        </div>
        <div ng-if="!atc.loadingSlots && atc.days.length > 0">
          <div class="form-group atc-fgroup">
            <label class="atc-fld-lbl">Data <span class="text-danger">*</span></label>
            <div style="display:flex; flex-wrap:wrap; gap:5px; margin-bottom:4px;">
              <button type="button"
                      ng-repeat="day in atc.days track by day.date"
                      class="btn btn-sm atc-day-btn"
                      ng-class="{'btn-primary': day.date === atc.selectedDay, 'btn-default': day.date !== atc.selectedDay}"
                      ng-click="atcSelectDay(day)">
                <div class="atc-day-wd">{{day.weekday}}</div>
                <div class="atc-day-num">{{day.dayNum}}</div>
                <div class="atc-day-mo">{{day.month}}</div>
              </button>
            </div>
          </div>
          <div class="form-group atc-fgroup" ng-if="atc.selectedDay">
            <label class="atc-fld-lbl">Orario <span class="text-danger">*</span></label>
            <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:4px;">
              <button type="button"
                      ng-repeat="slot in atc.selectedDaySlots track by slot.id"
                      class="btn btn-sm"
                      ng-class="{'btn-primary': slot.id === atc.selectedSlotId, 'btn-default': slot.id !== atc.selectedSlotId}"
                      ng-click="atcSelectSlot(slot)"
                      style="min-width:80px; padding:5px 10px;">
                <div style="font-size:13px; font-weight:600;">{{slot.timeFrom}}–{{slot.timeTo}}</div>
                <div ng-if="+slot.available_seats > 1" style="font-size:10px; opacity:.75;">{{slot.available_seats}} posti</div>
              </button>
            </div>
          </div>
        </div>
        <div ng-if="atc.selectedSlotId"
             style="padding:8px 14px; background:#e8f5e9; border:1px solid #a5d6a7; border-radius:4px; font-size:13px; margin-bottom:8px;">
          <i class="ti ti-circle-check" style="color:#2e7d32; margin-right:6px;"></i>
          <strong>{{atc.selectedServiceName}}</strong> — {{atc.selectedDateLabel}} alle <strong>{{atc.selectedTimeFrom}}</strong>
          <button type="button" class="btn btn-link btn-xs" ng-click="atcClearSlot()"
                  style="color:#c62828; margin-left:8px; padding:0; vertical-align:baseline;">
            <i class="ti ti-x"></i> Cambia
          </button>
        </div>
      </div>
      <div ng-if="atcSlotRequired" class="alert alert-danger" style="font-size:12px; padding:7px 12px; margin-top:2px;">
        Seleziona un servizio, una data e un orario per l'appuntamento.
      </div>
    </div>

    <!-- Allegato (full-width) -->
    <div class="atc-section-sep">
      <span class="atc-section-label"><i class="ti ti-paperclip atc-icon-mr5"></i>{{'Allegato'|translate}}</span>
    </div>
    <div class="form-group atc-fgroup">
      <label class="atc-fld-lbl"
             style="font-weight:normal; color:#6C7A8D;">
        {{'Allega documento'|translate}}
        <small>{{'(opzionale)'|translate}}</small>
      </label>
      <div>
        <label class="btn btn-default atc-upload-btn" style="cursor:pointer; margin-bottom:0;">
          <i class="ti ti-upload"></i> {{'Scegli file'|translate}}
          <input type="file" file-input="editRecord.attachedFile" style="display:none;">
        </label>
        <span ng-if="editRecord.attachedFile" class="atc-upload-name">
          <i class="ti ti-circle-check atc-icon-success"></i> {{editRecord.attachedFile[0].name}}
        </span>
        <span ng-show="message" class="atc-upload-err">
          {{'File troppo grande (max 25MB)'|translate}}
        </span>
      </div>
    </div>

  </div><!-- /modal-body -->

  <!-- ── Footer ── -->
  <div class="modal-footer atc-modal-ftr">
    <span ng-show="editRecord.id" class="atc-modal-ftr-note">
      <i class="ti ti-info-circle atc-icon-mr5"></i>{{'Per modificare la pratica aggiungi un commento'|translate}}
    </span>
    <button type="button" class="btn btn-default" ng-click="cancel()" translate="Close" ng-show="editRecord.id"></button>
    <button type="button" class="btn btn-default" ng-click="cancel()" translate="Annulla" ng-hide="editRecord.id"></button>
    <button type="submit" class="btn btn-primary" ng-click="save(ticketForm.$valid)" ng-hide="editRecord.id">
      <i class="ti ti-device-floppy atc-icon-mr5"></i>{{'Salva'|translate}}
    </button>
  </div>

</form>
<?php echo '</script'; ?>
>

<?php }
}
