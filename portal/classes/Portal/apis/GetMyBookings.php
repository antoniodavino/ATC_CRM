<?php
class Portal_GetMyBookings_API extends Portal_Default_API {

    public function process(Portal_Request $request) {
        header('Cache-Control: private, no-cache');
        $response = new Portal_Response();

        $wsContactId  = Portal_Session::get('contact_id'); // e.g. '12x2'
        $parts        = explode('x', (string)$wsContactId);
        $contactCrmId = (count($parts) === 2 && (int)$parts[1] > 0) ? (int)$parts[1] : (int)$wsContactId;

        if ($contactCrmId <= 0) {
            $response->setResult([]);
            return $response;
        }

        $conn = self::openDb();

        $stmt = $conn->prepare(
            "SELECT b.id          AS booking_id,
                    b.slot_id,
                    b.status      AS booking_status,
                    s.slot_start,
                    s.slot_end,
                    r.id          AS resource_id,
                    r.name        AS resource_name,
                    t.ticketid    AS ticket_crmid,
                    t.ticket_no,
                    t.title       AS ticket_title,
                    t.status      AS ticket_status,
                    t.category    AS ticket_category
             FROM atc_agenda_bookings b
             INNER JOIN atc_agenda_slots      s ON s.id       = b.slot_id
             INNER JOIN atc_agenda_resources  r ON r.id       = s.resource_id
             INNER JOIN vtiger_troubletickets t ON t.ticketid = b.entity_id
                                               AND b.entity_type = 'HelpDesk'
             WHERE t.contact_id = ?
               AND b.status    != 'cancelled'
             ORDER BY s.slot_start DESC
             LIMIT 50"
        );
        $stmt->bind_param('i', $contactCrmId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        $conn->close();

        $days   = ['', 'lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato', 'domenica'];
        $months = ['', 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno',
                   'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];

        $result = [];
        foreach ($rows as $row) {
            $dt    = new DateTime($row['slot_start']);
            $dtEnd = new DateTime($row['slot_end']);

            $dateLabel = $days[(int)$dt->format('N')] . ' ' .
                         (int)$dt->format('j') . ' ' .
                         $months[(int)$dt->format('n')] . ' ' .
                         $dt->format('Y');

            $result[] = [
                'booking_id'      => (int)$row['booking_id'],
                'slot_id'         => (int)$row['slot_id'],
                'resource_id'     => (int)$row['resource_id'],
                'resource_name'   => $row['resource_name'],
                'slot_start'      => $row['slot_start'],
                'slot_end'        => $row['slot_end'],
                'date_label'      => $dateLabel,
                'time_from'       => $dt->format('H:i'),
                'time_to'         => $dtEnd->format('H:i'),
                'booking_status'  => $row['booking_status'],
                'ticket_crmid'    => (int)$row['ticket_crmid'],
                'ticket_ws_id'    => '17x' . (int)$row['ticket_crmid'],
                'ticket_no'       => $row['ticket_no'],
                'ticket_title'    => $row['ticket_title'],
                'ticket_status'   => $row['ticket_status'],
                'ticket_category' => $row['ticket_category'],
            ];
        }

        $response->setResult($result);
        return $response;
    }
}
