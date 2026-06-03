{*+************************************************************************************
* Portale Servizi al Cittadino — Selezione Identity Provider SPID (stub demo)
************************************************************************************}

<div class="spid-page-wrap">
    <div class="spid-card">

        <div class="spid-brand">
            {literal}
            <div class="spid-brand-name">{{portalConfig['ente'] || 'Comune'}}</div>
            {/literal}
            <div class="spid-brand-sub">Portale Servizi al Cittadino</div>
        </div>

        <div class="spid-header">
            <div class="spid-badge" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="11" fill="#fff" opacity=".15"/>
                    <path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2zm0 4a3 3 0 1 1 0 6 3 3 0 0 1 0-6zm0 14a8 8 0 0 1-6.2-2.95C7.15 15.45 9.45 14 12 14s4.85 1.45 6.2 3.05A8 8 0 0 1 12 20z" fill="#fff"/>
                </svg>
                Entra con SPID
            </div>
            <div class="spid-subtitle">Scegli il tuo Identity Provider per continuare</div>
            <div class="spid-demo-notice">
                ⚠️ Ambiente demo — nessuna autenticazione reale SAML
            </div>
        </div>

        <div class="spid-idp-list" role="list">
{foreach from=$SPID_IDPS item=idp}
            <a href="index.php?module=Portal&view=SpidCallback&idp={$idp.id}"
               class="spid-idp-item"
               role="listitem"
               aria-label="Accedi con {$idp.name}">
                <div class="spid-idp-logo" aria-hidden="true">{$idp.logo}</div>
                <div class="spid-idp-name">
                    <strong>{$idp.name}</strong>
                    <span>Accedi con il tuo account {$idp.name}</span>
                </div>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="#0066CC" stroke-width="2.5" stroke-linecap="round"
                     stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </a>
{/foreach}
        </div>

        <a href="index.php" class="spid-back">
            &#8592; Torna al login con email e password
        </a>

    </div>

    <div class="spid-footer-note">
        SPID è il Sistema Pubblico di Identità Digitale.<br>
        <a href="https://www.spid.gov.it" target="_blank" rel="noopener noreferrer">Scopri di più su spid.gov.it</a>
    </div>
</div>
