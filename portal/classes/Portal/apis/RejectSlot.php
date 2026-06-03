<?php
/**
 * Portal_RejectSlot_API
 *
 * Rifiuta una proposta di slot:
 *   - Segna action_taken_at sulla comunicazione slot_proposal
 *   - Aggiunge comunicazione slot_rejected
 *   - Aggiorna stato ticket a 'In attesa di risposta'
 *
 * POST index.php?module=ATCAgenda&api=RejectSlot
 *   ticket_id : webservice id (es. '17x123')
 *   comm_id   : ID riga atc_ticket_communications
 */
class Portal_RejectSlot_API extends Portal_Default_API {

    public function process(Portal_Request $request) {
        $response = new Portal_Response();
        try {
            return $this->doReject($request, $response);
        } catch (\Throwable $e) {
            $response->setResult(['success' => false, 'error' => $e->getMessage()]);
            return $response;
        }
    }

    private function doReject(Portal_Request $request, Portal_Response $response) {
        $ticketWsId  = trim((string)$request->get('ticket_id'));
        $commId      = (int)$request->get('comm_id');

        $parts       = explode('x', $ticketWsId);
        $ticketCrmId = (count($parts) === 2 && (int)$parts[1] > 0) ? (int)$parts[1] : (int)$ticketWsId;

        if ($ticketCrmId <= 0 || $commId <= 0) {
            return self::err($response, 'Parametri non validi');
        }

        $conn = self::openDb();

        // Verifica comunicazione
        $stmt = $conn->prepare(
            "SELECT id, action_taken_at FROM atc_ticket_communications
             WHERE id = ? AND ticket_id = ? AND type = 'slot_proposal'"
        );
        $stmt->bind_param('ii', $commId, $ticketCrmId);
        $stmt->execute();
        $commRow = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$commRow) {
            $conn->close();
            return self::err($response, 'Comunicazione non trovata');
        }
        if ($commRow['action_taken_at'] !== null) {
            $conn->close();
            return self::err($response, 'Proposta già gestita');
        }

        // Segna azione sulla comunicazione
        $stmt = $conn->prepare(
            "UPDATE atc_ticket_communications SET action_taken_at = NOW() WHERE id = ?"
        );
        $stmt->bind_param('i', $commId);
        $stmt->execute();
        $stmt->close();

        // Aggiunge comunicazione slot_rejected
        $stmt = $conn->prepare(
            "INSERT INTO atc_ticket_communications (ticket_id, type, payload, created_by, created_at)
             VALUES (?, 'slot_rejected', '{}', 'cliente', NOW())"
        );
        $stmt->bind_param('i', $ticketCrmId);
        $stmt->execute();
        $stmt->close();

        $conn->close();

        // Aggiorna stato ticket tramite CRM connector (non-fatale)
        try {
            Vtiger_Connector::getInstance()->saveRecord(
                'HelpDesk',
                ['ticketstatus' => 'In attesa di risposta'],
                $ticketWsId
            );
        } catch (\Throwable $e) {
            // non blocca la risposta
        }

        $response->setResult(['success' => true]);
        return $response;
    }
}
