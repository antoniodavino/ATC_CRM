/**
 * Codice Fiscale validator for ATC CRM Contacts module.
 * Intercepts blur on czrm_codice_fiscale, validates format,
 * gives visual feedback (green/red border), and populates
 * derived fields (comune_nascita, provincia_nascita, data_nascita, sesso)
 * via ISTAT lookup stub (replace with real API/table when available).
 *
 * Omocodia: if checkbox #czrm_omocodia is checked, skips strict char validation
 * on positions 6-14 (digits replaced by letters in omocodia codes).
 */
(function () {
  'use strict';

  /* ── Lookup tables ───────────────────────────────────────────── */

  // Month letter → month number (1-based)
  var MONTHS = {
    A:1, B:2, C:3, D:4, E:5, H:6,
    L:7, M:8, P:9, R:10, S:11, T:12
  };

  // Omocodia substitution table (digit → letter)
  var OMOCODIA_MAP = {
    '0':'L','1':'M','2':'N','3':'P','4':'Q',
    '5':'R','6':'S','7':'T','8':'U','9':'V'
  };
  var OMOCODIA_REVERSE = {};
  Object.keys(OMOCODIA_MAP).forEach(function(k){ OMOCODIA_REVERSE[OMOCODIA_MAP[k]] = k; });

  // Control character table for checksum
  var ODD_VALUES = {
    '0':1,'1':0,'2':5,'3':7,'4':9,'5':13,'6':15,'7':17,'8':19,'9':21,
    A:1,B:0,C:5,D:7,E:9,F:13,G:15,H:17,I:19,J:21,
    K:2,L:4,M:18,N:20,O:11,P:3,Q:6,R:8,S:12,T:14,
    U:16,V:10,W:22,X:25,Y:24,Z:23
  };
  var EVEN_VALUES = {
    '0':0,'1':1,'2':2,'3':3,'4':4,'5':5,'6':6,'7':7,'8':8,'9':9,
    A:0,B:1,C:2,D:3,E:4,F:5,G:6,H:7,I:8,J:9,
    K:10,L:11,M:12,N:13,O:14,P:15,Q:16,R:17,S:18,T:19,
    U:20,V:21,W:22,X:23,Y:24,Z:25
  };
  var CHECK_CHARS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

  /* ── Omocodia normalisation ──────────────────────────────────── */
  // Positions 6,7,9,10,12,13,14 (0-indexed) can be omocodia letters
  var OMOCODIA_POSITIONS = [6,7,9,10,12,13,14];

  function normaliseOmocodia(cf) {
    var chars = cf.toUpperCase().split('');
    OMOCODIA_POSITIONS.forEach(function(i) {
      if (OMOCODIA_REVERSE[chars[i]]) {
        chars[i] = OMOCODIA_REVERSE[chars[i]];
      }
    });
    return chars.join('');
  }

  /* ── Core validation ─────────────────────────────────────────── */
  var CF_REGEX = /^[A-Z]{6}[0-9LMNPQRSTUV]{2}[ABCDEHLMPRST]{1}[0-9LMNPQRSTUV]{2}[A-Z]{1}[0-9LMNPQRSTUV]{3}[A-Z]{1}$/i;

  function validateChecksum(cf) {
    var norm = normaliseOmocodia(cf.toUpperCase());
    var sum = 0;
    for (var i = 0; i < 15; i++) {
      var c = norm[i];
      sum += (i % 2 === 0) ? ODD_VALUES[c] : EVEN_VALUES[c];
    }
    return CHECK_CHARS[sum % 26] === norm[15];
  }

  function validate(cf, omocodia) {
    if (!cf || cf.length !== 16) return false;
    var upper = cf.toUpperCase();
    if (!CF_REGEX.test(upper)) return false;
    // Skip checksum for omocodia codes if checkbox is ticked
    if (omocodia) return true;
    return validateChecksum(upper);
  }

  /* ── Field decode ────────────────────────────────────────────── */
  function decode(cf) {
    var norm = normaliseOmocodia(cf.toUpperCase());
    // Sesso & birth year
    var dayRaw = parseInt(norm.substring(9, 11), 10);
    var sesso  = dayRaw > 40 ? 'F' : 'M';
    var day    = dayRaw > 40 ? dayRaw - 40 : dayRaw;
    var yearDigits = norm.substring(6, 8);
    // Crude century: >=25 → 1900, <25 → 2000 (heuristic only)
    var year = parseInt(yearDigits, 10);
    year += (year >= 25) ? 1900 : 2000;
    var monthLetter = norm[8];
    var month = MONTHS[monthLetter] || 0;
    var birthDate = year + '-' + pad(month) + '-' + pad(day);
    // Codice catastale (comune)
    var codice = norm.substring(11, 15);
    return { sesso: sesso, birthDate: birthDate, codice: codice };
  }

  function pad(n) { return n < 10 ? '0' + n : '' + n; }

  // Format ISO date (YYYY-MM-DD) using vtiger's user date format.
  // Reads data-user-dateformat from the body tag (set by vtiger on every page).
  function setDateField(el, isoDate) {
    var parts = isoDate.split('-');
    var y = parts[0], m = parts[1], d = parts[2];
    var fmt = (typeof jQuery !== 'undefined')
      ? (jQuery('body').data('user-dateformat') || 'yyyy-mm-dd')
      : 'yyyy-mm-dd';
    el.value = fmt.replace('yyyy', y).replace('mm', m).replace('dd', d);
    if (typeof jQuery !== 'undefined') jQuery(el).trigger('change');
  }

  /* ── ISTAT lookup: codice catastale → comune + provincia ───── */
  function lookupComune(codice, callback) {
    $.ajax({
      url:      'index.php',
      data:     { module: 'Contacts', action: 'CzrmIstatLookup', codice: codice },
      dataType: 'json',
      timeout:  5000,
      success: function(data) {
        if (data && data.success) {
          callback({ comune: data.comune, provincia: data.provincia });
        } else {
          callback({ comune: '', provincia: '' });
        }
      },
      error: function() {
        callback({ comune: '', provincia: '' });
      }
    });
  }

  /* ── Stradario autocomplete ─────────────────────────────────── */

  var TOPONOMASTICA_LIST = [
    'Borgo','Calata','Cavalcavia','Circonvallazione','Contrada',
    'Corso','Discesa','Frazione','Galleria','Largo','Localita\'',
    'Lungotevere','Passaggio','Piazza','Piazzale','Piazzetta',
    'Rampa','Rione','Salita','Sottoportico','Strada','Strada Statale',
    'Traversa','Via','Viale','Vicolo','Villaggio'
  ];

  // Debounce helper per Nominatim (max 1 req/sec)
  function debounce(fn, ms) {
    var t;
    return function() {
      var args = arguments, ctx = this;
      clearTimeout(t);
      t = setTimeout(function(){ fn.apply(ctx, args); }, ms);
    };
  }

  // Photon (komoot) street autocomplete — progettato per suggest mentre si digita
  function nominatimStreet(query, cityFieldId, callback) {
    var cityEl = document.getElementById(cityFieldId);
    var city   = cityEl ? cityEl.value.trim() : '';
    // Se c'è il comune, lo appende per contestualizzare la ricerca
    var q = city ? (query + ' ' + city) : query;
    $.ajax({
      url:      'https://photon.komoot.io/api/',
      data:     { q: q, limit: 10, lang: 'it' },
      dataType: 'json',
      timeout:  6000,
      success: function(data) {
        var termLower = query.toLowerCase();
        var seen  = {};
        var items = [];
        $.each(data.features || [], function(_, f) {
          var props = f.properties || {};
          // Photon restituisce street (nome via) o name (per le strade come oggetto)
          var road  = props.street || (props.osm_key === 'highway' ? props.name : '');
          if (!road) return;
          // Tieni solo risultati che contengono effettivamente il termine digitato
          if (road.toLowerCase().indexOf(termLower) === -1) return;
          if (seen[road]) return;
          seen[road] = true;
          // Arricchisce la label con città e CAP se disponibili
          var extra = [];
          if (props.city)     extra.push(props.city);
          if (props.postcode) extra.push(props.postcode);
          var label = road + (extra.length ? '  (' + extra.join(' ') + ')' : '');
          items.push({ label: label, value: road });
        });
        callback(items);
      },
      error: function() { callback([]); }
    });
  }

  var nominatimDebounced = debounce(function(query, cityFieldId, respFn) {
    nominatimStreet(query, cityFieldId, respFn);
  }, 400);

  function initStradario() {
    // Toponomastica: autocomplete locale
    var topoConfig = [
      { name: 'czrm_toponomastica_res', placeholder: 'Es: Via, Piazza, Corso…' },
      { name: 'czrm_toponomastica_dom', placeholder: 'Es: Via, Piazza, Corso…' }
    ];
    topoConfig.forEach(function(cfg) {
      var el = document.querySelector('[name="' + cfg.name + '"]');
      if (!el) return;
      el.setAttribute('placeholder', cfg.placeholder);
      $(el).autocomplete({
        minLength: 1,
        source: function(req, resp) {
          var term = req.term.toLowerCase();
          resp($.grep(TOPONOMASTICA_LIST, function(t) {
            return t.toLowerCase().indexOf(term) === 0;
          }));
        },
        select: function(event, ui) {
          el.value = ui.item.value;
          el.focus();
          return false;
        }
      });
    });

    // Mailingstreet / otherstreet: autocomplete Nominatim
    // uitype=21 (textarea) non riceve id vtiger — selettore per name
    var streetConfig = [
      {
        streetEl: document.querySelector('textarea[name="mailingstreet"]'),
        cityId:   'Contacts_editView_fieldName_mailingcity'
      },
      {
        streetEl: document.querySelector('textarea[name="otherstreet"]'),
        cityId:   'Contacts_editView_fieldName_othercity'
      }
    ];
    streetConfig.forEach(function(cfg) {
      var el = cfg.streetEl;
      if (!el) return;
      $(el).autocomplete({
        minLength: 3,
        source: function(req, resp) {
          nominatimDebounced(req.term, cfg.cityId, resp);
        },
        select: function(event, ui) {
          el.value = ui.item.value;
          return false;
        }
      });
    });
  }

  /* ── Visual feedback ─────────────────────────────────────────── */
  function setFieldFeedback(el, valid) {
    if (!el) return;
    el.style.borderColor = valid ? '#28a745' : '#dc3545';
    el.style.boxShadow   = valid
      ? '0 0 0 2px rgba(40,167,69,.25)'
      : '0 0 0 2px rgba(220,53,69,.25)';
  }

  function clearFieldFeedback(el) {
    if (!el) return;
    el.style.borderColor = '';
    el.style.boxShadow   = '';
  }

  /* ── Main handler ────────────────────────────────────────────── */
  function onCFBlur() {
    var cfEl    = document.getElementById('Contacts_editView_fieldName_czrm_codice_fiscale');
    var omoEl   = document.querySelector('input[name="czrm_omocodia"]');
    var statoEl = document.querySelector('select[name="czrm_stato_nascita"]');
    if (!cfEl) return;

    var cf       = cfEl.value.trim().toUpperCase();
    var omocodia = omoEl ? omoEl.checked : false;
    cfEl.value   = cf;

    if (!cf) { clearFieldFeedback(cfEl); return; }

    var valid = validate(cf, omocodia);
    setFieldFeedback(cfEl, valid);
    if (!valid) return;

    var info = decode(cf);

    // Populate sesso — trigger change per aggiornare il widget vtiger
    var sessoEl = document.querySelector('select[name="czrm_sesso"]');
    if (sessoEl) {
      sessoEl.value = info.sesso;
      if (typeof jQuery !== 'undefined') jQuery(sessoEl).trigger('change');
    }

    // Populate data di nascita
    var bdEl = document.getElementById('Contacts_editView_fieldName_birthday');
    if (bdEl) setDateField(bdEl, info.birthDate);

    // ISTAT lookup: se stato è vuoto (new form) o Italia, assume nascita italiana
    var stato = statoEl ? statoEl.value : '';
    if (!stato || stato === 'Italia') {
      lookupComune(info.codice, function(res) {
        var comuneEl = document.getElementById('Contacts_editView_fieldName_czrm_comune_nascita');
        var provEl   = document.getElementById('Contacts_editView_fieldName_czrm_provincia_nascita');
        if (comuneEl && res.comune)    comuneEl.value = res.comune;
        if (provEl   && res.provincia) provEl.value   = res.provincia;
      });
    }
  }

  /* ── Init ────────────────────────────────────────────────────── */
  function init() {
    var cfEl = document.getElementById('Contacts_editView_fieldName_czrm_codice_fiscale');
    if (cfEl) {
      cfEl.addEventListener('blur', onCFBlur);
    }
    initStradario();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

}());
