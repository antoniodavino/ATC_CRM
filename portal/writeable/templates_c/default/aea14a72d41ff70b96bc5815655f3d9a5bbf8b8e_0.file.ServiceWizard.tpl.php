<?php
/* Smarty version 3.1.39, created on 2026-05-25 00:37:28
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\HelpDesk\ServiceWizard.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a137da849e760_93919593',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'aea14a72d41ff70b96bc5815655f3d9a5bbf8b8e' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\HelpDesk\\ServiceWizard.tpl',
      1 => 1779659719,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a137da849e760_93919593 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div ng-controller="HelpDesk_ServiceWizard_Component" class="sw-wrapper" ng-cloak>

    <!-- Loading service config -->
    <div class="sw-loading" ng-show="loading">
        <i class="ti ti-refresh" style="font-size:28px;opacity:.35;"></i>
        <p style="margin-top:10px;">Caricamento servizio...</p>
    </div>

    <!-- Error -->
    <div ng-show="!loading && loadError" class="alert alert-danger" style="border-radius:8px;">
        <i class="ti ti-alert-circle" style="margin-right:6px;"></i>
        <span ng-bind="loadError"></span>
        <a href="index.php?module=HelpDesk&view=Services" style="margin-left:12px;">Torna ai servizi</a>
    </div>

    <!-- Main wizard -->
    <div ng-show="!loading && !loadError">

        <!-- Header -->
        <div class="sw-header">
            <a class="sw-back-link" href="index.php?module=HelpDesk&view=Services">
                <i class="ti ti-chevron-left"></i> Servizi
            </a>
            <h1 class="sw-title" ng-bind="service.title"></h1>
        </div>

        <!-- Progress bar (wizard + summary phases) -->
        <div class="sw-progress-wrap" ng-show="phase === 'wizard' || phase === 'summary'">
            <div class="sw-progress-bar">
                <div class="sw-progress-fill" ng-style="{width: progressPct() + '%'}"></div>
            </div>
            <div class="sw-progress-label">
                <span ng-show="phase === 'wizard'">
                    Passo <span ng-bind="currentStep + 1"></span> di <span ng-bind="service.steps.length"></span>
                </span>
                <span ng-show="phase === 'summary'">Riepilogo</span>
            </div>
        </div>

        <!-- ══ WIZARD PHASE ══ -->
        <div ng-show="phase === 'wizard'">
            <h3 class="sw-step-title" ng-bind="currentStepDef.title"></h3>

            <!-- info step -->
            <div ng-show="currentStepDef.type === 'info'">
                <div class="sw-info-box" ng-bind-html="currentStepDef.content"></div>
            </div>

            <!-- fields / document step -->
            <div ng-show="currentStepDef.type === 'fields' || currentStepDef.type === 'document'">
                <div ng-repeat="field in currentStepDef.fields track by field.name" ng-show="fieldVisible[field.name]" class="sw-field-group">
                    <label class="sw-label">
                        <span ng-bind="field.label"></span>
                        <span class="sw-required" ng-show="field.required">*</span>
                    </label>

                    <!-- text -->
                    <input ng-show="field.type === 'text'"
                           type="text"
                           class="sw-input"
                           ng-class="{'sw-error': errors[field.name]}"
                           ng-model="formData[field.name]"
                           ng-attr-placeholder="{{field.placeholder}}">

                    <!-- email -->
                    <input ng-show="field.type === 'email'"
                           type="email"
                           class="sw-input"
                           ng-class="{'sw-error': errors[field.name]}"
                           ng-model="formData[field.name]"
                           ng-attr-placeholder="{{field.placeholder}}">

                    <!-- date -->
                    <input ng-show="field.type === 'date'"
                           type="date"
                           class="sw-input"
                           ng-class="{'sw-error': errors[field.name]}"
                           ng-model="formData[field.name]">

                    <!-- textarea -->
                    <textarea ng-show="field.type === 'textarea'"
                              class="sw-input"
                              rows="4"
                              ng-class="{'sw-error': errors[field.name]}"
                              ng-model="formData[field.name]"
                              ng-attr-placeholder="{{field.placeholder}}"></textarea>

                    <!-- select -->
                    <select ng-show="field.type === 'select'"
                            class="sw-input"
                            ng-class="{'sw-error': errors[field.name]}"
                            ng-model="formData[field.name]"
                            ng-options="opt.value as opt.label for opt in field.options">
                        <option value="">— Seleziona —</option>
                    </select>

                    <!-- radio -->
                    <div ng-show="field.type === 'radio'"
                         class="sw-radio-group"
                         ng-class="{'sw-error': errors[field.name]}">
                        <label class="sw-radio-label" ng-repeat="opt in field.options track by opt.value">
                            <input type="radio" ng-model="formData[field.name]" ng-value="opt.value">
                            <span ng-bind="opt.label"></span>
                        </label>
                    </div>

                    <!-- file -->
                    <div ng-show="field.type === 'file'" class="sw-file-wrap">
                        <button type="button" class="sw-file-btn"
                                ng-click="triggerFile(field.name)">
                            Scegli file
                        </button>
                        <input type="file"
                               ng-attr-id="swfile_{{field.name}}"
                               style="display:none;"
                               ng-attr-data-fname="{{field.name}}"
                               onchange="angular.element(this).scope().onFileSelect(this)">
                        <span class="sw-file-name"
                              ng-bind="formFileNames[field.name] || 'Nessun file selezionato'"></span>
                    </div>

                    <div class="sw-error-msg" ng-show="errors[field.name]">Campo obbligatorio</div>
                </div>
            </div>

            <!-- appointment step -->
            <div ng-show="currentStepDef.type === 'appointment'">
                <p class="sw-appt-note">Scegli un ufficio, poi seleziona il giorno e l'orario preferiti.</p>

                <!-- resource select -->
                <div class="sw-field-group">
                    <label class="sw-label">Ufficio / Sportello <span class="sw-required">*</span></label>
                    <select class="sw-input"
                            ng-model="atc.selectedResource"
                            ng-options="r.id as r.name for r in atc.resources"
                            ng-change="onResourceChange()"
                            ng-disabled="atc.loadingResources">
                        <option value="" ng-bind="atc.loadingResources ? 'Caricamento...' : '— Seleziona ufficio —'"></option>
                    </select>
                </div>

                <!-- day tabs -->
                <div ng-show="atc.slotsLoaded && atc.days.length > 0" style="margin-top:14px;">
                    <div class="sw-field-group">
                        <label class="sw-label">Giorno disponibile</label>
                        <div class="sw-day-tabs">
                            <button type="button"
                                    class="sw-day-tab"
                                    ng-repeat="day in atc.days track by day.date"
                                    ng-class="{active: atc.selectedDay === day.date}"
                                    ng-click="selectDay(day.date)"
                                    ng-bind="day.label">
                            </button>
                        </div>
                    </div>
                    <div class="sw-field-group" ng-show="atc.selectedDay">
                        <label class="sw-label">Orario <span class="sw-required">*</span></label>
                        <div class="sw-slots-grid">
                            <button type="button"
                                    class="sw-slot"
                                    ng-repeat="slot in atc.selectedDaySlots track by slot.id"
                                    ng-class="{selected: atc.selectedSlotId === slot.id, full: slot.full}"
                                    ng-disabled="slot.full"
                                    ng-click="selectSlot(slot)">
                                <span ng-bind="slot.timeFrom"></span>–<span ng-bind="slot.timeTo"></span>
                            </button>
                        </div>
                        <div class="sw-slot-err" ng-show="atc.slotRequired">Seleziona un orario per continuare.</div>
                    </div>
                </div>
                <div ng-show="atc.loadingSlots" style="color:#6C7A8D;font-size:13px;margin-top:10px;">
                    <i class="ti ti-refresh"></i> Caricamento disponibilità...
                </div>
                <div ng-show="atc.slotsLoaded && atc.days.length === 0" style="color:#6C7A8D;font-size:13px;margin-top:10px;">
                    Nessuno slot disponibile nelle prossime settimane per l'ufficio selezionato.
                </div>
            </div>

            <!-- Navigation -->
            <div class="sw-nav">
                <button type="button" class="sw-btn sw-btn-back"
                        ng-show="currentStep > 0"
                        ng-click="back()">
                    <i class="ti ti-chevron-left" style="font-size:11px;margin-right:4px;"></i>
                    Indietro
                </button>
                <span ng-hide="currentStep > 0"></span>
                <button type="button" class="sw-btn sw-btn-next" ng-click="next()">
                    <span ng-show="currentStep < service.steps.length - 1">
                        Avanti <i class="ti ti-chevron-right" style="font-size:11px;margin-left:4px;"></i>
                    </span>
                    <span ng-show="currentStep === service.steps.length - 1">
                        Riepilogo <i class="ti ti-chevron-right" style="font-size:11px;margin-left:4px;"></i>
                    </span>
                </button>
            </div>
        </div>

        <!-- ══ SUMMARY PHASE ══ -->
        <div ng-show="phase === 'summary'">
            <h3 class="sw-step-title">Riepilogo richiesta</h3>
            <p style="font-size:13px;color:#6C7A8D;margin-bottom:18px;">
                Verifica i dati prima di inviare. Puoi tornare indietro per correggere.
            </p>

            <table class="sw-summary-table">
                <tr ng-repeat="row in summaryRowsCached track by $index">
                    <td ng-bind="row.label"></td>
                    <td ng-bind="row.value"></td>
                </tr>
                <tr ng-show="hasFiles()">
                    <td>Documenti allegati</td>
                    <td>
                        <span ng-repeat="(fname, fobj) in formFiles">
                            <span ng-bind="formFileNames[fname]"></span><br>
                        </span>
                    </td>
                </tr>
            </table>

            <div class="alert alert-danger" style="margin-top:16px;border-radius:6px;" ng-show="submitError">
                <i class="ti ti-alert-circle" style="margin-right:6px;"></i>
                <span ng-bind="submitError"></span>
            </div>

            <!-- Consenso privacy -->
            <div style="margin-top:18px;padding:14px 16px;background:#f8faff;border:1px solid #cbd5e0;border-radius:8px;">
                <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:13px;color:#2d3748;line-height:1.55;">
                    <input type="checkbox" ng-model="privacyConsent"
                           style="margin-top:2px;flex-shrink:0;width:16px;height:16px;"
                           aria-required="true"
                           id="sw-privacy-check">
                    <span>
                        Dichiaro di aver letto e compreso
                        <a ng-href="{{(portalConfig.privacy && portalConfig.privacy.privacy_url) || '#privacy-policy'}}"
                           target="_blank" rel="noopener" style="color:#0066CC;">l'informativa sul trattamento dei dati personali</a>
                        ai sensi dell'art. 13 del Regolamento UE 2016/679 (GDPR) e acconsento al trattamento
                        dei dati per le finalità connesse alla presente richiesta. <span style="color:#e53e3e;" aria-hidden="true">*</span>
                    </span>
                </label>
                <div ng-if="submitAttempted && !privacyConsent"
                     style="font-size:12px;color:#d9534f;margin-top:6px;margin-left:26px;"
                     role="alert">
                    Il consenso alla privacy è obbligatorio per procedere.
                </div>
            </div>

            <div class="sw-nav">
                <button type="button" class="sw-btn sw-btn-back" ng-click="backToWizard()">
                    <i class="ti ti-pencil" style="font-size:11px;margin-right:4px;"></i>
                    Modifica
                </button>
                <button type="button" class="sw-btn sw-btn-next"
                        ng-click="privacyConsent ? submit() : (submitAttempted = true)"
                        ng-disabled="submitting">
                    <span ng-show="!submitting">
                        <i class="ti ti-send" style="font-size:11px;margin-right:5px;"></i>
                        Conferma e Invia
                    </span>
                    <span ng-show="submitting">
                        <i class="ti ti-refresh" style="font-size:11px;margin-right:5px;"></i>
                        Invio in corso...
                    </span>
                </button>
            </div>
        </div>

        <!-- ══ PAYMENT PHASE — PagoPA stub ══ -->
        <div ng-show="phase === 'payment'" class="sw-pagopa-wrap">

            <div class="sw-pagopa-header">
                <div class="sw-pagopa-logo" aria-hidden="true">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect width="48" height="48" rx="10" fill="#0066CC"/>
                        <text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle"
                              font-family="Arial,sans-serif" font-size="13" font-weight="700" fill="#fff">pagoPA</text>
                    </svg>
                </div>
                <div>
                    <div class="sw-pagopa-title">Pagamento con pagoPA</div>
                    <div class="sw-pagopa-subtitle" ng-bind="pagopa.causale"></div>
                </div>
            </div>

            <!-- Demo notice -->
            <div class="sw-pagopa-demo-badge" ng-show="pagopa.demoMode">
                <i class="ti ti-flask" style="margin-right:5px;"></i>
                Ambiente demo — nessun addebito reale verrà effettuato
            </div>

            <!-- Riepilogo avviso -->
            <div class="sw-pagopa-avviso">
                <div class="sw-pagopa-avviso-row">
                    <span class="sw-pagopa-avviso-label">Importo</span>
                    <span class="sw-pagopa-avviso-value sw-pagopa-importo">
                        € <strong ng-bind="pagopa.importo | number:2"></strong>
                    </span>
                </div>
                <div class="sw-pagopa-avviso-row">
                    <span class="sw-pagopa-avviso-label">Codice avviso</span>
                    <span class="sw-pagopa-avviso-value sw-pagopa-mono" ng-bind="pagopa.codiceAvviso || '—'"></span>
                </div>
                <div class="sw-pagopa-avviso-row">
                    <span class="sw-pagopa-avviso-label">IUV</span>
                    <span class="sw-pagopa-avviso-value sw-pagopa-mono" ng-bind="pagopa.iuv || '—'"></span>
                </div>
                <div class="sw-pagopa-avviso-row">
                    <span class="sw-pagopa-avviso-label">Numero pratica</span>
                    <span class="sw-pagopa-avviso-value" ng-bind="createdTicketId"></span>
                </div>
            </div>

            <!-- Errore -->
            <div class="alert alert-danger" style="border-radius:6px;margin-top:12px;" ng-show="pagopa.error">
                <i class="ti ti-alert-circle" style="margin-right:6px;"></i>
                <span ng-bind="pagopa.error"></span>
            </div>

            <!-- Spinner caricamento -->
            <div ng-show="pagopa.loading" style="text-align:center;padding:20px;">
                <i class="ti ti-refresh" style="font-size:24px;animation:spin 1s linear infinite;opacity:.5;"></i>
                <p style="margin-top:8px;color:#6C7A8D;">Comunicazione con pagoPA...</p>
            </div>

            <!-- Azioni -->
            <div class="sw-pagopa-actions" ng-hide="pagopa.loading">
                <button type="button" class="sw-pagopa-btn-pay" ng-click="payPagopa()"
                        aria-label="Conferma pagamento con pagoPA (demo)">
                    <i class="ti ti-credit-card" style="margin-right:6px;"></i>
                    <span ng-show="pagopa.demoMode">Simula pagamento (demo)</span>
                    <span ng-hide="pagopa.demoMode">Paga con pagoPA</span>
                </button>
                <button type="button" class="sw-pagopa-btn-skip" ng-click="skipPayment()"
                        aria-label="Paga in seguito">
                    Paga in seguito dalla pratica
                </button>
            </div>

            <p class="sw-pagopa-note">
                La pratica è già stata registrata.
                Il pagamento può essere completato anche in seguito accedendo alla tua pratica.
            </p>
        </div>

        <!-- ══ SUCCESS PHASE ══ -->
        <div ng-show="phase === 'success'" class="sw-success">
            <i class="ti ti-circle-check sw-success-icon"></i>
            <h3>Richiesta inviata con successo!</h3>
            <p ng-show="pagopa.pagato">
                Pagamento di <strong>€ {{pagopa.importo | number:2}}</strong> confermato il {{pagopa.pagatoIl}}.
            </p>
            <p ng-hide="pagopa.pagato">La tua pratica è stata registrata. Riceverai aggiornamenti via email.</p>
            <div class="sw-success-btns">
                <a href="index.php?module=HelpDesk&view=Services" class="sw-btn sw-btn-back">
                    Altri servizi
                </a>
                <button type="button" class="sw-btn sw-btn-next" ng-click="goToTicket()">
                    Apri la pratica
                </button>
            </div>
        </div>

    </div>
</div>


<?php }
}
