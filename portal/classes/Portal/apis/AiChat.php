<?php
class Portal_AiChat_API extends Portal_Default_API {
    public function requireLogin() { return true; }

    public function process(Portal_Request $request) {
        set_time_limit(180);
        $response = new Portal_Response();

        $message = trim((string) $request->get('message'));
        $history = $request->get('history') ?: [];

        if (!$message) {
            $response->setError(400, 'Message required');
            return $response;
        }

        // ── 1. DATI UTENTE (PHP = strumento dati) ────────────────────────────
        $wsContactId = Portal_Session::get('contact_id');
        $parts       = explode('x', (string) $wsContactId);
        $contactId   = (count($parts) === 2 && (int)$parts[1] > 0) ? (int)$parts[1] : (int)$wsContactId;

        $userName    = 'Cittadino';
        $ticketLines = [];
        $apptLines   = [];

        try {
            $conn = self::openDb();

            $st = $conn->prepare("SELECT firstname, lastname FROM vtiger_contactdetails WHERE contactid = ?");
            if ($st) {
                $st->bind_param('i', $contactId);
                $st->execute();
                $row = $st->get_result()->fetch_assoc();
                $st->close();
                if ($row) $userName = trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? '')) ?: 'Cittadino';
            }

            $st2 = $conn->prepare(
                "SELECT t.ticket_no, t.title, t.status, c.modifiedtime
                 FROM vtiger_troubletickets t
                 INNER JOIN vtiger_crmentity c ON c.crmid = t.ticketid AND c.deleted = 0
                 WHERE t.contact_id = ?
                 ORDER BY t.ticketid DESC LIMIT 50"
            );
            if ($st2) {
                $st2->bind_param('i', $contactId);
                $st2->execute();
                $res = $st2->get_result();
                while ($row = $res->fetch_assoc()) {
                    $title  = trim($row['title'] ?? '');
                    $extra  = '';
                    if ($row['status'] === 'Chiuso' && !empty($row['modifiedtime'])) {
                        $extra = ', chiusa il ' . date('d/m/Y', strtotime($row['modifiedtime']));
                    }
                    $ticketLines[] = $row['ticket_no'] . ($title ? ': ' . $title : '') . ' [' . $row['status'] . $extra . ']';
                }
                $st2->close();
            }

            $st3 = $conn->prepare(
                "SELECT r.name AS risorsa, s.slot_start, s.slot_end, t.ticket_no
                 FROM atc_agenda_bookings b
                 INNER JOIN atc_agenda_slots     s ON s.id = b.slot_id
                 INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
                 INNER JOIN vtiger_troubletickets t ON t.ticketid = b.entity_id AND b.entity_type = 'HelpDesk'
                 WHERE t.contact_id = ? AND b.status != 'cancelled' AND s.slot_start >= NOW()
                 ORDER BY s.slot_start ASC LIMIT 10"
            );
            if ($st3) {
                $st3->bind_param('i', $contactId);
                $st3->execute();
                $res3 = $st3->get_result();
                while ($row = $res3->fetch_assoc()) {
                    $dt    = new DateTime($row['slot_start']);
                    $dtEnd = new DateTime($row['slot_end']);
                    $apptLines[] = $row['risorsa'] . ' — ' . $dt->format('d/m/Y') . ' ' . $dt->format('H:i') . '-' . $dtEnd->format('H:i') . ' (pratica ' . $row['ticket_no'] . ')';
                }
                $st3->close();
            }

            $conn->close();
        } catch (Exception $e) {
            error_log('AiChat DB: ' . $e->getMessage());
        }

        // ── CONFIG SERVIZI (disponibile per tool layer e LLM) ────────────────
        $portalConfig = [];
        try { $portalConfig = self::getPortalConfig(); } catch (Exception $e) { error_log('AiChat config: ' . $e->getMessage()); }
        $portal   = isset($portalConfig['portal']) ? $portalConfig['portal'] : $portalConfig;
        $enteName = $portal['ente_info']['nome'] ?? 'il Comune';

        $serviceLabels = [];
        $serviceIdMap  = [];
        foreach ($portal['services'] ?? [] as $s) {
            if (!empty($s['active'])) {
                $label           = $s['title'] ?? $s['id'];
                $serviceLabels[] = '- ' . $label . ' (id: ' . $s['id'] . ')';
                $serviceIdMap[]  = $s['id'] . ' = ' . $label;
            }
        }

        // ── 2. TOOL LAYER — risposte dirette PHP senza LLM ───────────────────
        if (is_string($history)) $history = json_decode($history, true) ?: [];
        $msgL = mb_strtolower($message);

        // Servizio suggerito: prima da sessione (affidabile), poi da history (fallback)
        $sessionKey         = 'ai_svc_' . $contactId;
        $suggestedServiceId = Portal_Session::get($sessionKey) ?: null;

        if (!$suggestedServiceId && !empty($serviceIdMap)) {
            foreach (array_reverse((array)$history) as $h) {
                if (!isset($h['role'], $h['content']) || $h['role'] !== 'assistant') continue;
                $botContent = (string)$h['content'];
                foreach ($serviceIdMap as $entry) {
                    $parts  = array_pad(explode(' = ', $entry, 2), 2, '');
                    $sid    = trim($parts[0]);
                    $slabel = trim($parts[1]);
                    if ($sid && (stripos($botContent, $sid) !== false || ($slabel && stripos($botContent, $slabel) !== false))) {
                        $suggestedServiceId = $sid;
                        break 2;
                    }
                }
            }
        }

        // Risposta affermativa esplicita (frase corta o singola parola)
        $isConfirm = preg_match('/^\s*(sì|si|ok|procedi|voglio farlo|avvialo?|aprilo?|certo|esatto|giusto|dai|andiamo)\s*[!.,]?\s*$/iu', $message)
                  || preg_match('/^\s*(si|sì)\s+(procedi|ok|dai|bene|certo|ottimo|perfetto)\s*[!.,]?\s*$/iu', $message);

        // Risposta affermativa contestuale: c'è un servizio in history + tono positivo senza negazioni
        $isContextConfirm = $suggestedServiceId !== null
            && preg_match('/\b(sì|si|ok|certo|grazie|fantastico|perfetto|ottimo|vorrei|voglio|apri|avvia|procedi|dai|benissimo|assolutamente|esatto|giusto|sarebbe|desidero)\b/iu', $message)
            && !preg_match('/\b(no|non|negat|invece|aspett|ferma|cancel)\b/iu', $message);

        // Richiesta diretta di aprire il servizio
        $isOpenReq = preg_match('/\b(avvia|apri|lancia)\s+(il\s+)?(servizio|pratica)\b/i', $message)
                  || preg_match('/\bmi\s+avvii\b/i', $message);

        if (($isConfirm || $isContextConfirm || $isOpenReq) && $suggestedServiceId) {
            Portal_Session::set($sessionKey, '');
            $response->setResult([
                'reply'  => 'Perfetto, apro il servizio per te.',
                'action' => ['type' => 'open_service', 'serviceId' => $suggestedServiceId],
            ]);
            return $response;
        }

        // Capacità assistente — cosa sai fare / aiuto
        if (preg_match('/\b(cosa\s+(sai|puoi|riesci)\s+(fare|aiutarmi)|come\s+(funzioni|posso\s+usarti)|aiuto|help|cosa\s+offri)\b/i', $msgL)) {
            $caps = implode(', ', array_map(fn($e) => explode(' = ', $e, 2)[1] ?? '', $serviceIdMap));
            $reply = 'Posso aiutarti con le tue pratiche, gli appuntamenti e i servizi online del Comune.'
                   . ($caps ? ' Servizi disponibili: ' . $caps . '.' : '')
                   . ' Descrivimi cosa ti serve e ti indirizzo.';
            $response->setResult(['reply' => $reply, 'action' => null]);
            return $response;
        }

        // Saluti informali multi-parola (es. "ciao ciccio", "ciao a tutti")
        if (preg_match('/^\s*(ciao|salve|hey|ehilà|buongiorno|buonasera)\b.{0,20}$/iu', $message)) {
            $response->setResult(['reply' => 'Ciao! Come posso aiutarti oggi?', 'action' => null]);
            return $response;
        }

        // Cortesie — saluti, ringraziamenti, conferme generiche senza contesto servizio
        if (preg_match('/^\s*(sì|si|ok|ciao|salve|buongiorno|buonasera|buonanotte|grazie|grazie mille|ok grazie|perfetto|ottimo|bene|capito|va bene|prego)\s*[!.,]?\s*$/iu', $message)) {
            $courtesyMap = [
                'sì'          => 'Certo! Come posso aiutarti?',
                'si'          => 'Certo! Come posso aiutarti?',
                'ok'          => 'Capito! Sono qui se hai bisogno di altro.',
                'ciao'        => 'Ciao! Come posso aiutarti oggi?',
                'salve'       => 'Salve! Come posso aiutarti?',
                'buongiorno'  => 'Buongiorno! In cosa posso esserti utile?',
                'buonasera'   => 'Buonasera! In cosa posso aiutarti?',
                'buonanotte'  => 'Buonanotte! A presto.',
                'grazie'      => 'Prego! Posso aiutarti con qualcos\'altro?',
                'grazie mille'=> 'Di niente! Sono qui se hai bisogno.',
                'ok grazie'   => 'Prego! Resto a disposizione.',
                'perfetto'    => 'Ottimo! Fammi sapere se hai bisogno di altro.',
                'ottimo'      => 'Prego! C\'è altro che posso fare per te?',
                'bene'        => 'Bene! Sono qui se hai altre domande.',
                'capito'      => 'Perfetto! Posso aiutarti con qualcos\'altro?',
                'va bene'     => 'Ottimo! Posso aiutarti con qualcos\'altro?',
                'prego'       => 'Di niente! Sono qui se hai bisogno.',
            ];
            $key = mb_strtolower(trim(preg_replace('/[!.,]/', '', $message)));
            $reply = $courtesyMap[$key] ?? 'Prego! Posso aiutarti con qualcos\'altro?';
            $response->setResult(['reply' => $reply, 'action' => null]);
            return $response;
        }

        // Dettaglio pratica specifica (es. "TT17", "dettaglio TT5")
        if (preg_match('/\b(TT\d+)\b/i', $message, $ttm)) {
            $ttNo = strtoupper($ttm[1]);
            $found = null;
            foreach ($ticketLines as $line) {
                if (stripos($line, $ttNo . ':') === 0 || stripos($line, $ttNo . ' ') === 0) { $found = $line; break; }
            }
            $reply = $found ? 'Pratica ' . $found : 'Non trovo la pratica ' . $ttNo . ' tra le tue.';
            $response->setResult(['reply' => $reply, 'action' => null]);
            return $response;
        }

        // Lista pratiche filtrata per stato
        if (preg_match('/\b(aperte?|chius|annull|lavoraz|attesa)\w*/i', $msgL, $sm) && preg_match('/pratich/i', $msgL)) {
            $kw = strtolower($sm[0]);
            $map = ['apert' => 'Aperto', 'chius' => 'Chiuso', 'annull' => 'Annullato', 'lavoraz' => 'In lavorazione', 'attesa' => 'In attesa'];
            $filter = null;
            foreach ($map as $k => $v) { if (strpos($kw, $k) !== false) { $filter = $v; break; } }
            $filtered = $filter ? array_filter($ticketLines, fn($l) => stripos($l, '[' . $filter) !== false) : $ticketLines;
            $adjMap = ['Aperto' => 'aperte', 'Chiuso' => 'chiuse', 'Annullato' => 'annullate', 'In lavorazione' => 'in lavorazione', 'In attesa' => 'in attesa di risposta'];
            $adj = $filter ? ($adjMap[$filter] ?? strtolower($filter)) : '';
            $reply = $filtered
                ? 'Ecco le tue pratiche ' . ($adj ? $adj . ':' : ':') . "\n• " . implode("\n• ", array_values($filtered))
                : 'Non hai pratiche con questo stato.';
            $response->setResult(['reply' => $reply, 'action' => null]);
            return $response;
        }

        // Lista pratiche generica
        if (preg_match('/pratich/i', $msgL) && preg_match('/\b(lista|elenco|elenca|mostr|quali|le mie|i miei|quante|dimm)/i', $msgL)) {
            $reply = $ticketLines
                ? 'Ecco le tue pratiche (' . count($ticketLines) . ' totali):' . "\n• " . implode("\n• ", $ticketLines)
                : 'Non hai pratiche attive al momento.';
            $response->setResult(['reply' => $reply, 'action' => null]);
            return $response;
        }

        // Lista appuntamenti (consultazione)
        if (preg_match('/appuntament/i', $msgL) && !preg_match('/\b(prenot|voglio|vorrei|fissa|nuovo)\b/i', $msgL)) {
            $reply = $apptLines ? '• ' . implode("\n• ", $apptLines) : 'Non hai appuntamenti futuri prenotati.';
            $response->setResult(['reply' => $reply, 'action' => null]);
            return $response;
        }

        // Prenotazione appuntamento
        if (preg_match('/\b(prenot|voglio\s+prenotar|vorrei\s+prenotar)\w*/i', $msgL) ||
            (preg_match('/appuntament/i', $msgL) && preg_match('/\b(voglio|vorrei|fissa|nuovo)\b/i', $msgL))) {
            $response->setResult([
                'reply'  => 'Certo, ti apro il calendario per la prenotazione.',
                'action' => ['type' => 'open_appointment'],
            ]);
            return $response;
        }

        // ── 3. LLM — linguaggio naturale, identificazione servizi, conferme ──
        $sp = self::buildSystemPrompt([
            '{{ENTE_NOME}}' => $enteName,
            '{{USER_NAME}}' => $userName,
            '{{SERVIZI}}'   => $serviceLabels ? implode("\n", $serviceLabels) : 'Nessun servizio disponibile.',
        ]);

        $messages = [['role' => 'system', 'content' => $sp]];
        foreach (array_slice((array)$history, -6) as $h) {
            if (isset($h['role'], $h['content'])) {
                $messages[] = ['role' => $h['role'], 'content' => mb_substr((string)$h['content'], 0, 300)];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        $payload = json_encode([
            'model'    => 'llama3.2:3b',
            'messages' => $messages,
            'stream'   => false,
            'options'  => ['temperature' => 0.1, 'num_ctx' => 1024, 'num_predict' => 120],
        ]);

        $ch = curl_init('http://127.0.0.1:11434/api/chat');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT        => 120,
            CURLOPT_CONNECTTIMEOUT => 10,
        ]);
        $raw      = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if (!$raw || $httpCode !== 200) {
            $response->setError(503, 'Assistente non disponibile.');
            return $response;
        }

        $data  = json_decode($raw, true);
        $reply = isset($data['message']['content']) ? trim($data['message']['content']) : '';

        // ── 4. PARSING APRI/PRENOTA → ACTION JSON ────────────────────────────
        $action = null;
        if (preg_match('/^APRI:\s*(\w+)/mi', $reply, $m)) {
            $action = ['type' => 'open_service', 'serviceId' => trim($m[1])];
        } elseif (preg_match('/^PRENOTA$/mi', $reply)) {
            $action = ['type' => 'open_appointment'];
        }

        // Rimuove i marker dal testo visualizzato
        $reply = trim(preg_replace('/^(APRI:\w+|PRENOTA)\s*/mi', '', $reply));

        // Memorizza in sessione il servizio citato dal LLM (per conferma al prossimo giro)
        $replyServiceId = null;
        foreach ($serviceIdMap as $entry) {
            $parts  = array_pad(explode(' = ', $entry, 2), 2, '');
            $sid    = trim($parts[0]);
            $slabel = trim($parts[1]);
            if ($sid && (stripos($reply, $sid) !== false || ($slabel && stripos($reply, $slabel) !== false))) {
                $replyServiceId = $sid;
                break;
            }
        }
        Portal_Session::set($sessionKey, $replyServiceId ?: '');

        $response->setResult(['reply' => $reply, 'action' => $action]);
        return $response;
    }

    private static function buildSystemPrompt(array $replacements) {
        $file = __DIR__ . '/../../../ai_prompt.md';
        if (!file_exists($file)) return 'Sei un assistente comunale. Rispondi solo in italiano.';
        $tpl = file_get_contents($file);
        // Taglia intestazione e note
        $tpl = preg_replace('/^.*?(?=Sei l\'assistente)/s', '', $tpl);
        $tpl = preg_replace('/## NOTE PER IL PROMPT ENGINEER.*/s', '', $tpl);
        return trim(str_replace(array_keys($replacements), array_values($replacements), $tpl));
    }
}
