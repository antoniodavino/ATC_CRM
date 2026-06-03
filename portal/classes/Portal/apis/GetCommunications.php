<?php
class Portal_GetCommunications_API extends Portal_Default_API {

    // requireLogin() = true (default)

    public function process(Portal_Request $request) {
        $response = new Portal_Response();
        try {
            return $this->doGet($request, $response);
        } catch (\Throwable $e) {
            $response->setResult(['success' => false, 'error' => $e->getMessage(), 'communications' => []]);
            return $response;
        }
    }

    private function doGet(Portal_Request $request, Portal_Response $response) {
        $ticketWsId  = trim((string)$request->get('ticket_id'));
        $parts       = explode('x', $ticketWsId);
        $ticketCrmId = (count($parts) === 2 && (int)$parts[1] > 0) ? (int)$parts[1] : (int)$ticketWsId;

        if ($ticketCrmId <= 0) {
            $response->setResult(['success' => false, 'communications' => []]);
            return $response;
        }

        $conn  = self::openDb();
        $comms = [];

        $stmt = $conn->prepare(
            "SELECT id, ticket_id, type, payload, created_by, created_at, action_taken_at
             FROM atc_ticket_communications
             WHERE ticket_id = ?
             ORDER BY created_at ASC
             LIMIT 100"
        );
        $stmt->bind_param('i', $ticketCrmId);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $row['payload'] = json_decode($row['payload'], true) ?: [];
            $comms[] = $row;
        }
        $stmt->close();

        // Arricchisce slot_proposal: converte array di ID in oggetti con dettagli
        foreach ($comms as &$row) {
            if ($row['type'] !== 'slot_proposal') continue;
            $rawSlots = $row['payload']['slots'] ?? [];
            if (empty($rawSlots)) continue;

            $enriched = [];
            foreach ($rawSlots as $entry) {
                $slotId = is_array($entry) ? (int)($entry['slot_id'] ?? 0) : (int)$entry;
                if ($slotId <= 0) continue;
                $s2 = $conn->prepare(
                    "SELECT s.slot_start, s.slot_end, r.name AS resource_name
                     FROM atc_agenda_slots s
                     INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
                     WHERE s.id = ?"
                );
                $s2->bind_param('i', $slotId);
                $s2->execute();
                $sr = $s2->get_result()->fetch_assoc();
                $s2->close();
                if ($sr) {
                    $dt    = new DateTime($sr['slot_start']);
                    $dtEnd = new DateTime($sr['slot_end']);
                    $enriched[] = [
                        'slot_id'       => $slotId,
                        'resource_name' => $sr['resource_name'],
                        'date_label'    => $dt->format('d/m/Y'),
                        'time_from'     => $dt->format('H:i'),
                        'time_to'       => $dtEnd->format('H:i'),
                    ];
                }
            }
            $row['payload']['slots'] = $enriched;
        }
        unset($row);

        $conn->close();

        $response->setResult(['success' => true, 'communications' => $comms]);
        return $response;
    }
}
