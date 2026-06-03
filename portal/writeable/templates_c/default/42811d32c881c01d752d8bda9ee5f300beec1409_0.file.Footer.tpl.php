<?php
/* Smarty version 3.1.39, created on 2026-05-15 17:00:23
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\Footer.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a073507b042d9_85426967',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '42811d32c881c01d752d8bda9ee5f300beec1409' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\Footer.tpl',
      1 => 1778856637,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a073507b042d9_85426967 (Smarty_Internal_Template $_smarty_tpl) {
?>
</div>
		</main>

<footer class="it-footer">
  <div class="it-footer-main">
    <div class="container-xxl">
      <section>
        <div class="row">
          <div class="col-12 col-md-6">
            <div class="it-brand-wrapper mb-3">
              <div class="it-brand-text">
                <div class="it-brand-title">
                  {{portalConfig.ente || 'Comune'}}
                </div>
                <div class="it-brand-tagline">
                  Portale Servizi al Cittadino
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6 text-md-end">
            <p class="text-white-50 small mb-0">
              Portale realizzato ai sensi delle Linee guida AGID per i servizi digitali della PA
            </p>
          </div>
        </div>
      </section>
      <section>
        <div class="it-footer-main-social mt-3">
          <p class="fw-semibold mb-2">Seguici su</p>
          <div class="d-flex gap-3">
            <a href="#" aria-label="Facebook" class="text-white">
              <i class="ti ti-brand-facebook" style="font-size:1.4rem"></i>
            </a>
            <a href="#" aria-label="Instagram" class="text-white">
              <i class="ti ti-brand-instagram" style="font-size:1.4rem"></i>
            </a>
            <a href="#" aria-label="Telegram" class="text-white">
              <i class="ti ti-brand-telegram" style="font-size:1.4rem"></i>
            </a>
            <a href="#" aria-label="X (Twitter)" class="text-white">
              <i class="ti ti-brand-x" style="font-size:1.4rem"></i>
            </a>
            <a href="#" aria-label="YouTube" class="text-white">
              <i class="ti ti-brand-youtube" style="font-size:1.4rem"></i>
            </a>
          </div>
        </div>
      </section>
    </div>
  </div>
  <div class="it-footer-small-prints clearfix">
    <div class="container-xxl">
      <ul class="it-footer-small-prints-list list-inline mb-0 d-flex flex-column flex-md-row">
        <li class="list-inline-item"><a href="#note-legali" aria-label="Note legali">Note legali</a></li>
        <li class="list-inline-item"><a href="#privacy-policy" aria-label="Informativa sulla privacy">Privacy policy</a></li>
        <li class="list-inline-item"><a href="#accessibilita" aria-label="Dichiarazione di accessibilità">Accessibilità</a></li>
        <li class="list-inline-item"><a href="#cookie-policy" aria-label="Informativa sui cookie">Cookie policy</a></li>
      </ul>
    </div>
  </div>
</footer>

<!-- GDPR Cookie Banner -->
<div id="cookie-banner"
     style="display:none;position:fixed;bottom:0;left:0;right:0;z-index:9000;
            background:#1a3a6b;color:#fff;padding:16px 24px;
            box-shadow:0 -2px 12px rgba(0,0,0,.25);
            font-size:13px;line-height:1.5;"
     role="region" aria-label="Informativa cookie" aria-live="polite">
    <div style="max-width:1200px;margin:0 auto;display:flex;align-items:center;
                flex-wrap:wrap;gap:14px;justify-content:space-between;">
        <p style="margin:0;flex:1;min-width:260px;">
            Questo sito utilizza <strong>solo cookie tecnici</strong> necessari al funzionamento del portale.
            Non vengono utilizzati cookie di profilazione o di terze parti.
            <a href="#cookie-policy" style="color:#7ec8e3;text-decoration:underline;margin-left:4px;">Informativa cookie</a>
        </p>
        <div style="display:flex;gap:10px;flex-shrink:0;">
            <button onclick="cookieBannerAccept()"
                    style="padding:8px 22px;background:#28a745;color:#fff;border:none;
                           border-radius:6px;font-size:13px;font-weight:600;cursor:pointer;"
                    aria-label="Accetta e chiudi il banner cookie">
                Ho capito
            </button>
        </div>
    </div>
</div>
<?php echo '<script'; ?>
>
(function () {
    var KEY = 'cookie_consent_v1';
    function cookieBannerAccept() {
        try { localStorage.setItem(KEY, '1'); } catch(e) {}
        var el = document.getElementById('cookie-banner');
        if (el) el.style.display = 'none';
    }
    window.cookieBannerAccept = cookieBannerAccept;
    try {
        if (!localStorage.getItem(KEY)) {
            var el = document.getElementById('cookie-banner');
            if (el) el.style.display = 'block';
        }
    } catch(e) {}
})();
<?php echo '</script'; ?>
>


<!-- AI Chat Widget — invariato -->
<div id="ai-chat-widget" ng-controller="AiChatController">

  <!-- Pulsante flotante -->
  <button type="button" class="ai-chat-fab"
          ng-click="toggleChat()"
          ng-hide="isOpen"
          title="Parla con il Comune"
          aria-label="Apri assistente virtuale del Comune">
    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
    </svg>
  </button>

  <!-- Finestra chat -->
  <div class="ai-chat-window" ng-show="isOpen">
    <div class="ai-chat-header">
      <div class="ai-chat-header-info">
        <i class="ti ti-message-chatbot" style="font-size:18px;"></i>
        <span>Assistente del Comune</span>
        <span class="ai-chat-status">&#9679; online</span>
      </div>
      <button class="ai-chat-close" ng-click="toggleChat()" aria-label="Chiudi chat">&times;</button>
    </div>

    <div class="ai-chat-messages" id="ai-chat-messages">
      <div class="ai-msg ai-msg-bot">
        <div class="ai-msg-bubble">Ciao! Sono l'assistente digitale del Comune. Come posso aiutarti?</div>
      </div>
      <div class="ai-msg" ng-repeat="m in messages track by $index"
           ng-class="{'ai-msg-user': m.role==='user', 'ai-msg-bot': m.role==='assistant' || m.role==='typing'}">
        <div ng-if="m.role !== 'typing'" class="ai-msg-bubble" ng-bind="m.content"></div>
        <div ng-if="m.role === 'typing'" class="ai-msg-bubble ai-typing">
          <span></span><span></span><span></span>
        </div>
      </div>
    </div>

    <div class="ai-chat-input-row">
      <input type="text" class="ai-chat-input"
             ng-model="userInput"
             ng-keydown="$event.keyCode === 13 && !$event.shiftKey && sendMessage() && $event.preventDefault()"
             placeholder="Scrivi un messaggio..."
             ng-disabled="loading"
             aria-label="Scrivi un messaggio all'assistente"
             aria-multiline="false">
      <button type="button" class="ai-chat-send" ng-click="sendMessage()"
              ng-disabled="loading || !userInput.trim()"
              aria-label="Invia messaggio">
        <i class="ti ti-send" aria-hidden="true"></i>
      </button>
    </div>
  </div>

</div>

</body>
</html>
<?php }
}
