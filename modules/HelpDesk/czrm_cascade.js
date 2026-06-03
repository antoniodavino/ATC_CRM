(function () {
    'use strict';

    // -----------------------------------------------------------------------
    // Taxonomy maps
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
        ]
    };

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
        'Sbarre – Gebbione':                                         ['Servizi', 'Contatti'],
        'Catona – Salice – Rosalì – Villa San Giuseppe': ['Servizi', 'Contatti'],
        'Gallico – Sambatello':                                      ['Servizi', 'Contatti'],
        'Archi':                                                          ['Servizi', 'Contatti'],
        'Cannavò – Mosorrofa – Cataforio':                 ['Servizi', 'Contatti'],
        'Ravagnese': ['Servizi', 'Contatti'],
        'Gallina':   ['Servizi', 'Contatti'],
        'Pellaro':   ['Servizi', 'Contatti']
    };

    function getS1Children(srvVal, catVal) {
        return C2S1[srvVal + '|' + catVal] || C2S1[catVal] || [];
    }

    // -----------------------------------------------------------------------
    // DOM helpers
    // -----------------------------------------------------------------------
    function $sel(name) {
        return jQuery('select[name="' + name + '"]');
    }

    // Thin wrapper around SELECT2 3.x plugin API (noop if not yet initialised)
    function s2($el, method, arg) {
        try { $el.select2(method, arg); } catch (e) {}
    }

    function lockField($el) {
        if (!$el.length) { return; }
        $el.empty().append(jQuery('<option>').val('').text(''));
        s2($el, 'val', '');
        s2($el, 'enable', false);
    }

    function unlockField($el, values, keepVal) {
        if (!$el.length) { return; }
        $el.empty().append(jQuery('<option>').val('').text(''));
        jQuery.each(values || [], function (i, v) {
            jQuery('<option>').val(v).text(v).appendTo($el);
        });
        s2($el, 'enable', true);
        s2($el, 'val', keepVal || '');
    }

    // -----------------------------------------------------------------------
    // Layout: collapse cascade fields into a single left column
    //
    // vtiger renders the visible fields in sequence pairs (2-column table):
    //   Row A: [Canale Lbl][Canale Val][Servizio Lbl][Servizio Val]
    //   Row B: [Categoria Lbl][Categoria Val][S1 Lbl][S1 Val]
    //
    // We rearrange to:
    //   Row A: [Canale Lbl][Canale Val][·][·]
    //   Row S: [Servizio Lbl][Servizio Val][·][·]
    //   Row C: [Categoria Lbl][Categoria Val][·][·]
    //   Row 1: [S1 Lbl][S1 Val][·][·]
    // -----------------------------------------------------------------------
    function rearrangeCascadeLayout() {
        var $srvSel = $sel('czrm_servizio');
        var $catSel = $sel('czrm_categoria');
        var $s1Sel  = $sel('czrm_sottocategoria1');

        if (!$srvSel.length || !$catSel.length) { return; }

        var $srvTd    = $srvSel.closest('td');
        var $srvLblTd = $srvTd.prev();
        var $rowA     = $srvTd.closest('tr');

        var $catTd    = $catSel.closest('td');
        var $catLblTd = $catTd.prev();
        var $rowB     = $catTd.closest('tr');

        var $s1Td     = $s1Sel.closest('td');
        var $s1LblTd  = $s1Td.prev();

        // Guard: only rearrange if Servizio and Categoria are on different rows
        // (prevents double-run or running in DetailView)
        if ($rowA[0] === $rowB[0]) { return; }

        // Detach all 6 cells that are moving
        $srvLblTd.detach(); $srvTd.detach();
        $catLblTd.detach(); $catTd.detach();
        $s1LblTd.detach();  $s1Td.detach();

        // Pad Row A (now only Canale) to keep column structure
        $rowA.append('<td></td><td></td>');

        // Build single-field rows for the cascade trio
        var $rowSrv = jQuery('<tr>').append($srvLblTd).append($srvTd).append('<td></td><td></td>');
        var $rowCat = jQuery('<tr>').append($catLblTd).append($catTd).append('<td></td><td></td>');
        var $rowS1  = jQuery('<tr>').append($s1LblTd).append($s1Td).append('<td></td><td></td>');

        $rowA.after($rowSrv);
        $rowSrv.after($rowCat);
        $rowCat.after($rowS1);

        $rowB.remove(); // was emptied — all its cells were detached
    }

    // -----------------------------------------------------------------------
    // Event handlers (delegated — survive SELECT2 re-init)
    // -----------------------------------------------------------------------
    jQuery(document).on('change', 'select[name="czrm_servizio"]', function () {
        var srvVal = jQuery(this).val();
        var cats   = srvVal ? (S2C[srvVal] || []) : [];

        if (cats.length) {
            unlockField($sel('czrm_categoria'), cats, '');
        } else {
            lockField($sel('czrm_categoria'));
        }
        lockField($sel('czrm_sottocategoria1'));
    });

    jQuery(document).on('change', 'select[name="czrm_categoria"]', function () {
        var catVal = jQuery(this).val();
        var srvVal = $sel('czrm_servizio').val();
        var s1vals = catVal ? getS1Children(srvVal, catVal) : [];

        if (s1vals.length) {
            unlockField($sel('czrm_sottocategoria1'), s1vals, '');
        } else {
            lockField($sel('czrm_sottocategoria1'));
        }
    });

    // -----------------------------------------------------------------------
    // Initial state — runs after SELECT2 is fully applied (~400 ms)
    // -----------------------------------------------------------------------
    jQuery(document).ready(function () {
        setTimeout(function () {
            var $srv = $sel('czrm_servizio');
            if (!$srv.length) { return; }

            // 1. Rearrange the layout first (move DOM before touching S2 state)
            rearrangeCascadeLayout();

            // 2. Restore cascade state for the current field values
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

            // Servizio has a value: unlock and filter Categoria
            var cats = S2C[curSrv] || [];
            unlockField($cat, cats, curCat);
            // ↑ this triggers czrm_categoria change, which populates/locks S1 with keepVal=''
            // The explicit block below re-applies curS1 as keepVal

            if (!curCat) {
                lockField($s1);
                return;
            }

            var s1vals = getS1Children(curSrv, curCat);
            if (s1vals.length) {
                unlockField($s1, s1vals, curS1);
            } else {
                lockField($s1);
            }

        }, 400);
    });

}());
