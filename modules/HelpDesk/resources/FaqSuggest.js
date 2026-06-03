/* HelpDesk: suggerimento FAQ in tempo reale basato su czrm_servizio + czrm_categoria */
(function ($) {
    'use strict';

    $(document).ready(function () {

        if (!$('select[name="czrm_servizio"]').length) { return; }

        // -----------------------------------------------------------------------
        // Panel HTML injected below the solution textarea
        // -----------------------------------------------------------------------
        var PANEL_ID = 'czrm-faq-suggest-panel';

        function buildPanel() {
            if ($('#' + PANEL_ID).length) { return; }

            var $solution = $('textarea[name="solution"], [data-fieldname="solution"]').first();
            if (!$solution.length) { return; }

            var $panel = $(
                '<div id="' + PANEL_ID + '" style="' +
                'margin-top:8px;border:1px solid #d0d0d0;border-radius:4px;' +
                'background:#f9f9f9;font-size:12px;max-width:640px;">' +
                '<div id="czrm-faq-suggest-header" style="' +
                'padding:6px 10px;cursor:pointer;background:#e8e8e8;' +
                'border-radius:4px 4px 0 0;font-weight:bold;">' +
                '&#9660; FAQ Correlate <span id="czrm-faq-count" style="font-weight:normal;"></span>' +
                '</div>' +
                '<div id="czrm-faq-suggest-body" style="padding:8px 10px;"></div>' +
                '</div>'
            );

            $solution.closest('td').append($panel);

            $('#czrm-faq-suggest-header').on('click', function () {
                var $body = $('#czrm-faq-suggest-body');
                var $arrow = $(this);
                if ($body.is(':visible')) {
                    $body.hide();
                    $arrow.html($arrow.html().replace('&#9660;', '&#9658;'));
                } else {
                    $body.show();
                    $arrow.html($arrow.html().replace('&#9658;', '&#9660;'));
                }
            });
        }

        function renderFaqs(faqs) {
            var $body = $('#czrm-faq-suggest-body');
            var $count = $('#czrm-faq-count');
            if (!$body.length) { return; }

            $body.empty();

            if (!faqs || !faqs.length) {
                $count.text('(nessun risultato)');
                $body.append('<em style="color:#888;">Nessuna FAQ trovata per i filtri correnti.</em>');
                return;
            }

            $count.text('(' + faqs.length + ' trovate)');

            $.each(faqs, function (i, faq) {
                var $item = $(
                    '<div style="margin-bottom:8px;padding-bottom:8px;border-bottom:1px solid #e0e0e0;">' +
                    '<strong>' + faq.domanda + '</strong>' +
                    '<div style="color:#555;margin:2px 0 4px;">' + faq.soluzione.substring(0, 200) + (faq.soluzione.length > 200 ? '…' : '') + '</div>' +
                    '<button type="button" class="czrm-use-solution" data-solution="' +
                    faq.soluzione.replace(/"/g, '&quot;') +
                    '" style="font-size:11px;padding:2px 8px;">Usa soluzione</button>' +
                    '</div>'
                );
                $body.append($item);
            });
        }

        // -----------------------------------------------------------------------
        // AJAX call
        // -----------------------------------------------------------------------
        var _ajaxTimer = null;

        function fetchFaqs() {
            var servizio       = $('select[name="czrm_servizio"]').val()        || '';
            var categoria      = $('select[name="czrm_categoria"]').val()       || '';
            var sottocategoria = $('select[name="czrm_sottocategoria1"]').val() || '';

            clearTimeout(_ajaxTimer);
            _ajaxTimer = setTimeout(function () {
                $.ajax({
                    url: 'index.php',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        module:         'Faq',
                        action:         'FaqSuggest',
                        servizio:       servizio,
                        categoria:      categoria,
                        sottocategoria: sottocategoria
                    },
                    success: function (resp) {
                        if (resp && resp.success) { renderFaqs(resp.faqs); }
                    }
                });
            }, 400);
        }

        // -----------------------------------------------------------------------
        // Copy solution to ticket field
        // -----------------------------------------------------------------------
        $(document).on('click', '.czrm-use-solution', function () {
            var sol = $(this).data('solution');

            // CKEditor
            if (window.CKEDITOR) {
                for (var name in CKEDITOR.instances) {
                    if (/solution/i.test(name)) {
                        CKEDITOR.instances[name].setData(sol);
                        return;
                    }
                }
            }

            // plain textarea fallback
            var $ta = $('textarea[name="solution"]');
            if ($ta.length) { $ta.val(sol); }
        });

        // -----------------------------------------------------------------------
        // Trigger on cascade changes
        // -----------------------------------------------------------------------
        $(document).on('change', 'select[name="czrm_servizio"], select[name="czrm_categoria"]', function () {
            buildPanel();
            fetchFaqs();
        });

        // -----------------------------------------------------------------------
        // Init
        // -----------------------------------------------------------------------
        setTimeout(function () {
            buildPanel();
            var servizio = $('select[name="czrm_servizio"]').val();
            if (servizio) { fetchFaqs(); }
        }, 600);

    });

}(jQuery));
