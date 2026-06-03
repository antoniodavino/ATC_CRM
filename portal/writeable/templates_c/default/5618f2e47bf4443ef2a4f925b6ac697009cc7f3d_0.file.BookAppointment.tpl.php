<?php
/* Smarty version 3.1.39, created on 2026-05-18 19:29:53
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\HelpDesk\BookAppointment.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a0b4c913d6ca0_03270798',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5618f2e47bf4443ef2a4f925b6ac697009cc7f3d' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\HelpDesk\\BookAppointment.tpl',
      1 => 1778840345,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a0b4c913d6ca0_03270798 (Smarty_Internal_Template $_smarty_tpl) {
?>


<div ng-controller="HelpDesk_BookAppointment_Component" class="pa-home-wrapper" ng-cloak>

    <!-- Hero -->
    <div class="pa-hero">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12">
                    <h1 class="visually-hidden">{{portalConfig['ente']}}</h1>
                    <h2>
                        <i class="ti ti-calendar atc-icon-hero-glyph"></i>
                        Prenota Appuntamento
                    </h2>
                    <p class="pa-hero-sub">Seleziona ufficio, data e orario per il tuo appuntamento</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid" style="padding:0 30px 40px;">

        <!-- Progress steps -->
        <div class="ba-steps" ng-hide="submitted">
            <div class="ba-step" ng-class="{'ba-step-done': currentStep > 1, 'ba-step-active': currentStep === 1}">
                <div class="ba-step-circle">
                    <span ng-if="currentStep <= 1">1</span>
                    <span ng-if="currentStep > 1" class="ti ti-check" style="font-size:12px;"></span>
                </div>
                <div class="ba-step-label">Dati</div>
            </div>
            <div class="ba-step-line" ng-class="{'ba-step-line-done': currentStep > 1}"></div>
            <div class="ba-step" ng-class="{'ba-step-done': currentStep > 2, 'ba-step-active': currentStep === 2}">
                <div class="ba-step-circle">
                    <span ng-if="currentStep <= 2">2</span>
                    <span ng-if="currentStep > 2" class="ti ti-check" style="font-size:12px;"></span>
                </div>
                <div class="ba-step-label">Data e Ora</div>
            </div>
            <div class="ba-step-line" ng-class="{'ba-step-line-done': currentStep > 2}"></div>
            <div class="ba-step" ng-class="{'ba-step-active': currentStep === 3}">
                <div class="ba-step-circle">3</div>
                <div class="ba-step-label">Conferma</div>
            </div>
        </div>

        <!-- ── STEP 1: Dati appuntamento ── -->
        <div ng-show="currentStep === 1">
            <div class="ba-card">
                <div class="ba-card-header">
                    <i class="ti ti-info-circle atc-icon-mr6"></i>
                    Dati appuntamento
                </div>
                <div class="ba-card-body">

                    <div class="mb-3" ng-class="{'has-error': formErrors.resourceId}">
                        <label class="form-label">Ufficio / Servizio <span class="text-danger">*</span></label>
                        <select class="form-control"
                                ng-model="atc.selectedResource"
                                ng-change="onResourceChange()"
                                ng-disabled="atc.loadingResources"
                                ng-options="r.id as r.name for r in atc.resources"
                                required>
                            <option value="" ng-bind="atc.loadingResources ? 'Caricamento...' : '— Seleziona un ufficio —'"></option>
                        </select>
                        <span class="help-block" ng-show="formErrors.resourceId">Seleziona un ufficio o servizio</span>
                    </div>

                    <div class="mb-3" ng-if="location">
                        <label class="form-label">Sede</label>
                        <p class="form-control-static" style="color:#555;font-size:13px;">
                            <i class="ti ti-map-pin" style="margin-right:5px;color:#777;"></i>
                            <span ng-bind="location.address"></span><span ng-if="location.city">, <span ng-bind="location.city"></span></span>
                            <span ng-if="location.phone" style="margin-left:14px;">
                                <i class="ti ti-phone" style="margin-right:4px;color:#777;"></i><span ng-bind="location.phone"></span>
                            </span>
                        </p>
                    </div>

                    <div class="mb-3" ng-class="{'has-error': formErrors.motivo}">
                        <label class="form-label">Motivo della visita <span class="text-danger">*</span></label>
                        <input type="text" class="form-control"
                               ng-model="form.motivo"
                               placeholder="Es. Rinnovo contratto, richiesta informazioni..."
                               maxlength="200">
                        <span class="help-block" ng-show="formErrors.motivo">Inserisci il motivo della visita</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Dettagli aggiuntivi
                            <small style="color:#6C7A8D;font-weight:normal;">(opzionale)</small>
                        </label>
                        <textarea class="form-control"
                                  ng-model="form.dettagli"
                                  rows="3"
                                  style="resize:vertical;"
                                  placeholder="Eventuali informazioni utili..."></textarea>
                    </div>

                    <div class="clearfix" style="margin-top:24px;">
                        <a href="index.php?module=HelpDesk" class="btn btn-default pull-left">
                            <i class="ti ti-arrow-left"></i> Annulla
                        </a>
                        <button type="button" class="btn btn-primary pull-right" ng-click="goToStep2()">
                            Avanti <i class="ti ti-chevron-right"></i>
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <!-- ── STEP 2: Data e Ora ── -->
        <div ng-show="currentStep === 2">
            <div class="ba-card">
                <div class="ba-card-header">
                    <i class="ti ti-calendar atc-icon-mr6"></i>
                    Scegli data e orario —
                    <span ng-bind="atc.selectedResourceName" style="font-weight:normal;font-size:12px;color:#666;"></span>
                </div>
                <div class="ba-card-body">

                    <div ng-if="atc.loadingSlots" style="text-align:center;padding:36px 0;color:#6c7a8d;">
                        <i class="ti ti-refresh" style="font-size:22px;display:block;margin-bottom:10px;"></i>
                        Caricamento disponibilità...
                    </div>

                    <div ng-if="!atc.loadingSlots && atc.slotsLoaded && atc.days.length === 0"
                         class="alert alert-warning" style="font-size:13px;">
                        <i class="ti ti-alert-circle atc-icon-mr6"></i>
                        Nessuna disponibilità nei prossimi 30 giorni. Riprova più tardi.
                    </div>

                    <div ng-if="!atc.loadingSlots && atc.days.length > 0">

                        <div class="mb-3">
                            <label style="font-weight:600;display:block;margin-bottom:10px;">Seleziona una data</label>
                            <div style="display:flex;flex-wrap:wrap;gap:6px;">
                                <button type="button"
                                        ng-repeat="day in atc.days track by day.date"
                                        class="btn btn-sm atc-day-btn"
                                        ng-class="{'btn-primary': day.date === atc.selectedDay, 'btn-default': day.date !== atc.selectedDay}"
                                        ng-click="selectDay(day)">
                                    <div class="atc-day-wd" ng-bind="day.weekday"></div>
                                    <div class="atc-day-num" ng-bind="day.dayNum"></div>
                                    <div class="atc-day-mo" ng-bind="day.month"></div>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3" ng-if="atc.selectedDay" style="margin-top:20px;">
                            <label style="font-weight:600;display:block;margin-bottom:10px;">Seleziona un orario</label>
                            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                                <button type="button"
                                        ng-repeat="slot in atc.selectedDaySlots track by slot.id"
                                        class="btn btn-sm"
                                        ng-class="{'btn-primary': slot.id === atc.selectedSlotId, 'btn-default': slot.id !== atc.selectedSlotId}"
                                        ng-click="selectSlot(slot)"
                                        style="min-width:90px;padding:7px 12px;text-align:center;">
                                    <div style="font-size:14px;font-weight:700;"><span ng-bind="slot.timeFrom"></span>–<span ng-bind="slot.timeTo"></span></div>
                                    <div ng-if="+slot.available_seats > 1" style="font-size:10px;opacity:.7;"><span ng-bind="slot.available_seats"></span> posti</div>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div ng-if="atc.selectedSlotId"
                         style="padding:10px 14px;background:#e8f5e9;border:1px solid #a5d6a7;border-radius:4px;font-size:13px;margin-top:16px;">
                        <i class="ti ti-circle-check" style="color:#2e7d32;margin-right:6px;"></i>
                        Selezionato: <strong ng-bind="atc.selectedDateLabel"></strong> alle <strong ng-bind="atc.selectedTimeFrom"></strong>
                    </div>

                    <div ng-if="atc.slotRequired" class="alert alert-danger" style="font-size:13px;padding:8px 12px;margin-top:12px;">
                        <i class="ti ti-alert-circle atc-icon-mr6"></i>
                        Seleziona una data e un orario per procedere.
                    </div>

                    <div class="clearfix" style="margin-top:28px;">
                        <button type="button" class="btn btn-default pull-left" ng-click="goBack(1)">
                            <i class="ti ti-chevron-left"></i> Indietro
                        </button>
                        <button type="button" class="btn btn-primary pull-right" ng-click="goToStep3()">
                            Avanti <i class="ti ti-chevron-right"></i>
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <!-- ── STEP 3: Riepilogo e Conferma ── -->
        <div ng-show="currentStep === 3">
            <div class="ba-card">
                <div class="ba-card-header">
                    <i class="ti ti-list atc-icon-mr6"></i>
                    Riepilogo appuntamento
                </div>
                <div class="ba-card-body">

                    <table class="table table-condensed ba-summary-table">
                        <tbody>
                            <tr>
                                <th>Ufficio / Servizio</th>
                                <td ng-bind="atc.selectedResourceName"></td>
                            </tr>
                            <tr ng-if="location">
                                <th>Sede</th>
                                <td>
                                    <span ng-bind="location.address"></span><span ng-if="location.city">, <span ng-bind="location.city"></span></span>
                                </td>
                            </tr>
                            <tr>
                                <th>Data</th>
                                <td ng-bind="atc.selectedDateLabel"></td>
                            </tr>
                            <tr>
                                <th>Orario</th>
                                <td><span ng-bind="atc.selectedTimeFrom"></span> – <span ng-bind="atc.selectedTimeTo"></span></td>
                            </tr>
                            <tr>
                                <th>Motivo</th>
                                <td ng-bind="form.motivo"></td>
                            </tr>
                            <tr ng-if="form.dettagli">
                                <th>Dettagli</th>
                                <td ng-bind="form.dettagli"></td>
                            </tr>
                        </tbody>
                    </table>

                    <div ng-if="submitError" class="alert alert-danger" style="font-size:13px;">
                        <i class="ti ti-alert-circle atc-icon-mr6"></i>
                        <span ng-bind="submitError"></span>
                    </div>

                    <!-- Consenso privacy -->
                    <div style="margin:14px 0;padding:14px 16px;background:#f8faff;border:1px solid #cbd5e0;border-radius:8px;">
                        <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:13px;color:#2d3748;line-height:1.55;">
                            <input type="checkbox" ng-model="privacyConsent"
                                   style="margin-top:2px;flex-shrink:0;width:16px;height:16px;"
                                   aria-required="true"
                                   id="ba-privacy-check">
                            <span>
                                Dichiaro di aver letto e compreso
                                <a ng-href="{{(portalConfig.privacy && portalConfig.privacy.privacy_url) || '#privacy-policy'}}"
                                   target="_blank" rel="noopener" style="color:#0066CC;">l'informativa sul trattamento dei dati personali</a>
                                ai sensi dell'art. 13 del Regolamento UE 2016/679 (GDPR) e acconsento al trattamento
                                dei dati per le finalità connesse alla prenotazione dell'appuntamento. <span style="color:#e53e3e;" aria-hidden="true">*</span>
                            </span>
                        </label>
                        <div ng-if="submitAttempted && !privacyConsent"
                             style="font-size:12px;color:#d9534f;margin-top:6px;margin-left:26px;"
                             role="alert">
                            Il consenso alla privacy è obbligatorio per procedere.
                        </div>
                    </div>

                    <div class="clearfix" style="margin-top:8px;">
                        <button type="button" class="btn btn-default pull-left"
                                ng-click="goBack(2)" ng-disabled="submitting">
                            <i class="ti ti-chevron-left"></i> Indietro
                        </button>
                        <button type="button" class="btn btn-success pull-right"
                                ng-click="privacyConsent ? confirm() : (submitAttempted = true)"
                                ng-disabled="submitting">
                            <span ng-hide="submitting">
                                <i class="ti ti-check"></i> Conferma appuntamento
                            </span>
                            <span ng-show="submitting">
                                <i class="ti ti-refresh"></i> Invio in corso...
                            </span>
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <!-- ── Success ── -->
        <div ng-show="submitted" style="max-width:620px;margin:0 auto;">
            <div class="ba-card">
                <div class="ba-card-body" style="padding:40px 32px;text-align:center;">
                    <div style="font-size:52px;color:#2e7d32;margin-bottom:16px;">
                        <i class="ti ti-circle-check"></i>
                    </div>
                    <h3 style="color:#2e7d32;margin:0 0 10px;">Appuntamento prenotato!</h3>
                    <p style="color:#555;font-size:14px;margin-bottom:28px;">
                        Il tuo appuntamento è stato confermato per il
                        <strong ng-bind="atc.selectedDateLabel"></strong> alle <strong ng-bind="atc.selectedTimeFrom"></strong>
                        presso <strong ng-bind="atc.selectedResourceName"></strong>.
                    </p>
                    <div>
                        <button ng-if="createdTicketId"
                                type="button"
                                class="btn btn-primary"
                                style="margin-right:10px;"
                                ng-click="goToTicket()">
                            <i class="ti ti-list"></i> Visualizza pratica
                        </button>
                        <a href="index.php?module=Portal&view=Home" class="btn btn-default">
                            <i class="ti ti-home"></i> Torna alla Home
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php }
}
