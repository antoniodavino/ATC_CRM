/* HelpDesk cascade: Servizio → Categoria → Sottocategoria 1 */
(function ($) {
    'use strict';

    // -----------------------------------------------------------------------
    // Only run on pages that have the cascade selects (EditView)
    // -----------------------------------------------------------------------
    if (!$('select[name="czrm_servizio"]').length) { return; }

    // -----------------------------------------------------------------------
    // Visual "locked" state via CSS — works regardless of SELECT2 version
    // -----------------------------------------------------------------------
    $('<style id="czrm-cascade-css">').text(
        'select[name="czrm_categoria"]:disabled + .select2-container,' +
        'select[name="czrm_sottocategoria1"]:disabled + .select2-container {' +
        '  opacity: 0.45; pointer-events: none; cursor: default;' +
        '}'
    ).appendTo('head');

    // -----------------------------------------------------------------------
    // Taxonomy maps  (Servizio → Categoria)
    // -----------------------------------------------------------------------
    var S2C = {
        'Ambiente': [
            'Servizio di igiene urbana',
            'Servizio di raccolta differenziata porta-a-porta',
            'Servizio di raccolta differenziata stradale',
            'Manutenzione verde pubblico',
            'Randagismo e tutela del benessere animale',
            'Segnalazione presenza eternit',
            'Segnalazione micro discariche',
            'Segnalazione possibile evasione TARI',
            'Altro'
        ],
        'Pianificazione urbana': ['Abusi edilizi', 'Altro'],
        'Anagrafe e Stato Civile': ['Anagrafe', 'Residenza', 'Certificati e Autentiche', 'Identità', 'Autocertificazione', 'Altri'],
        'Stato civile': ['DAT', 'Separazioni e divorzi'],
        'Lavori pubblici': ['Strade', 'Arredo urbano', 'Rete idrica', 'Rete fognaria', 'Patrimonio edilizio', 'Autobotte'],
        'Sociale e servizi': [
            "Iscrizione nidi d'infanzia",
            'Autorizzazioni strutture socio-assistenziali',
            'Contributi affitto 2019 / 2020',
            'Nuove autorizzazioni servizi',
            'Altro'
        ],
        'Tributi e finanze': ['TARI', 'IMU / ICI / TASI', 'Documenti fiscali', 'Canone unico patrimoniale', 'Occupazione suolo pubblico', 'Pubblicità', 'Altro'],
        'Servizio idrico integrato': [
            'Allaccio temporaneo', 'Rateizzazione', 'Autolettura', 'Cessazione',
            'Nuovo allaccio', 'Spostamento contatore', 'Trasformazione', 'Voltura',
            'Accesso atti', 'Altro'
        ],
        'Stato civile – Eventi vita': ['Nascita', 'Matrimonio', 'Cittadinanza', 'Decesso'],
        'Elettorale': ['Liste elettorali', 'Albi', 'Altro'],
        'Decentramento': [
            'Pineta Zerbi – Tremulini – Eremo',
            'Santa Caterina – San Brunello – Vito',
            'Sbarre – Gebbione',
            'Catona – Salice – Rosalì – Villa San Giuseppe',
            'Gallico – Sambatello',
            'Archi',
            'Cannavò – Mosorrofa – Cataforio',
            'Ravagnese',
            'Gallina',
            'Pellaro'
        ],
        'Anagrafe': ['Certificato Anagrafico','Cambio di Residenza','Carta d\'Identità Elettronica'],
        'Tributi': ['Contestazione Avviso TARI'],
        'Scuola': ['Iscrizione Mensa Scolastica','Iscrizione Asilo Nido'],
        'Trasparenza': ['Accesso agli Atti'],
        'Sociale': ['Contributi e Agevolazioni Sociali'],
        'Edilizia': ['CILA / SCIA Edilizia'],
        'Lavoro': ['Orientamento al Lavoro']
    };

    // -----------------------------------------------------------------------
    // Taxonomy maps  (Categoria → Sottocategoria 1)
    // -----------------------------------------------------------------------
    var C2S1 = {
        'Servizio di raccolta differenziata porta-a-porta': ['utenza domestica', 'utenza non domestica'],
        'Servizio di raccolta differenziata stradale':      ['utenza domestica', 'utenza non domestica'],
        'Anagrafe': ['Donazione organi e tessuti', 'Registro Unioni Civili'],
        'Residenza': [
            'Trasferimento residenza nel comune', 'Iscrizione cittadini extra UE',
            'Iscrizione cittadini UE', 'Cambio abitazione nel comune',
            'Certificato di residenza', 'Permesso di soggiorno',
            "Trasferimento residenza all'estero"
        ],
        'Certificati e Autentiche': [
            'Imposta bollo certificati', 'Autenticazione firme',
            'Passaggio proprietà veicoli', 'Nuove regole certificati',
            'Autenticazione copie documenti'
        ],
        'Identità': [
            'Carta identità residenti', 'Carta identità AIRE',
            'Proroga carte identità', 'Carta identità non residenti'
        ],
        'Autocertificazione': ["Cos'è l'autocertificazione", 'Dichiarazioni autocertificabili'],
        'Altri': ['Servizi demografici a domicilio', 'AIRE', 'Altro'],
        'DAT': ['Deposizioni anticipate di trattamento'],
        'Separazioni e divorzi': [
            'Separazione', 'Negoziazione assistita', 'Matrimonio nullo (Sacra Rota)',
            'Riconciliazione', 'Divorzio', 'Divorzio estero'
        ],
        'Strade': [
            'Ripristino buche', 'Ripristino marciapiede', 'Messa in sicurezza strade',
            'Ripristino pavimentazione', 'Ripristino griglie'
        ],
        'Rete idrica':        ['Servizio insufficiente', 'Perdita idrica', 'Mancanza acqua', 'Altro'],
        'Rete fognaria':      ['Pozzetto stradale', 'Depuratore', 'Altro'],
        'Patrimonio edilizio': [
            'Impermeabilizzazione', 'Opere murarie', 'Pittura',
            'Impianto elettrico', 'Autospurgo', 'Impianto idraulico', 'Altro'
        ],
        'Autobotte': ['Richiesta autobotte', 'Altro'],
        'TARI': ['Calcolo TARI', 'Dichiarazione TARI', 'Rateizzazione', 'Istanza autotutela'],
        'IMU / ICI / TASI': [
            'Dichiarazione IMU', 'Inagibilità immobili', 'Agevolazioni',
            'Comodato gratuito', 'Istanza autotutela', 'Rimborso'
        ],
        'Documenti fiscali':         ['F24', 'F24 semplificato', 'Dichiarazione ENC', 'Accesso atti'],
        'Canone unico patrimoniale': ['Download bolletta'],
        'Occupazione suolo pubblico': ['Istanza autotutela', 'Accesso atti'],
        'Pubblicità': ['Dichiarazione temporanea', 'Variazioni/cessazioni', 'Autotutela', 'Accesso atti'],
        'Nascita': [
            'Dichiarazione nascita', 'Adozioni', 'Correzioni atti',
            'Certificazioni nascita', 'Correzione prenome', 'Riconoscimento figlio'
        ],
        'Matrimonio':    ['Certificazioni', 'Unioni civili', 'Pubblicazioni'],
        'Cittadinanza':  ['Modalità acquisizione'],
        'Decesso':       ['Dichiarazione decesso'],
        'Liste elettorali': ['Diritto di voto', 'Diritto UE', 'Iscrizione liste'],
        'Albi': ['Scrutatori', 'Presidenti seggio', 'Giudici popolari'],
        'Elettorale|Altro': ['Tessera elettorale', 'Voto cittadini AIRE', 'Leva militare'],
        'Pineta Zerbi – Tremulini – Eremo':                    ['Servizi', 'Contatti'],
        'Santa Caterina – San Brunello – Vito':                 ['Servizi', 'Contatti'],
        'Sbarre – Gebbione':                                    ['Servizi', 'Contatti'],
        'Catona – Salice – Rosalì – Villa San Giuseppe':        ['Servizi', 'Contatti'],
        'Gallico – Sambatello':                                 ['Servizi', 'Contatti'],
        'Archi':                                                ['Servizi', 'Contatti'],
        'Cannavò – Mosorrofa – Cataforio':                      ['Servizi', 'Contatti'],
        'Ravagnese': ['Servizi', 'Contatti'],
        'Gallina':   ['Servizi', 'Contatti'],
        'Pellaro':   ['Servizi', 'Contatti'],
        'Certificato Anagrafico': ['Certificato di residenza','Stato di famiglia','Certificato di nascita','Certificato di cittadinanza','Certificato di matrimonio','Certificato di esistenza in vita'],
        'Cambio di Residenza': ['Stesso comune','Altro comune italiano','Dall\'estero'],
        'Carta d\'Identità Elettronica': ['Primo rilascio','Rinnovo','Sostituzione per deterioramento','Sostituzione per smarrimento o furto'],
        'Contestazione Avviso TARI': ['Errata superficie catastale','Applicazione tariffa errata','Agevolazione non applicata','Immobile non occupato','Doppia imposizione','Altro motivo'],
        'Iscrizione Mensa Scolastica': ['Nido d\'infanzia','Scuola dell\'infanzia','Scuola primaria'],
        'Iscrizione Asilo Nido': ['Nido Centrale','Nido Quartiere Est','Nido Quartiere Ovest','Nessuna preferenza struttura'],
        'Accesso agli Atti': ['Delibera / Determinazione','Atti edilizi / urbanistici','Atti anagrafici / stato civile','Contratti e convenzioni','Verbali di gara / commissione','Altro documento amministrativo'],
        'Contributi e Agevolazioni Sociali': ['Contributo affitto','Bonus utenze','Sostegno alimentare','Contributo per disabilità','Fondo di solidarietà','Altra agevolazione sociale'],
        'CILA / SCIA Edilizia': ['CILA - Manutenzione straordinaria','CILA - Restauro conservativo','CILA - Opere interne','SCIA - Ristrutturazione lieve','SCIA - Ristrutturazione pesante','SCIA - Cambio destinazione d\'uso','Super-SCIA'],
        'Orientamento al Lavoro': ['Colloquio di orientamento','Revisione CV','Consulenza imprenditoria','Informazioni tirocini']
    };

    function getS1Children(srvVal, catVal) {
        return C2S1[srvVal + '|' + catVal] || C2S1[catVal] || [];
    }

    function $sel(name) {
        return $('select[name="' + name + '"]');
    }

    // -----------------------------------------------------------------------
    // lock / unlock
    //
    // Key fix: use $el.val(v).trigger('change') — NOT select2('val', v).
    // In SELECT2 3.4.8, select2('val', v) only fires change when a second
    // argument true is passed; the plugin wrapper cannot pass it.
    // .trigger('change') fires SELECT2's own change.select2 listener
    // (which calls initSelection to refresh the display) AND bubbles to our
    // document-level event delegation.
    // -----------------------------------------------------------------------
    function lockField($el) {
        if (!$el.length) { return; }
        $el.empty().append($('<option>').val('').text(''));
        $el.prop('disabled', true);
        try { $el.select2('enable', false); } catch (e) {}
        $el.val('').trigger('change');
    }

    function unlockField($el, values, keepVal) {
        if (!$el.length) { return; }
        $el.prop('disabled', false);
        try { $el.select2('enable', true); } catch (e) {}
        $el.empty().append($('<option>').val('').text(''));
        $.each(values || [], function (i, v) {
            $('<option>').val(v).text(v).appendTo($el);
        });
        $el.val(keepVal || '').trigger('change');
    }

    // -----------------------------------------------------------------------
    // Event handlers (delegated — survive any SELECT2 re-init)
    // -----------------------------------------------------------------------
    $(document).on('change', 'select[name="czrm_servizio"]', function () {
        var srvVal = $(this).val();
        var cats   = srvVal ? (S2C[srvVal] || []) : [];
        if (cats.length) { unlockField($sel('czrm_categoria'), cats, ''); }
        else             { lockField($sel('czrm_categoria')); }
        lockField($sel('czrm_sottocategoria1'));
    });

    $(document).on('change', 'select[name="czrm_categoria"]', function () {
        var catVal = $(this).val();
        var srvVal = $sel('czrm_servizio').val();
        var s1vals = catVal ? getS1Children(srvVal, catVal) : [];
        if (s1vals.length) { unlockField($sel('czrm_sottocategoria1'), s1vals, ''); }
        else               { lockField($sel('czrm_sottocategoria1')); }
    });

    // -----------------------------------------------------------------------
    // Layout: collapse cascade fields into a single left column
    //
    // vtiger renders block 25 in 2-column pairs:
    //   Row A: [Canale lbl][Canale val][Servizio lbl][Servizio val]
    //   Row B: [Categoria lbl][Categoria val][S1 lbl][S1 val]
    //
    // We move each cascade field into its own row:
    //   Row A: [Canale lbl][Canale val][·][·]
    //   Row S: [Servizio lbl][Servizio val][·][·]
    //   Row C: [Categoria lbl][Categoria val][·][·]
    //   Row 1: [S1 lbl][S1 val][·][·]
    // -----------------------------------------------------------------------
    function rearrangeCascadeLayout() {
        var $srvSel = $sel('czrm_servizio');
        var $catSel = $sel('czrm_categoria');
        var $s1Sel  = $sel('czrm_sottocategoria1');

        if (!$srvSel.length || !$catSel.length || !$s1Sel.length) { return; }

        var $srvTd    = $srvSel.closest('td');
        var $srvLblTd = $srvTd.prev();
        var $rowA     = $srvTd.closest('tr');

        var $catTd    = $catSel.closest('td');
        var $catLblTd = $catTd.prev();
        var $rowB     = $catTd.closest('tr');

        var $s1Td    = $s1Sel.closest('td');
        var $s1LblTd = $s1Td.prev();

        // Guard: Servizio and Categoria must be in different rows
        if (!$rowA.length || !$rowB.length || $rowA[0] === $rowB[0]) { return; }
        // Guard: skip if already rearranged (czrm_canale_provenienza no longer shares Servizio's row)
        if (!$rowA.find('select[name="czrm_canale_provenienza"]').length) { return; }

        $srvLblTd.detach(); $srvTd.detach();
        $catLblTd.detach(); $catTd.detach();
        $s1LblTd.detach();  $s1Td.detach();

        $rowA.append('<td></td><td></td>');

        var $rowSrv = $('<tr>').append($srvLblTd).append($srvTd).append('<td></td><td></td>');
        var $rowCat = $('<tr>').append($catLblTd).append($catTd).append('<td></td><td></td>');
        var $rowS1  = $('<tr>').append($s1LblTd).append($s1Td).append('<td></td><td></td>');

        $rowA.after($rowSrv);
        $rowSrv.after($rowCat);
        $rowCat.after($rowS1);
        $rowB.remove();
    }

    // -----------------------------------------------------------------------
    // Init: poll until SELECT2 is applied (stored as $.data('select2'))
    // then rearrange layout and restore cascade state
    // -----------------------------------------------------------------------
    $(document).ready(function () {
        var attempts = 0;
        var poll = setInterval(function () {
            attempts++;
            var $srv = $sel('czrm_servizio');
            var s2ready = !!($srv.data('select2'));

            if (s2ready || attempts >= 60) {   // up to ~3 s
                clearInterval(poll);
                if (!$srv.length) { return; }

                rearrangeCascadeLayout();

                var $cat   = $sel('czrm_categoria');
                var $s1    = $sel('czrm_sottocategoria1');
                var curSrv = $srv.val();
                var curCat = $cat.val();
                var curS1  = $s1.val();

                if (!curSrv) {
                    lockField($cat);
                    lockField($s1);
                    return;
                }

                var cats = S2C[curSrv] || [];
                unlockField($cat, cats, curCat);
                // ↑ triggers change on $cat → cascade handler fires → locks/unlocks $s1

                if (!curCat) {
                    lockField($s1);
                    return;
                }

                // Explicit $s1 restore (overrides the cascade's keepVal='')
                var s1vals = getS1Children(curSrv, curCat);
                if (s1vals.length) { unlockField($s1, s1vals, curS1); }
                else               { lockField($s1); }
            }
        }, 50);
    });

}(jQuery));
