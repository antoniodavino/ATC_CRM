<?php
/* Smarty version 3.1.39, created on 2026-05-15 19:37:22
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\Portal\Login.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a0759d2598343_73695640',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4336c16cfbbbbd7b8d8dc2311d2d8c2fbe83bbee' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\Portal\\Login.tpl',
      1 => 1778839700,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a0759d2598343_73695640 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="login-page-wrap">
    <div class="login-card">

        <div class="login-card-header">
            <h1 translate="Portal">Portale Servizi al Cittadino</h1>
            <p>Accedi con le tue credenziali per gestire le tue pratiche</p>
        </div>

        
        <!-- SPID button (shown only when spid.enabled !== false) -->
        <div class="spid-btn-wrap" ng-if="portalConfig.spid && portalConfig.spid.enabled !== false">
            <a class="spid-btn" href="index.php?module=Portal&view=SpidLogin" role="button"
               aria-label="Accedi con SPID - Sistema Pubblico di Identità Digitale">
                <span class="spid-logo" aria-hidden="true">SPID</span>
                Entra con SPID
            </a>
        </div>

        <div class="login-divider" ng-if="portalConfig.spid && portalConfig.spid.enabled !== false">
            oppure
        </div>

        <form novalidate name="loginForm" ng-submit="makeAutoComplete();login(loginForm.$valid)" autocomplete="on">

            <div class="login-alert login-alert-danger"
                 ng-if="loginFailed && !loginForm.username.$error.pattern"
                 role="alert">
                {{loginMessage || 'Credenziali non valide. Riprova.'}}
            </div>

            <div class="login-field">
                <label for="lf-email" class="login-label">Email <span aria-hidden="true" style="color:#d9534f;">*</span></label>
                <input id="lf-email" type="email"
                       class="login-input"
                       ng-class="{'is-invalid': loginForm.username.$dirty && loginForm.username.$invalid}"
                       ng-model="username"
                       name="username"
                       ng-required="true"
                       ng-model-options="{updateOn:'blur'}"
                       ng-pattern='/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/'
                       placeholder="tua@email.it"
                       autofill="autofill"
                       autocomplete="email"
                       aria-required="true"
                       aria-describedby="lf-email-err">
                <span id="lf-email-err" class="login-error-inline"
                      ng-if="loginForm.username.$dirty && loginForm.username.$error.pattern"
                      role="alert">
                    Inserisci un indirizzo email valido.
                </span>
                <span class="login-error-inline"
                      ng-if="noUserName && !(loginForm.username.$dirty && loginForm.username.$viewValue !== '')"
                      role="alert">
                    Inserisci il tuo indirizzo email.
                </span>
            </div>

            <div class="login-field">
                <label for="lf-password" class="login-label">Password <span aria-hidden="true" style="color:#d9534f;">*</span></label>
                <input id="lf-password" type="password"
                       class="login-input"
                       ng-model="password"
                       name="password"
                       ng-required="true"
                       autocomplete="current-password"
                       aria-required="true"
                       aria-describedby="lf-pwd-err">
                <span id="lf-pwd-err" class="login-error-inline"
                      ng-if="noPassword && !(loginForm.username.$invalid && loginForm.username.$viewValue !== '')"
                      role="alert">
                    Inserisci la tua password.
                </span>
            </div>

            <button type="submit" class="login-btn-primary" translate="Sign in">Accedi</button>

            <a href="#" class="login-forgot" ng-click="forgotPassword()">
                {{'Forgot password?' | translate}}
            </a>

        </form>

        <div class="login-lang-row">
            <span class="login-lang-label" id="lang-label">Lingua:</span>
            <select name="language" class="login-lang-select"
                    ng-model="language"
                    ng-init="language='it_it'"
                    ng-change="setLanguage(language)"
                    aria-labelledby="lang-label">
                <option value="it_it">Italiano</option>
                <option value="en_us">English</option>
                <option value="de_de">Deutsch</option>
                <option value="fr_fr">Français</option>
                <option value="es_es">Español</option>
                <option value="pt_br">Português (BR)</option>
            </select>
        </div>

        
    </div>
</div>


    <?php echo '<script'; ?>
 type="text/ng-template" id="forgotPassword.template">
        <div class="modal-header">
            <button type="button" class="btn-close" ng-click="cancel()" aria-label="Chiudi"></button>
            <h3 class="modal-title">{{'Forgot Password'|translate}}</h3>
        </div>
        <form name="forgotPassword" ng-submit="updatePassword()" class="form-horizontal" role="form">
            <div class="modal-body">
                <div class="mb-3">
                    <label class="col-sm-4 col-form-label">{{'E-mail'|translate}}</label>
                    <div class="col-sm-5">
                        <input ng-model="data.email" name="email"
                               ng-pattern='/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/'
                               type="email" class="form-control" required>
                        <span class="text-danger" ng-show="data.email===undefined">Inserisci un indirizzo email valido</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button ng-if="data.email" class="btn btn-success" type="submit">{{'Submit'|translate}}</button>
            </div>
        </form>
    <?php echo '</script'; ?>
>

<?php }
}
