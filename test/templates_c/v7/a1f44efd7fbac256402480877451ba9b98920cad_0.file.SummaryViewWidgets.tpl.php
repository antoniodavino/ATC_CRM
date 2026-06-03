<?php
/* Smarty version 4.5.5, created on 2026-05-12 20:53:48
  from 'C:\xampp\htdocs\ATC_CRM\layouts\v7\modules\HelpDesk\SummaryViewWidgets.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a03935caee415_78456378',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a1f44efd7fbac256402480877451ba9b98920cad' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\layouts\\v7\\modules\\HelpDesk\\SummaryViewWidgets.tpl',
      1 => 1778619175,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a03935caee415_78456378 (Smarty_Internal_Template $_smarty_tpl) {
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['DETAILVIEW_LINKS']->value['DETAILVIEWWIDGET'], 'DETAIL_VIEW_WIDGET');
$_smarty_tpl->tpl_vars['DETAIL_VIEW_WIDGET']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['DETAIL_VIEW_WIDGET']->value) {
$_smarty_tpl->tpl_vars['DETAIL_VIEW_WIDGET']->do_else = false;
if (($_smarty_tpl->tpl_vars['DETAIL_VIEW_WIDGET']->value->getLabel() == 'Documents')) {
$_smarty_tpl->_assignInScope('DOCUMENT_WIDGET_MODEL', $_smarty_tpl->tpl_vars['DETAIL_VIEW_WIDGET']->value);
} elseif (($_smarty_tpl->tpl_vars['DETAIL_VIEW_WIDGET']->value->getLabel() == 'ModComments')) {
$_smarty_tpl->_assignInScope('COMMENTS_WIDGET_MODEL', $_smarty_tpl->tpl_vars['DETAIL_VIEW_WIDGET']->value);
} elseif (($_smarty_tpl->tpl_vars['DETAIL_VIEW_WIDGET']->value->getLabel() == 'LBL_UPDATES')) {
$_smarty_tpl->_assignInScope('UPDATES_WIDGET_MODEL', $_smarty_tpl->tpl_vars['DETAIL_VIEW_WIDGET']->value);
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?><div class="left-block col-lg-5 col-md-5 col-sm-5"><div class="summaryView"><div class="summaryViewHeader"><h4 class="display-inline-block"><?php echo vtranslate('LBL_KEY_FIELDS',$_smarty_tpl->tpl_vars['MODULE_NAME']->value);?>
</h4></div><div class="summaryViewFields"><?php echo $_smarty_tpl->tpl_vars['MODULE_SUMMARY']->value;?>
</div></div><?php if ($_smarty_tpl->tpl_vars['RECORD']->value->get('ticketcategories') == 'Appuntamento') {?><div class="summaryWidgetContainer"><div id="atcAptmWidget" data-ticket-id="<?php echo $_smarty_tpl->tpl_vars['RECORD']->value->getId();?>
"><div class="widget_header clearfix"><span class="toggleButton pull-left"><i class="fa fa-angle-down"></i>&nbsp;&nbsp;</span><h4 class="display-inline-block pull-left">Gestisci Appuntamento</h4></div><div class="widget_contents" style="padding:8px 12px 10px;"><div id="atcAptmBody"><div class="text-center" style="padding:10px 0;"><i class="fa fa-spinner fa-spin"></i> Caricamento...</div></div><div id="atcAptmActions" style="display:none;margin-top:10px;"><button id="atcBtnModifica" type="button" class="btn btn-sm btn-primary"><i class="fa fa-calendar"></i> Modifica Appuntamento</button><button id="atcBtnProponi" type="button" class="btn btn-sm btn-info" style="margin-left:5px;"><i class="fa fa-list"></i> Proponi Nuovi Slot</button><button id="atcBtnAnnulla" type="button" class="btn btn-sm btn-danger" style="margin-left:5px;"><i class="fa fa-times"></i> Annulla Appuntamento</button></div></div></div></div><div class="modal fade" id="atcBookModal" tabindex="-1" role="dialog"><div class="modal-dialog" role="document" style="width:520px;"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><i class="fa fa-calendar-plus-o"></i> Prenota Appuntamento</h4></div><div class="modal-body"><div class="form-group" style="margin-bottom:14px;"><label style="font-size:13px;font-weight:bold;">Servizio</label><select id="atcBookResource" class="form-control input-sm"><option value="">— seleziona —</option></select></div><div id="atcBookSlotWrap" style="display:none;"><div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;"><button type="button" id="atcBookPrev" class="btn btn-sm btn-default"><i class="fa fa-chevron-left"></i> Prec.</button><span id="atcBookPeriodLabel" style="font-size:12px;color:#666;"></span><button type="button" id="atcBookNext" class="btn btn-sm btn-default">Succ. <i class="fa fa-chevron-right"></i></button></div><div id="atcBookSlotList" style="max-height:300px;overflow-y:auto;"></div></div><div id="atcBookNoResource" class="text-muted" style="font-size:12px;padding:6px 0;">Seleziona un servizio per vedere gli slot disponibili.</div></div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Annulla</button><button type="button" id="atcBookSave" class="btn btn-success" disabled><i class="fa fa-check"></i> Conferma prenotazione</button></div></div></div></div><div class="modal fade" id="atcMoveModal" tabindex="-1" role="dialog"><div class="modal-dialog" role="document" style="width:520px;"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><i class="fa fa-calendar"></i> Modifica Appuntamento</h4></div><div class="modal-body"><div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;"><button type="button" id="atcMovePrev" class="btn btn-sm btn-default"><i class="fa fa-chevron-left"></i> Prec.</button><span id="atcMovePeriodLabel" style="font-size:12px;color:#666;"></span><button type="button" id="atcMoveNext" class="btn btn-sm btn-default">Succ. <i class="fa fa-chevron-right"></i></button></div><div id="atcMoveSlotList" style="max-height:320px;overflow-y:auto;"></div></div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Annulla</button><button type="button" id="atcMoveSave" class="btn btn-primary" disabled><i class="fa fa-save"></i> Conferma spostamento</button></div></div></div></div><div class="modal fade" id="atcProposeModal" tabindex="-1" role="dialog"><div class="modal-dialog" role="document" style="width:520px;"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><i class="fa fa-list"></i> Proponi Nuovi Slot</h4></div><div class="modal-body"><p style="font-size:12px;color:#666;margin-bottom:10px;">Seleziona fino a 3 slot alternativi da proporre al cittadino.Le opzioni verranno salvate nella descrizione del ticket.</p><div id="atcProposeCount" style="font-weight:bold;color:#31708f;margin-bottom:10px;font-size:13px;">0/3 slot selezionati</div><div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;"><button type="button" id="atcProposePrev" class="btn btn-sm btn-default"><i class="fa fa-chevron-left"></i> Prec.</button><span id="atcProposePeriodLabel" style="font-size:12px;color:#666;"></span><button type="button" id="atcProposeNext" class="btn btn-sm btn-default">Succ. <i class="fa fa-chevron-right"></i></button></div><div id="atcProposeSlotList" style="max-height:300px;overflow-y:auto;"></div></div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Annulla</button><button type="button" id="atcProposeSave" class="btn btn-info" disabled><i class="fa fa-paper-plane"></i> Proponi al cittadino</button></div></div></div></div><div class="modal fade" id="atcCancelModal" tabindex="-1" role="dialog"><div class="modal-dialog modal-sm" role="document"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><i class="fa fa-times"></i> Annulla Appuntamento</h4></div><div class="modal-body"><p>Sei sicuro di voler annullare questo appuntamento?</p><p class="text-danger"><strong>Lo slot tornerà disponibile per altri cittadini.</strong></p></div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">No, torna indietro</button><button type="button" id="atcCancelConfirm" class="btn btn-danger"><i class="fa fa-times"></i> Sì, annulla appuntamento</button></div></div></div></div>
    <style>
    .atcSlotDay{margin-bottom:12px}
    .atcSlotDayLabel{font-size:12px;font-weight:bold;color:#555;margin-bottom:5px}
    .atcSlotTimes{display:flex;flex-wrap:wrap;gap:5px}
    .atcSlotBtn{padding:3px 10px;border:1px solid #ccc;border-radius:4px;background:#f5f5f5;cursor:pointer;font-size:12px;transition:background .15s,border-color .15s}
    .atcSlotBtn:hover:not([disabled]):not(.current){background:#e8f0fe;border-color:#4a90d9}
    .atcSlotBtn.selected{background:#4a90d9;color:#fff;border-color:#357abd}
    .atcSlotBtn.current{background:#ebebeb;color:#999;cursor:default;border-style:dashed}
    .atcAptm-row{display:flex;gap:8px;align-items:center;padding:3px 0;font-size:13px}
    .atcAptm-row .fa{width:14px;color:#777}
    </style>
    
    <?php echo '<script'; ?>
>
    (function($) {
        var ticketId, booking;

        function escHtml(s) {
            return $('<div>').text(String(s || '')).html();
        }

        function fmtDate(d) {
            return d.getFullYear() + '-' +
                String(d.getMonth() + 1).padStart(2, '0') + '-' +
                String(d.getDate()).padStart(2, '0');
        }

        function getMonday(d) {
            d = new Date(d);
            var day = d.getDay();
            d.setDate(d.getDate() - (day === 0 ? 6 : day - 1));
            return d;
        }

        function fmtPeriodLabel(from, to) {
            try {
                var opts = {day: 'numeric', month: 'short'};
                return from.toLocaleDateString('it-IT', opts) + ' – ' + to.toLocaleDateString('it-IT', opts);
            } catch (e) {
                return fmtDate(from) + ' – ' + fmtDate(to);
            }
        }

        function buildSlotGrid(slots, currentSlotId, selectedIds) {
            if (!slots || !slots.length) {
                return '<p class="text-muted text-center" style="padding:16px 0;">Nessuno slot disponibile nel periodo.</p>';
            }
            var byDate = {};
            slots.forEach(function(s) {
                if (!byDate[s.date]) byDate[s.date] = {label: s.date_label, slots: []};
                byDate[s.date].slots.push(s);
            });
            var html = '';
            Object.keys(byDate).sort().forEach(function(d) {
                html += '<div class="atcSlotDay">' +
                    '<div class="atcSlotDayLabel">' + escHtml(byDate[d].label) + '</div>' +
                    '<div class="atcSlotTimes">';
                byDate[d].slots.forEach(function(s) {
                    var isCurrent  = s.id == currentSlotId;
                    var isSelected = selectedIds && selectedIds.indexOf(s.id) > -1;
                    var cls = 'atcSlotBtn' + (isCurrent ? ' current' : '') + (isSelected ? ' selected' : '');
                    var dis = isCurrent ? ' disabled' : '';
                    html += '<button type="button" class="' + cls + '" data-slot-id="' + s.id + '"' + dis + '>' +
                        escHtml(s.time_from) + '&ndash;' + escHtml(s.time_to) + '</button>';
                });
                html += '</div></div>';
            });
            return html;
        }

        // ── Load booking summary ─────────────────────────────────────────────
        function loadAptmData() {
            $('#atcAptmBody').html('<div class="text-center" style="padding:10px 0;"><i class="fa fa-spinner fa-spin"></i></div>');
            $('#atcAptmActions').hide();
            $.ajax({
                url: 'index.php',
                method: 'GET',
                data: {module: 'ATCAgenda', view: 'GetBookingDetail', record: ticketId},
                dataType: 'json',
                success: function(resp) {
                    if (!resp || !resp.success) {
                        $('#atcAptmBody').html('<p class="text-muted" style="padding:5px 0;">Errore nel caricamento.</p>');
                        return;
                    }
                    booking = resp.booking;
                    if (!booking) {
                        $('#atcAptmBody').html(
                            '<p class="text-muted" style="padding:5px 0 8px;">Nessun appuntamento attivo.</p>' +
                            '<button id="atcBtnPrenota" type="button" class="btn btn-sm btn-success">' +
                            '<i class="fa fa-calendar-plus-o"></i> Prenota Appuntamento</button>'
                        );
                        return;
                    }
                    $('#atcAptmBody').html(
                        '<div class="atcAptm-row"><i class="fa fa-user"></i><span>' + escHtml(booking.resource_name) + '</span></div>' +
                        '<div class="atcAptm-row"><i class="fa fa-calendar"></i><span>' + escHtml(booking.date_label) + '</span></div>' +
                        '<div class="atcAptm-row"><i class="fa fa-clock-o"></i><span>' + escHtml(booking.time_from) + '&ndash;' + escHtml(booking.time_to) + '</span></div>'
                    );
                    $('#atcAptmActions').show();
                },
                error: function() {
                    $('#atcAptmBody').html('<p class="text-muted" style="padding:5px 0;">Errore nel caricamento.</p>');
                }
            });
        }

        // ── Move booking ──────────────────────────────────────────────────────
        var moveDateFrom, moveSelectedSlotId = null;

        function loadMoveSlots() {
            var dateTo = new Date(moveDateFrom);
            dateTo.setDate(dateTo.getDate() + 13);
            $('#atcMovePeriodLabel').text(fmtPeriodLabel(moveDateFrom, dateTo));
            $('#atcMoveSlotList').html('<div class="text-center" style="padding:20px;"><i class="fa fa-spinner fa-spin"></i></div>');
            $.ajax({
                url: 'index.php',
                method: 'GET',
                data: {module: 'ATCAgenda', view: 'GetBookingDetail', mode: 'slots',
                       resource_id: booking.resource_id,
                       date_from: fmtDate(moveDateFrom), date_to: fmtDate(dateTo)},
                dataType: 'json',
                success: function(resp) {
                    $('#atcMoveSlotList').html(buildSlotGrid(resp && resp.slots, booking.slot_id, null));
                }
            });
        }

        $(document).on('click', '#atcBtnModifica', function() {
            if (!booking) return;
            moveSelectedSlotId = null;
            moveDateFrom = getMonday(new Date());
            $('#atcMoveSave').prop('disabled', true).html('<i class="fa fa-save"></i> Conferma spostamento');
            loadMoveSlots();
            $('#atcMoveModal').modal('show');
        });

        $(document).on('click', '#atcMovePrev', function() {
            moveDateFrom = new Date(moveDateFrom);
            moveDateFrom.setDate(moveDateFrom.getDate() - 14);
            moveSelectedSlotId = null;
            $('#atcMoveSave').prop('disabled', true);
            loadMoveSlots();
        });

        $(document).on('click', '#atcMoveNext', function() {
            moveDateFrom = new Date(moveDateFrom);
            moveDateFrom.setDate(moveDateFrom.getDate() + 14);
            moveSelectedSlotId = null;
            $('#atcMoveSave').prop('disabled', true);
            loadMoveSlots();
        });

        $(document).on('click', '#atcMoveSlotList .atcSlotBtn:not(.current)', function() {
            $('#atcMoveSlotList .atcSlotBtn').removeClass('selected');
            $(this).addClass('selected');
            moveSelectedSlotId = parseInt($(this).data('slot-id'), 10);
            $('#atcMoveSave').prop('disabled', false);
        });

        $(document).on('click', '#atcMoveSave', function() {
            if (!moveSelectedSlotId || !booking) return;
            var $btn = $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Salvataggio...');
            $.ajax({
                url: 'index.php',
                method: 'POST',
                data: {module: 'ATCAgenda', view: 'BookingAction',
                       op: 'move', booking_id: booking.id,
                       new_slot_id: moveSelectedSlotId, ticket_id: ticketId},
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.success) {
                        $('#atcMoveModal').modal('hide');
                        loadAptmData();
                    } else {
                        alert('Errore: ' + (resp && resp.error ? resp.error : 'Operazione fallita'));
                        $btn.prop('disabled', false).html('<i class="fa fa-save"></i> Conferma spostamento');
                    }
                },
                error: function() {
                    alert('Errore di rete. Riprovare.');
                    $btn.prop('disabled', false).html('<i class="fa fa-save"></i> Conferma spostamento');
                }
            });
        });

        // ── Propose slots ─────────────────────────────────────────────────────
        var proposeDateFrom, proposeSelectedIds = [];

        function loadProposeSlots() {
            var dateTo = new Date(proposeDateFrom);
            dateTo.setDate(dateTo.getDate() + 13);
            $('#atcProposePeriodLabel').text(fmtPeriodLabel(proposeDateFrom, dateTo));
            $('#atcProposeSlotList').html('<div class="text-center" style="padding:20px;"><i class="fa fa-spinner fa-spin"></i></div>');
            $.ajax({
                url: 'index.php',
                method: 'GET',
                data: {module: 'ATCAgenda', view: 'GetBookingDetail', mode: 'slots',
                       resource_id: booking.resource_id,
                       date_from: fmtDate(proposeDateFrom), date_to: fmtDate(dateTo)},
                dataType: 'json',
                success: function(resp) {
                    $('#atcProposeSlotList').html(buildSlotGrid(resp && resp.slots, null, proposeSelectedIds));
                }
            });
        }

        function updateProposeCount() {
            $('#atcProposeCount').text(proposeSelectedIds.length + '/3 slot selezionati');
            $('#atcProposeSave').prop('disabled', proposeSelectedIds.length === 0);
        }

        $(document).on('click', '#atcBtnProponi', function() {
            if (!booking) return;
            proposeSelectedIds = [];
            proposeDateFrom = getMonday(new Date());
            updateProposeCount();
            loadProposeSlots();
            $('#atcProposeModal').modal('show');
        });

        $(document).on('click', '#atcProposePrev', function() {
            proposeDateFrom = new Date(proposeDateFrom);
            proposeDateFrom.setDate(proposeDateFrom.getDate() - 14);
            loadProposeSlots();
        });

        $(document).on('click', '#atcProposeNext', function() {
            proposeDateFrom = new Date(proposeDateFrom);
            proposeDateFrom.setDate(proposeDateFrom.getDate() + 14);
            loadProposeSlots();
        });

        $(document).on('click', '#atcProposeSlotList .atcSlotBtn:not(.current)', function() {
            var id = parseInt($(this).data('slot-id'), 10);
            var idx = proposeSelectedIds.indexOf(id);
            if (idx > -1) {
                proposeSelectedIds.splice(idx, 1);
                $(this).removeClass('selected');
            } else if (proposeSelectedIds.length < 3) {
                proposeSelectedIds.push(id);
                $(this).addClass('selected');
            }
            updateProposeCount();
        });

        $(document).on('click', '#atcProposeSave', function() {
            if (!proposeSelectedIds.length || !booking) return;
            var $btn = $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Salvataggio...');
            $.ajax({
                url: 'index.php',
                method: 'POST',
                data: {module: 'ATCAgenda', view: 'BookingAction',
                       op: 'propose', ticket_id: ticketId, 'slot_ids[]': proposeSelectedIds},
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.success) {
                        $('#atcProposeModal').modal('hide');
                        $('#atcAptmBody').prepend(
                            '<div class="alert alert-success" style="padding:6px 10px;font-size:12px;margin-bottom:8px;">' +
                            '<i class="fa fa-check"></i> ' + escHtml(resp.message || 'Slot proposti salvati.') + '</div>'
                        );
                        setTimeout(function() { $('#atcAptmBody .alert').fadeOut(400, function() { $(this).remove(); }); }, 4000);
                    } else {
                        alert('Errore: ' + (resp && resp.error ? resp.error : 'Operazione fallita'));
                    }
                    $btn.prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Proponi al cittadino');
                },
                error: function() {
                    alert('Errore di rete. Riprovare.');
                    $btn.prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Proponi al cittadino');
                }
            });
        });

        // ── Cancel booking ────────────────────────────────────────────────────
        $(document).on('click', '#atcBtnAnnulla', function() {
            $('#atcCancelModal').modal('show');
        });

        $(document).on('click', '#atcCancelConfirm', function() {
            if (!booking) return;
            var $btn = $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Annullamento...');
            $.ajax({
                url: 'index.php',
                method: 'POST',
                data: {module: 'ATCAgenda', view: 'BookingAction',
                       op: 'cancel', booking_id: booking.id, ticket_id: ticketId},
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.success) {
                        $('#atcCancelModal').modal('hide');
                        booking = null;
                        $('#atcAptmActions').hide();
                        $('#atcAptmBody').html(
                            '<div class="alert alert-warning" style="padding:6px 10px;font-size:12px;margin:6px 0;">' +
                            '<i class="fa fa-info-circle"></i> Appuntamento annullato.</div>'
                        );
                    } else {
                        alert('Errore: ' + (resp && resp.error ? resp.error : 'Operazione fallita'));
                        $btn.prop('disabled', false).html('<i class="fa fa-times"></i> Sì, annulla appuntamento');
                    }
                },
                error: function() {
                    alert('Errore di rete. Riprovare.');
                    $btn.prop('disabled', false).html('<i class="fa fa-times"></i> Sì, annulla appuntamento');
                }
            });
        });

        // ── Book new appointment ──────────────────────────────────────────────
        var bookDateFrom, bookSelectedSlotId = null, bookResourcesCache = null;

        $(document).on('click', '#atcBtnPrenota', function() {
            bookSelectedSlotId = null;
            bookDateFrom = getMonday(new Date());
            $('#atcBookResource').val('');
            $('#atcBookSlotWrap').hide();
            $('#atcBookNoResource').show();
            $('#atcBookSave').prop('disabled', true);
            if (!bookResourcesCache) {
                $('#atcBookResource').prop('disabled', true).html('<option>Caricamento...</option>');
                $.ajax({
                    url: 'index.php',
                    method: 'GET',
                    data: {module: 'ATCAgenda', view: 'GetResources'},
                    dataType: 'json',
                    success: function(resp) {
                        bookResourcesCache = resp && resp.types ? resp.types : [];
                        populateBookResourceSelect();
                    },
                    error: function() {
                        $('#atcBookResource').prop('disabled', false).html('<option value="">Errore caricamento</option>');
                    }
                });
            } else {
                populateBookResourceSelect();
            }
            $('#atcBookModal').modal('show');
        });

        function populateBookResourceSelect() {
            var html = '<option value="">— seleziona —</option>';
            (bookResourcesCache || []).forEach(function(t) {
                html += '<optgroup label="' + escHtml(t.name) + '">';
                t.resources.forEach(function(r) {
                    html += '<option value="' + r.id + '">' + escHtml(r.name) + '</option>';
                });
                html += '</optgroup>';
            });
            $('#atcBookResource').prop('disabled', false).html(html);
        }

        $(document).on('change', '#atcBookResource', function() {
            var resourceId = parseInt($(this).val(), 10);
            bookSelectedSlotId = null;
            $('#atcBookSave').prop('disabled', true);
            if (!resourceId) {
                $('#atcBookSlotWrap').hide();
                $('#atcBookNoResource').show();
                return;
            }
            $('#atcBookNoResource').hide();
            $('#atcBookSlotWrap').show();
            bookDateFrom = getMonday(new Date());
            loadBookSlots(resourceId);
        });

        function loadBookSlots(resourceId) {
            resourceId = resourceId || parseInt($('#atcBookResource').val(), 10);
            if (!resourceId) return;
            var dateTo = new Date(bookDateFrom);
            dateTo.setDate(dateTo.getDate() + 13);
            $('#atcBookPeriodLabel').text(fmtPeriodLabel(bookDateFrom, dateTo));
            $('#atcBookSlotList').html('<div class="text-center" style="padding:20px;"><i class="fa fa-spinner fa-spin"></i></div>');
            $.ajax({
                url: 'index.php',
                method: 'GET',
                data: {module: 'ATCAgenda', view: 'GetBookingDetail', mode: 'slots',
                       resource_id: resourceId,
                       date_from: fmtDate(bookDateFrom), date_to: fmtDate(dateTo)},
                dataType: 'json',
                success: function(resp) {
                    $('#atcBookSlotList').html(buildSlotGrid(resp && resp.slots, null, null));
                }
            });
        }

        $(document).on('click', '#atcBookPrev', function() {
            bookDateFrom = new Date(bookDateFrom);
            bookDateFrom.setDate(bookDateFrom.getDate() - 14);
            bookSelectedSlotId = null;
            $('#atcBookSave').prop('disabled', true);
            loadBookSlots();
        });

        $(document).on('click', '#atcBookNext', function() {
            bookDateFrom = new Date(bookDateFrom);
            bookDateFrom.setDate(bookDateFrom.getDate() + 14);
            bookSelectedSlotId = null;
            $('#atcBookSave').prop('disabled', true);
            loadBookSlots();
        });

        $(document).on('click', '#atcBookSlotList .atcSlotBtn', function() {
            $('#atcBookSlotList .atcSlotBtn').removeClass('selected');
            $(this).addClass('selected');
            bookSelectedSlotId = parseInt($(this).data('slot-id'), 10);
            $('#atcBookSave').prop('disabled', false);
        });

        $(document).on('click', '#atcBookSave', function() {
            if (!bookSelectedSlotId) return;
            var $btn = $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Prenotazione...');
            $.ajax({
                url: 'index.php',
                method: 'POST',
                data: {module: 'ATCAgenda', view: 'BookSlot',
                       slot_id: bookSelectedSlotId, ticket_id: ticketId},
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.success) {
                        $('#atcBookModal').modal('hide');
                        loadAptmData();
                    } else {
                        alert('Errore: ' + (resp && resp.error ? resp.error : 'Operazione fallita'));
                        $btn.prop('disabled', false).html('<i class="fa fa-check"></i> Conferma prenotazione');
                    }
                },
                error: function() {
                    alert('Errore di rete. Riprovare.');
                    $btn.prop('disabled', false).html('<i class="fa fa-check"></i> Conferma prenotazione');
                }
            });
        });

        // ── Init ──────────────────────────────────────────────────────────────
        $(document).ready(function() {
            if ($('#atcAptmWidget').length) {
                ticketId = parseInt($('#atcAptmWidget').data('ticket-id'), 10);
                loadAptmData();
            }
        });

    })(jQuery);
    <?php echo '</script'; ?>
>
    
    <style>
    .atcPanel-label{font-size:11px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px}
    .atcCommsScrollable{max-height:180px;overflow-y:auto;overflow-x:hidden}
    .atcCommsScrollable::-webkit-scrollbar{width:4px}
    .atcCommsScrollable::-webkit-scrollbar-thumb{background:#ccc;border-radius:2px}
    .atcComm-item{display:flex;gap:8px;padding:6px 2px;border-bottom:1px solid #f0f0f0}
    .atcComm-item:last-child{border-bottom:none}
    .atcComm-icon{flex-shrink:0;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;color:#fff}
    .atcComm-icon.confirmed{background:#28a745}
    .atcComm-icon.modified{background:#fd7e14}
    .atcComm-icon.cancelled{background:#dc3545}
    .atcComm-icon.proposal{background:#007bff}
    .atcComm-icon.accepted{background:#20c997}
    .atcComm-icon.rejected{background:#6c757d}
    .atcComm-body{flex:1;min-width:0}
    .atcComm-meta{font-size:10px;color:#888;margin-top:2px}
    .atcComm-title{font-size:12px;font-weight:600;color:#333}
    .atcComm-detail{font-size:11px;color:#555;margin-top:2px}
    .atcComm-badge{display:inline-block;font-size:10px;padding:1px 6px;border-radius:10px;font-weight:600}
    .atcComm-badge.pending{background:#fff3cd;color:#856404;border:1px solid #ffc107}
    .atcComm-badge.done{background:#d1e7dd;color:#0a3622;border:1px solid #badbcc}
    </style>
    
    <?php echo '<script'; ?>
>
    (function($) {
        var COMM_CONFIG = {
            appointment_confirmed : {cls:'confirmed', icon:'fa-check',        label:'Appuntamento confermato'},
            appointment_modified  : {cls:'modified',  icon:'fa-pencil',       label:'Appuntamento modificato'},
            appointment_cancelled : {cls:'cancelled', icon:'fa-times',        label:'Appuntamento annullato'},
            slot_proposal         : {cls:'proposal',  icon:'fa-calendar-o',   label:'Slot alternativi proposti'},
            slot_accepted         : {cls:'accepted',  icon:'fa-thumbs-up',    label:'Slot accettato dal cittadino'},
            slot_rejected         : {cls:'rejected',  icon:'fa-thumbs-down',  label:'Slot rifiutato dal cittadino'}
        };

        function escHtml(s) { return $('<div>').text(String(s || '')).html(); }

        function fmtDatetime(dtStr) {
            if (!dtStr) return '';
            try {
                var d = new Date(dtStr.replace(' ', 'T'));
                return d.toLocaleDateString('it-IT') + ' ' +
                       String(d.getHours()).padStart(2,'0') + ':' +
                       String(d.getMinutes()).padStart(2,'0');
            } catch(e) { return dtStr; }
        }

        function byLabel(c) { return c && c['created_by'] === 'cliente' ? 'Cittadino' : 'Operatore'; }

        function renderComm(c) {
            var cfg  = COMM_CONFIG[c.type] || {cls:'proposal', icon:'fa-info', label:c.type};
            var p    = c.payload || {};
            var meta = fmtDatetime(c.created_at) + ' &bull; ' + byLabel(c);
            var detail = '';

            if (c.type === 'appointment_confirmed' || c.type === 'slot_accepted') {
                detail = escHtml(p.resource_name || '') +
                    (p.date_label ? ' &mdash; ' + escHtml(p.date_label) : '') +
                    (p.time_from  ? ' ' + escHtml(p.time_from) + (p.time_to ? '&ndash;' + escHtml(p.time_to) : '') : '');
            } else if (c.type === 'appointment_modified') {
                detail = escHtml(p.resource_name || '') + '<br>' +
                    '<span style="text-decoration:line-through;color:#999;">' +
                    escHtml(p.old_date_label || '') + ' ' + escHtml(p.old_time_from || '') + '</span>' +
                    ' &rarr; ' + escHtml(p.new_date_label || '') + ' ' + escHtml(p.new_time_from || '');
            } else if (c.type === 'slot_proposal') {
                var slots = p.slots || [];
                var pending = !c.action_taken_at;
                detail = slots.map(function(s) {
                    return '&bull; ' + escHtml(s.resource_name || '') + ' &mdash; ' +
                           escHtml(s.date_label || '') + ' ' + escHtml(s.time_from || '') +
                           '&ndash;' + escHtml(s.time_to || '');
                }).join('<br>');
                var badgeLabel = c.action_label ||
                                 (pending ? 'In attesa di risposta' : 'Gestita');
                detail += '<br><span class="atcComm-badge ' + (pending ? 'pending' : 'done') + '">' +
                          escHtml(badgeLabel) + '</span>';
            }

            return '<div class="atcComm-item">' +
                '<div class="atcComm-icon ' + cfg.cls + '"><i class="fa ' + cfg.icon + '"></i></div>' +
                '<div class="atcComm-body">' +
                    '<div class="atcComm-title">' + escHtml(cfg.label) + '</div>' +
                    (detail ? '<div class="atcComm-detail">' + detail + '</div>' : '') +
                    '<div class="atcComm-meta">' + meta + '</div>' +
                '</div>' +
            '</div>';
        }

        function loadComms() {
            var ticketId = parseInt($('#atcCommsWidget').data('ticket-id'), 10);
            if (!ticketId) return;
            $.ajax({
                url: 'index.php',
                method: 'GET',
                data: {module: 'ATCAgenda', view: 'GetCommunications', record: ticketId},
                dataType: 'json',
                success: function(resp) {
                    if (!resp || !resp.success) {
                        $('#atcCommsBody').html('<p class="text-muted" style="padding:5px 0;font-size:12px;">Errore caricamento.</p>');
                        return;
                    }
                    var comms = resp.communications || [];
                    if (!comms.length) {
                        $('#atcCommsBody').html('<p class="text-muted" style="padding:5px 0;font-size:12px;">Nessuna comunicazione.</p>');
                        return;
                    }
                    var html = comms.map(renderComm).join('');
                    $('#atcCommsBody').html(html);
                },
                error: function() {
                    $('#atcCommsBody').html('<p class="text-muted" style="padding:5px 0;font-size:12px;">Errore di rete.</p>');
                }
            });
        }

        $(document).ready(function() {
            if ($('#atcCommsWidget').length) {
                loadComms();
            }
        });

        // Ricarica comunicazioni dopo ogni azione sull'appuntamento
        $(document).ajaxSuccess(function(e, xhr, settings) {
            var url = settings.url || '';
            var data = settings.data || '';
            if ((url.indexOf('BookingAction') > -1 || url.indexOf('BookSlot') > -1) &&
                String(data).indexOf('module=ATCAgenda') > -1) {
                setTimeout(loadComms, 600);
            }
        });
    })(jQuery);
    <?php echo '</script'; ?>
>
    <div id="atcCommsWidget" data-ticket-id="<?php echo $_smarty_tpl->tpl_vars['RECORD']->value->getId();?>
"style="border:1px solid #ddd;border-radius:4px;background:#fff;margin-bottom:15px;"><div style="padding:8px 14px;background:#f5f5f5;border-bottom:1px solid #ddd;border-radius:4px 4px 0 0;"><h4 style="margin:0;font-size:13px;font-weight:600;color:#333;"><i class="fa fa-envelope" style="margin-right:6px;color:#777;"></i>Comunicazioni</h4></div><div style="padding:8px 12px 10px;"><div id="atcCommsBody" class="atcCommsScrollable"><div class="text-center" style="padding:10px 0;"><i class="fa fa-spinner fa-spin"></i> Caricamento...</div></div></div></div><?php }
if ($_smarty_tpl->tpl_vars['DOCUMENT_WIDGET_MODEL']->value) {?><div class="summaryWidgetContainer"><div class="widgetContainer_documents" data-url="<?php echo $_smarty_tpl->tpl_vars['DOCUMENT_WIDGET_MODEL']->value->getUrl();?>
" data-name="<?php echo $_smarty_tpl->tpl_vars['DOCUMENT_WIDGET_MODEL']->value->getLabel();?>
"><div class="widget_header clearfix"><input type="hidden" name="relatedModule" value="<?php echo $_smarty_tpl->tpl_vars['DOCUMENT_WIDGET_MODEL']->value->get('linkName');?>
" /><span class="toggleButton pull-left"><i class="fa fa-angle-down"></i>&nbsp;&nbsp;</span><h4 class="display-inline-block pull-left"><?php echo vtranslate($_smarty_tpl->tpl_vars['DOCUMENT_WIDGET_MODEL']->value->getLabel(),$_smarty_tpl->tpl_vars['MODULE_NAME']->value);?>
</h4><?php if ($_smarty_tpl->tpl_vars['DOCUMENT_WIDGET_MODEL']->value->get('action')) {
$_smarty_tpl->_assignInScope('PARENT_ID', $_smarty_tpl->tpl_vars['RECORD']->value->getId());?><div class="pull-right"><div class="dropdown"><button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown"><span class="fa fa-plus" title="<?php echo vtranslate('LBL_NEW_DOCUMENT',$_smarty_tpl->tpl_vars['MODULE_NAME']->value);?>
"></span>&nbsp;<?php echo vtranslate('LBL_NEW_DOCUMENT','Documents');?>
&nbsp; <span class="caret"></span></button><ul class="dropdown-menu"><li class="dropdown-header"><i class="fa fa-upload"></i> <?php echo vtranslate('LBL_FILE_UPLOAD','Documents');?>
</li><li id="VtigerAction"><a href="javascript:Documents_Index_Js.uploadTo('Vtiger',<?php echo $_smarty_tpl->tpl_vars['PARENT_ID']->value;?>
,'<?php echo $_smarty_tpl->tpl_vars['MODULE_NAME']->value;?>
')"><img style="  margin-top: -3px;margin-right: 4%;" title="Vtiger" alt="Vtiger" src="layouts/v7/skins//images/Vtiger.png"><?php ob_start();
echo vtranslate('LBL_VTIGER','Documents');
$_prefixVariable1 = ob_get_clean();
echo vtranslate('LBL_TO_SERVICE','Documents',$_prefixVariable1);?>
</a></li><li role="separator" class="divider"></li><li class="dropdown-header"><i class="fa fa-link"></i> <?php echo vtranslate('LBL_LINK_EXTERNAL_DOCUMENT','Documents');?>
</li><li id="shareDocument"><a href="javascript:Documents_Index_Js.createDocument('E',<?php echo $_smarty_tpl->tpl_vars['PARENT_ID']->value;?>
,'<?php echo $_smarty_tpl->tpl_vars['MODULE_NAME']->value;?>
')">&nbsp;<i class="fa fa-external-link"></i>&nbsp;&nbsp; <?php ob_start();
echo vtranslate('LBL_FILE_URL','Documents');
$_prefixVariable2 = ob_get_clean();
echo vtranslate('LBL_FROM_SERVICE','Documents',$_prefixVariable2);?>
</a></li><li role="separator" class="divider"></li><li id="createDocument"><a href="javascript:Documents_Index_Js.createDocument('W',<?php echo $_smarty_tpl->tpl_vars['PARENT_ID']->value;?>
,'<?php echo $_smarty_tpl->tpl_vars['MODULE_NAME']->value;?>
')"><i class="fa fa-file-text"></i> <?php ob_start();
echo vtranslate('SINGLE_Documents','Documents');
$_prefixVariable3 = ob_get_clean();
echo vtranslate('LBL_CREATE_NEW','Documents',$_prefixVariable3);?>
</a></li></ul></div></div><?php }?></div><div class="widget_contents"></div></div></div><?php }?></div><div class="middle-block col-lg-7"><div id="relatedActivities"><?php echo $_smarty_tpl->tpl_vars['RELATED_ACTIVITIES']->value;?>
</div><?php if ($_smarty_tpl->tpl_vars['COMMENTS_WIDGET_MODEL']->value) {?><div class="summaryWidgetContainer"><div class="widgetContainer_comments" data-url="<?php echo $_smarty_tpl->tpl_vars['COMMENTS_WIDGET_MODEL']->value->getUrl();?>
" data-name="<?php echo $_smarty_tpl->tpl_vars['COMMENTS_WIDGET_MODEL']->value->getLabel();?>
"><div class="widget_header"><input type="hidden" name="relatedModule" value="<?php echo $_smarty_tpl->tpl_vars['COMMENTS_WIDGET_MODEL']->value->get('linkName');?>
" /><h4 class="display-inline-block"><?php echo vtranslate($_smarty_tpl->tpl_vars['COMMENTS_WIDGET_MODEL']->value->getLabel(),$_smarty_tpl->tpl_vars['MODULE_NAME']->value);?>
</h4></div><div class="widget_contents"></div></div></div><?php }?></div><?php }
}
