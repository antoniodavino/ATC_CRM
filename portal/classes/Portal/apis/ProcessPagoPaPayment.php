<?php
/**
 * ProcessPagoPaPayment — stub demo PagoPA
 *
 * POST params:
 *   ticket_id  : vtiger ticket ws_id (e.g. "13x42")
 *   importo    : float — importo da pagare
 *   causale    : string — causale pagamento
 *   action     : "init" | "confirm"
 *
 * Flusso demo:
 *   1. action=init   → genera IUV + codice avviso, salva sul ticket, restituisce checkout_url demo
 *   2. action=confirm → marca il ticket come pagato, salva data_pagamento
 *
 * Usa mysqli diretto (via self::openDb()) perché CustomerPortal SaveRecord
 * blocca i campi czrm_* non registrati in customerportal_fields (eccezione 1412).
 */
class Portal_ProcessPagoPaPayment_API extends Portal_Default_API {

    public function requireLogin() {
        return true;
    }

    public function process(Portal_Request $request) {
        $response = new Portal_Response();

        $action   = trim((string) $request->get('action'));
        $ticketId = trim((string) $request->get('ticket_id'));
        $importo  = (float)  $request->get('importo');
        $causale  = trim((string) $request->get('causale'));

        if (!$ticketId) {
            $response->setError(400, 'ticket_id mancante');
            return $response;
        }

        // ws_id → numeric crmid ("13x42" → 42)
        $parts    = explode('x', $ticketId);
        $crmid    = (count($parts) === 2 && (int)$parts[1] > 0) ? (int)$parts[1] : (int)$ticketId;
        if ($crmid <= 0) {
            $response->setError(400, 'ticket_id non valido');
            return $response;
        }

        try {
            $config    = self::getPortalConfig();
            $pagopaCfg = $config['portal']['pagopa'] ?? [];
        } catch (Exception $e) {
            $pagopaCfg = [];
        }

        $isDemoMode   = !empty($pagopaCfg['demo_mode']);
        $checkoutBase = $pagopaCfg['checkout_url'] ?? 'https://checkout.pagopa.it/pay';

        try {
            $conn = self::openDb();
        } catch (RuntimeException $e) {
            $response->setError(500, 'Connessione DB fallita: ' . $e->getMessage());
            return $response;
        }

        if ($action === 'init') {
            $iuv          = $this->_generateIuv();
            // pagoPA spec: codice avviso = aux_digit(1) + application_code(2) + IUV(15) = 18 chars
            $codiceAvviso = '3' . '00' . $iuv;
            $canale       = $isDemoMode ? 'PagoPA-demo' : 'PagoPA';
            $importoFmt   = number_format($importo, 2, '.', '');

            $stmt = $conn->prepare(
                'UPDATE vtiger_ticketcf
                    SET czrm_importo_pagamento = ?,
                        czrm_iuv               = ?,
                        czrm_codice_avviso     = ?,
                        czrm_stato_pagamento   = ?,
                        czrm_canale_pagamento  = ?
                  WHERE ticketid = ?'
            );
            if (!$stmt) {
                $response->setError(500, 'Prepare fallita: ' . $conn->error);
                return $response;
            }
            $stato = 'da_pagare';
            $stmt->bind_param('sssssi', $importoFmt, $iuv, $codiceAvviso, $stato, $canale, $crmid);
            $ok       = $stmt->execute();
            $affected = $stmt->affected_rows;
            $stmtErr  = $stmt->error;
            $stmt->close();

            if (!$ok || $affected < 0) {
                $response->setError(500, 'Impossibile aggiornare il ticket: ' . $stmtErr);
                return $response;
            }

            $checkoutUrl = $isDemoMode
                ? 'index.php?module=HelpDesk&api=ProcessPagoPaPayment&action=confirm'
                  . '&ticket_id=' . urlencode($ticketId)
                  . '&iuv=' . urlencode($iuv)
                : $checkoutBase . '?codiceAvviso=' . urlencode($codiceAvviso);

            $response->setResult([
                'success'       => true,
                'iuv'           => $iuv,
                'codice_avviso' => $codiceAvviso,
                'importo'       => $importo,
                'causale'       => $causale,
                'checkout_url'  => $checkoutUrl,
                'demo_mode'     => $isDemoMode,
            ]);
            return $response;
        }

        if ($action === 'confirm') {
            $iuv    = trim((string) $request->get('iuv'));
            $canale = $isDemoMode ? 'PagoPA-demo' : 'PagoPA';
            $now    = date('Y-m-d H:i:s');

            $stmt = $conn->prepare(
                'UPDATE vtiger_ticketcf
                    SET czrm_stato_pagamento  = ?,
                        czrm_data_pagamento   = ?,
                        czrm_canale_pagamento = ?
                  WHERE ticketid = ?'
            );
            if (!$stmt) {
                $response->setError(500, 'Prepare fallita: ' . $conn->error);
                return $response;
            }
            $stato = 'pagato';
            $stmt->bind_param('sssi', $stato, $now, $canale, $crmid);
            $ok       = $stmt->execute();
            $affected = $stmt->affected_rows;
            $stmtErr  = $stmt->error;
            $stmt->close();

            if (!$ok || $affected < 0) {
                $response->setError(500, 'Impossibile confermare il pagamento sul ticket: ' . $stmtErr);
                return $response;
            }

            $response->setResult([
                'success'     => true,
                'iuv'         => $iuv,
                'pagato_il'   => date('d/m/Y H:i'),
                'demo_mode'   => $isDemoMode,
            ]);
            return $response;
        }

        $response->setError(400, 'action non valida: usa init o confirm');
        return $response;
    }

    private function _generateIuv() {
        // pagoPA IUV = 15 numeric digits (fits VARCHAR(35), pairs with 3-char prefix → 18-char codice avviso)
        $ts  = str_pad((string)(time() % 100000), 5, '0', STR_PAD_LEFT);
        $rnd = str_pad((string)mt_rand(0, 9999999999), 10, '0', STR_PAD_LEFT);
        return $ts . $rnd; // 15 cifre
    }
}
