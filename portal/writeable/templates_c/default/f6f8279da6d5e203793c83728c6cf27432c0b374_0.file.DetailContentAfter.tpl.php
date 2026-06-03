<?php
/* Smarty version 3.1.39, created on 2026-05-27 12:34:28
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\HelpDesk\partials\DetailContentAfter.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a16c8b469f1a7_01964770',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f6f8279da6d5e203793c83728c6cf27432c0b374' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\HelpDesk\\partials\\DetailContentAfter.tpl',
      1 => 1779358387,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a16c8b469f1a7_01964770 (Smarty_Internal_Template $_smarty_tpl) {
?>

<?php echo '<script'; ?>
 type="text/ng-template" id="editRecordModalHelpDesk.template">
	<form class="form form-vertical" novalidate="novalidate" name="ticketForm">
		<div class="atc-modal-hdr">
			<button type="button" class="close atc-modal-close" ng-click="cancel()" aria-label="Chiudi">&times;</button>
			<h4 class="modal-title" ng-show="editRecord.id">{{'Edit Ticket'|translate}} &ndash; {{modalTitle}}</h4>
			<h4 class="modal-title" ng-show="!editRecord.id">{{'Add New Ticket'|translate}}</h4>
		</div>
		<div class="modal-body atc-modal-body" scroll-me="{'height':'520px'}">

			<!-- Titolo pratica -->
			<div class="atc-fgroup" ng-class="{'has-error':ticketForm.ticket_title.$error.required && submit}" ng-if="ticketTitleLabel">
				<label class="atc-fld-lbl">{{ticketTitleLabel}} <span class="text-danger">*</span></label>
				<input type="text" class="form-control" name="ticket_title"
				       ng-model="data['ticket_title']" ng-required="true"
				       ng-disabled="!!editRecord.id || disabledFields['ticket_title']">
			</div>

			<!-- Separatore Dettagli -->
			<div class="atc-section-sep">
				<span class="atc-section-label">Dettagli</span>
			</div>

			<!-- Campi generici a 2 colonne -->
			<div class="row atc-field-row" ng-repeat="editables in fields track by $index">
				<div class="col-sm-6 atc-fgroup" ng-repeat="editable in editables track by $index"
				     ng-hide="editable.name === 'ticketcategories'">
					<ng-form name="innerForm" ng-class="{'has-error':innerForm.name.$error.required && submit}">
						<label class="atc-fld-lbl">
							{{editable.label}}
							<span ng-show="{{editable.mandatory}}" class="text-danger">*</span>
						</label>
						<ng-switch on="editable.type.name">
							<div ng-switch-when="picklist">
								<select class="form-control" name="name"
								        ng-model="data[editable.name]"
								        ng-required="{{editable.mandatory}}"
								        ng-options="picklistValue.value as picklistValue.label for picklistValue in editable.type.picklistValues"
								        ng-disabled="!!editRecord.id || disabledFields[editable.name]">
								</select>
							</div>
							<div ng-switch-when="multipicklist">
								<ui-select multiple name="name"
								           ng-model="data[editable.name]"
								           ng-required="{{editable.mandatory}}"
								           ng-disabled="!!editRecord.id || disabledFields[editable.name]"
								           portal-select>
									<ui-select-match>{{$item.label}}</ui-select-match>
									<ui-select-choices repeat="picklistValue in editable.type.picklistValues|propsFilter:{label:$select.search,value:$select.search} track by picklistValue.label">
										{{picklistValue.label}}
									</ui-select-choices>
								</ui-select>
							</div>
							<div ng-switch-when="string">
								<input type="text" name="name" class="form-control"
								       ng-model="data[editable.name]"
								       ng-required="{{editable.mandatory}}"
								       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
							</div>
							<div ng-switch-when="integer">
								<input type="text" name="name" class="form-control"
								       ng-model-options="{updateOn:'blur'}" ng-pattern="/^[\-\+\ ]?\d+$/" ng-trim="false"
								       ng-model="data[editable.name]"
								       ng-required="{{editable.mandatory}}"
								       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
								<span ng-show="innerForm.name.$error.pattern" class="text-danger" style="font-size:11px;" translate="Please enter a integer value."></span>
							</div>
							<div ng-switch-when="double">
								<input type="text" name="name" ng-model-options="{updateOn:'blur'}" ng-pattern="/^-?\d*(\.\d*)?$/" class="form-control"
								       ng-model="data[editable.name]" ng-trim="false"
								       ng-required="{{editable.mandatory}}"
								       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
								<span ng-show="innerForm.name.$error.pattern" class="text-danger" style="font-size:11px;" translate="Please enter integer value."></span>
							</div>
							<div ng-switch-when="skype">
								<input type="text" name="name" class="form-control"
								       ng-model="data[editable.name]"
								       ng-required="{{editable.mandatory}}"
								       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
							</div>
							<div ng-switch-when="email">
								<input type="text" name="name" class="form-control"
								       ng-model-options="{updateOn:'blur'}"
								       ng-pattern='/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/'
								       ng-trim="false"
								       ng-model="data[editable.name]"
								       ng-required="{{editable.mandatory}}"
								       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
								<span ng-show="innerForm.name.$error.pattern" class="text-danger" style="font-size:11px;" translate="Please enter a valid E-mail address."></span>
							</div>
							<div ng-switch-when="phone">
								<input type="text" name="name" class="form-control"
								       ng-model="data[editable.name]"
								       ng-required="{{editable.mandatory}}"
								       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
							</div>
							<div ng-switch-when="time">
								<p class="input-group timepicker">
									<input type="text" class="form-control" name="name"
									       timepicker-popup minute-step="15" hour-step="1"
									       ng-model="data[editable.name]"
									       is-open="timemodel[editable.name]"
									       enable-date="false" show-meridian="true"
									       ng-required="{{editable.mandatory}}"
									       show-button-bar="false"
									       ng-disabled="!!editRecord.id || disabledFields[editable.name]"
									       portal-time>
									<span class="input-group-btn">
										<button type="button" class="btn btn-default" ng-click="openTimePicker($event,editable.name)"><i class="ti ti-clock"></i></button>
									</span>
								</p>
							</div>
							<div ng-switch-when="currency">
								<div class="input-group">
									<span class="input-group-addon">$</span>
									<input type="text" name="name" ng-model-options="{updateOn:'blur'}" ng-pattern="/^\d*\.?\d*$/" class="form-control"
									       ng-model="data[editable.name]" ng-trim="false"
									       ng-required="{{editable.mandatory}}"
									       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
								</div>
								<span ng-show="innerForm.name.$error.pattern" class="text-danger" style="font-size:11px;" translate="Please enter positive numbers."></span>
							</div>
							<div ng-switch-when="date">
								<p class="input-group datepicker">
									<input type="text" class="form-control" name="name"
									       datepicker-popup="yyyy-MM-dd" show-weeks="false"
									       ng-model="data[editable.name]"
									       is-open="datemodel[editable.name]"
									       min-date="minDate" close-text="Close"
									       ng-required="{{editable.mandatory}}"
									       show-button-bar="false" close-on-date-selection="true"
									       ng-disabled="!!editRecord.id || disabledFields[editable.name]"
									       portal-date>
									<span class="input-group-btn">
										<button type="button" class="btn btn-default" ng-click="openDatePicker($event,editable.name)"><i class="ti ti-calendar"></i></button>
									</span>
								</p>
							</div>
							<div ng-switch-when="url">
								<input type="url" name="name" class="form-control"
								       ng-model-options="{updateOn:'blur'}"
								       ng-model="data[editable.name]" ng-trim="false"
								       ng-required="{{editable.mandatory}}"
								       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
								<span ng-show="innerForm.name.$error.url" class="text-danger" style="font-size:11px;" translate="Please enter a valid Url."></span>
							</div>
							<div ng-switch-when="boolean">
								<div class="checkbox" style="margin-top:8px;">
									<label style="font-weight:normal;">
										<input type="checkbox" name="name" style="cursor:pointer;"
										       ng-model="data[editable.name]"
										       ng-required="{{editable.mandatory}}"
										       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
										{{editable.label}}
									</label>
								</div>
							</div>
							<div ng-switch-when="reference">
								<input type="text" ng-model="data[editable.name]"
								       typeahead="record as record.label for record in fetchReferenceRecords(editable.type.refersTo[0],$viewValue)"
								       typeahead-min-length="3" typeahead-wait-ms="300"
								       typeahead-editable="false" class="form-control"
								       placeholder="{{'Type 3 characters'|translate}}"
								       typeahead-loading="loadingRecords"
								       ng-required="{{editable.mandatory}}" name="name" ng-trim="false"
								       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
								<i ng-show="loadingRecords" class="ti ti-refresh"></i>
								<span ng-show="innerForm.name.$error.editable && submit" class="text-danger" style="font-size:11px;" translate="Record not found."></span>
							</div>
							<div ng-switch-default>
								<input type="text" name="name" class="form-control"
								       ng-model="data[editable.name]"
								       ng-required="{{editable.mandatory}}"
								       ng-disabled="!!editRecord.id || disabledFields[editable.name]">
							</div>
						</ng-switch>
					</ng-form>
				</div>
			</div>

			<!-- Campi testo (descrizione, ecc.) -->
			<div ng-if="textFieldsEnabled">
				<div class="atc-fgroup" ng-repeat="editable in editableText track by $index">
					<ng-form name="innerForm" ng-class="{'has-error':innerForm.name.$error.required && submit}">
						<label class="atc-fld-lbl">
							{{editable.label}}
							<span ng-show="{{editable.mandatory}}" class="text-danger">*</span>
						</label>
						<textarea msd-elastic class="form-control" name="name"
						          style="resize:none;height:100px;"
						          ng-model="data[editable.name]"
						          ng-required="{{editable.mandatory}}"
						          ng-disabled="!!editRecord.id || disabledFields[editable.name]"></textarea>
					</ng-form>
				</div>
			</div>

			<!-- Sezione commento (solo in edit) -->
			<div ng-show="editRecord.id">
				<div class="atc-section-sep">
					<span class="atc-section-label">Aggiungi Commento</span>
				</div>
				<div class="atc-fgroup">
					<ng-form name="commentForm">
						<textarea class="form-control" name="commentcontent"
						          style="resize:none;height:80px;"
						          ng-model="newcomment.commentcontent"
						          placeholder="Scrivi un commento..."></textarea>
						<div style="margin-top:8px;">
							<button type="button" class="btn btn-primary btn-sm"
							        ng-click="addComment(!!newcomment.commentcontent)"
							        ng-disabled="savingComment">
								<i class="ti ti-send atc-icon-mr5"></i>Aggiungi Commento
							</button>
							<span ng-show="commentAdded" class="atc-upload-name">
								<i class="ti ti-circle-check atc-icon-mr4"></i>Commento aggiunto con successo
							</span>
						</div>
					</ng-form>
				</div>

				<!-- Sezione allegato -->
				<div class="atc-section-sep">
					<span class="atc-section-label">Allega Documento</span>
				</div>
				<div class="atc-fgroup">
					<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
						<label class="btn btn-default btn-sm atc-upload-btn" style="cursor:pointer;margin-bottom:0;">
							<i class="ti ti-folder-open"></i> Scegli file
							<input type="file" file-input="editRecord.attachedFile" style="display:none;">
						</label>
						<span ng-if="editRecord.attachedFile" class="atc-upload-name">
							<i class="ti ti-circle-check"></i> {{editRecord.attachedFile[0].name}}
						</span>
						<span ng-show="message" class="atc-upload-err">File troppo grande (max 25MB)</span>
					</div>
					<div style="margin-top:8px;">
						<button type="button" class="btn btn-primary btn-sm"
						        ng-click="saveAttachment()"
						        ng-disabled="!editRecord.attachedFile || documentAttached">
							<i class="ti ti-upload atc-icon-mr5"></i>Allega Documento
						</button>
						<span ng-show="documentAttached" class="atc-upload-name">
							<i class="ti ti-circle-check atc-icon-mr4"></i>Documento allegato con successo
						</span>
					</div>
				</div>
			</div>

		</div>
		<div class="atc-modal-ftr">
			<span class="atc-modal-ftr-note" ng-show="!editRecord.id">I campi con <span class="text-danger">*</span> sono obbligatori.</span>
			<button type="button" class="btn btn-default" ng-show="editRecord.id" ng-click="cancel()">Chiudi</button>
			<button type="button" class="btn btn-default" ng-show="!editRecord.id" ng-click="cancel()" translate="Cancel">Annulla</button>
			<button type="submit" class="btn btn-primary" ng-show="!editRecord.id" ng-click="save(ticketForm.$valid)" translate="Save">Salva</button>
		</div>
	</form>
<?php echo '</script'; ?>
>



<?php echo '<script'; ?>
 type="text/ng-template" id="aptmModalHelpDesk.template">
	<div class="modal-header">
		<button type="button" class="btn-close" ng-click="cancel()" aria-label="Chiudi"></button>
		<h4 class="modal-title">
			<i class="ti ti-calendar" style="margin-right:8px;"></i>Gestisci Appuntamento
		</h4>
	</div>
	<div class="modal-body" style="min-height:180px;">

		<!-- Caricamento -->
		<div ng-if="mode === 'loading'" class="text-center" style="padding:40px 0; color:#6c7a8d;">
			<i class="ti ti-refresh" style="font-size:24px;"></i>
			<p style="margin-top:10px;">Caricamento prenotazione...</p>
		</div>

		<!-- Errore -->
		<div ng-if="mode === 'error'" class="alert alert-danger" style="margin:10px 0;">
			<i class="ti ti-alert-circle atc-icon-mr6"></i>{{error}}
		</div>

		<!-- Riepilogo prenotazione corrente -->
		<div ng-if="mode === 'view' || mode === 'confirm_cancel'">
			<div style="background:#f8f9fa; border:1px solid #dee2e6; border-radius:4px; padding:16px; margin-bottom:16px;">
				<div class="row" style="margin-bottom:8px;">
					<div class="col-sm-4" style="font-weight:600; color:#495057;">Servizio</div>
					<div class="col-sm-8">{{booking.resource_name}}</div>
				</div>
				<div class="row" style="margin-bottom:8px;">
					<div class="col-sm-4" style="font-weight:600; color:#495057;">Data</div>
					<div class="col-sm-8" style="text-transform:capitalize;">{{booking.date_label}}</div>
				</div>
				<div class="row">
					<div class="col-sm-4" style="font-weight:600; color:#495057;">Orario</div>
					<div class="col-sm-8">{{booking.time_from}} – {{booking.time_to}}</div>
				</div>
			</div>
			<div ng-if="mode === 'confirm_cancel'" class="alert alert-warning" style="font-size:13px;">
				<strong>Attenzione:</strong> stai per annullare definitivamente questo appuntamento. L'operazione non è reversibile.
			</div>
		</div>

		<!-- Selezione nuovo slot (modifica) -->
		<div ng-if="mode === 'reschedule'">
			<div class="mb-3">
				<label style="font-weight:600;">Servizio <span class="text-danger">*</span></label>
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
				     class="alert alert-warning" style="padding:8px 12px; font-size:13px;">
					Nessuna disponibilità nei prossimi 30 giorni.
				</div>
				<div ng-if="!atc.loadingSlots && atc.days.length > 0">
					<div class="mb-3">
						<label style="font-weight:600; display:block; margin-bottom:8px;">Data <span class="text-danger">*</span></label>
						<div style="display:flex; flex-wrap:wrap; gap:5px; margin-bottom:12px;">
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
					<div class="mb-3" ng-if="atc.selectedDay">
						<label style="font-weight:600; display:block; margin-bottom:8px;">Orario <span class="text-danger">*</span></label>
						<div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:10px;">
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
				</div>
			</div>
		</div>

		<!-- Salvataggio in corso -->
		<div ng-if="mode === 'saving'" class="text-center" style="padding:40px 0; color:#6c7a8d;">
			<i class="ti ti-refresh" style="font-size:24px;"></i>
			<p style="margin-top:10px;">Salvataggio in corso...</p>
		</div>

	</div>
	<div class="modal-footer">
		<!-- Vista riepilogo -->
		<button ng-if="mode === 'view'" type="button" class="btn btn-warning"
		        ng-click="startReschedule()">
			<i class="ti ti-calendar atc-icon-mr5"></i>Modifica
		</button>
		<button ng-if="mode === 'view'" type="button" class="btn btn-danger"
		        ng-click="startCancel()">
			<i class="ti ti-ban atc-icon-mr5"></i>Annulla Appuntamento
		</button>
		<button ng-if="mode === 'view'" type="button" class="btn btn-default" ng-click="cancel()">Chiudi</button>

		<!-- Modifica slot -->
		<button ng-if="mode === 'reschedule'" type="button" class="btn btn-default"
		        ng-click="mode = 'view'">
			<i class="ti ti-chevron-left atc-icon-mr4"></i>Indietro
		</button>
		<button ng-if="mode === 'reschedule'" type="button" class="btn btn-success"
		        ng-click="saveMove()" ng-disabled="!atc.selectedSlotId">
			<i class="ti ti-check atc-icon-mr5"></i>Salva modifica
		</button>

		<!-- Conferma annullamento -->
		<button ng-if="mode === 'confirm_cancel'" type="button" class="btn btn-default"
		        ng-click="mode = 'view'">
			<i class="ti ti-chevron-left atc-icon-mr4"></i>Indietro
		</button>
		<button ng-if="mode === 'confirm_cancel'" type="button" class="btn btn-danger"
		        ng-click="confirmCancel()">
			<i class="ti ti-x atc-icon-mr5"></i>Conferma Annullamento
		</button>

		<!-- Errore -->
		<button ng-if="mode === 'error'" type="button" class="btn btn-default" ng-click="cancel()">Chiudi</button>
	</div>
<?php echo '</script'; ?>
>

<div ng-if="record['Categoria'] === 'Appuntamento' && record['Stato'] !== 'Chiuso' && record['Stato'] !== 'Annullato'"
     style="padding:10px 15px; border-top:1px solid #e5e5e5; margin-top:2px;">
	<button type="button" class="btn btn-info btn-sm" ng-click="aptmOpen()">
		<i class="ti ti-calendar atc-icon-mr6"></i>Gestisci Appuntamento
	</button>
</div>

<!-- Sezione Comunicazioni -->
<div ng-if="record['Categoria'] === 'Appuntamento'"
     style="border-top:1px solid #e5e5e5; margin-top:4px; padding:12px 15px;">
	<h5 style="font-weight:600; color:#333; margin:0 0 10px;">
		<i class="ti ti-mail atc-icon-mr6"></i>Comunicazioni
	</h5>

	<div ng-if="comms.loading" class="text-center" style="padding:12px 0; color:#6c7a8d; font-size:13px;">
		<i class="ti ti-refresh" style="font-size:18px;"></i>
		<p style="margin-top:6px;">Caricamento comunicazioni...</p>
	</div>

	<div ng-if="!comms.loading && comms.error" class="alert alert-danger" style="padding:8px 12px; font-size:13px;">
		<i class="ti ti-alert-circle atc-icon-mr6"></i>{{comms.error}}
	</div>

	<div ng-if="!comms.loading && !comms.error && comms.list.length === 0"
	     class="text-muted" style="font-size:13px; padding:4px 0;">
		Nessuna comunicazione disponibile.
	</div>

	<div ng-repeat="c in comms.list track by $index" class="atcComm-portal-item">
		<!-- Appuntamento confermato / slot accettato -->
		<div ng-if="c.type === 'appointment_confirmed' || c.type === 'slot_accepted'"
		     class="atcComm-portal-bubble atcComm-green">
			<strong>{{c.type === 'slot_accepted' ? 'Slot accettato' : 'Appuntamento confermato'}}</strong><br>
			{{c.payload.resource_name}} — {{c.payload.date_label}} {{c.payload.time_from}}–{{c.payload.time_to}}
			<div class="atcComm-portal-meta">{{c.created_at | date:'dd/MM/yyyy HH:mm'}} &bull; {{c.created_by === 'cliente' ? 'Tu' : 'Operatore'}}</div>
		</div>

		<!-- Appuntamento modificato -->
		<div ng-if="c.type === 'appointment_modified'"
		     class="atcComm-portal-bubble atcComm-orange">
			<strong>Appuntamento modificato</strong><br>
			{{c.payload.resource_name}}<br>
			<span style="text-decoration:line-through;opacity:.7;">{{c.payload.old_date_label}} {{c.payload.old_time_from}}</span>
			&rarr; {{c.payload.new_date_label}} {{c.payload.new_time_from}}
			<div class="atcComm-portal-meta">{{c.created_at | date:'dd/MM/yyyy HH:mm'}} &bull; {{c.created_by === 'cliente' ? 'Tu' : 'Operatore'}}</div>
		</div>

		<!-- Appuntamento annullato -->
		<div ng-if="c.type === 'appointment_cancelled'"
		     class="atcComm-portal-bubble atcComm-red">
			<strong>Appuntamento annullato</strong>
			<div class="atcComm-portal-meta">{{c.created_at | date:'dd/MM/yyyy HH:mm'}} &bull; {{c.created_by === 'cliente' ? 'Tu' : 'Operatore'}}</div>
		</div>

		<!-- Proposta slot (con pulsanti se ancora in attesa) -->
		<div ng-if="c.type === 'slot_proposal'"
		     class="atcComm-portal-bubble atcComm-blue">
			<strong>Nuovi slot proposti</strong>
			<p ng-if="c.payload.message" style="font-size:12px; margin:4px 0 6px; opacity:.85;">
				{{c.payload.message}}
			</p>
			<ul style="margin:6px 0 4px; padding-left:16px;">
				<li ng-repeat="s in c.payload.slots track by $index" style="margin-bottom:5px;">
					{{s.resource_name}} — {{s.date_label}} {{s.time_from}}–{{s.time_to}}
					<!-- Pulsante Accetta: visibile solo se la proposta è ancora in attesa -->
					<span ng-if="!c.action_taken_at" style="margin-left:6px;">
						<!-- Slot appena accettato (feedback ottimistico) -->
						<button ng-if="c._pendingSlotId == s.slot_id"
						        type="button" class="btn btn-xs btn-default" disabled>
							&#10003; Accettato
						</button>
						<!-- Altri slot: disabilitati mentre si elabora -->
						<button ng-if="c._pendingSlotId != s.slot_id"
						        type="button" class="btn btn-xs btn-success"
						        ng-click="commsAccept(c.id, s.slot_id)"
						        ng-disabled="comms.acting">
							<i class="ti ti-check"></i> Accetta
						</button>
					</span>
				</li>
			</ul>
			<!-- Pulsante Rifiuta: nascosto se c'è già un _pendingSlotId o action_taken_at -->
			<div ng-if="!c.action_taken_at && !c._pendingSlotId" style="margin-top:6px;">
				<button type="button" class="btn btn-xs btn-danger"
				        ng-click="commsReject(c.id)"
				        ng-disabled="comms.acting">
					<i class="ti ti-x"></i> Rifiuta tutti gli slot
				</button>
			</div>
			<!-- Stato finale dopo action_taken_at (aggiornato da loadCommunications) -->
			<div ng-if="c.action_taken_at"
			     style="font-size:11px; color:#155724; margin-top:5px; font-weight:600;">
				&#10003; Accettato il {{c.action_taken_at | date:'dd/MM/yyyy HH:mm'}}
			</div>
			<div class="atcComm-portal-meta">{{c.created_at | date:'dd/MM/yyyy HH:mm'}} &bull; Operatore</div>
		</div>

		<!-- Slot rifiutato -->
		<div ng-if="c.type === 'slot_rejected'"
		     class="atcComm-portal-bubble atcComm-grey">
			<strong>Slot rifiutato</strong>
			<div class="atcComm-portal-meta">{{c.created_at | date:'dd/MM/yyyy HH:mm'}} &bull; Tu</div>
		</div>
	</div>

	<div ng-if="comms.actionError" class="alert alert-danger" style="margin-top:8px; padding:7px 12px; font-size:13px;">
		{{comms.actionError}}
	</div>
</div>


<?php }
}
