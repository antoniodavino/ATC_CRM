<?php
/**
 * ATCAgenda_ContactWidget_View
 * AJAX endpoint — dati contatto per il widget Sportello Digitale.
 * URL: index.php?module=ATCAgenda&view=ContactWidget&contact_id=N[&type=all|tickets|bookings|services|contact]
 */
class ATCAgenda_ContactWidget_View extends Vtiger_Index_View {

    public function requiresPermission(Vtiger_Request $request) { return []; }
    public function checkPermission($request) { return true; }

    // Nessun header/footer — risposta JSON pura
    public function preProcess(Vtiger_Request $request) {}
    public function postProcess(Vtiger_Request $request) {}

    public function process(Vtiger_Request $request) {
        $contactId = (int) $request->get('contact_id');
        $type      = $request->get('type') ?: 'all';

        $db   = PearDatabase::getInstance();
        $data = [];

        // ── PRATICHE ──────────────────────────────────────────────────────────
        if ($type === 'all' || $type === 'tickets') {
            $res = $db->pquery(
                "SELECT h.ticketid, h.ticket_no, h.title, h.status,
                        h.priority, h.category,
                        c.createdtime
                 FROM vtiger_troubletickets h
                 INNER JOIN vtiger_crmentity c ON c.crmid = h.ticketid
                 WHERE h.contact_id = ? AND c.deleted = 0
                 ORDER BY c.createdtime DESC LIMIT 10",
                [$contactId]
            );
            $tickets = [];
            while ($row = $db->fetch_array($res)) {
                $tickets[] = [
                    'id'       => (int) $row['ticketid'],
                    'no'       => $row['ticket_no'],
                    'title'    => $row['title'],
                    'status'   => $row['status'],
                    'priority' => $row['priority'],
                    'category' => $row['category'],
                    'date'     => $row['createdtime']
                        ? date('d/m/Y', strtotime($row['createdtime'])) : '',
                ];
            }
            $data['tickets'] = $tickets;
        }

        // ── APPUNTAMENTI ──────────────────────────────────────────────────────
        if ($type === 'all' || $type === 'bookings') {
            $res = $db->pquery(
                "SELECT b.id, b.status, b.notes, b.created_at,
                        s.slot_start, s.slot_end,
                        r.name AS resource_name
                 FROM atc_agenda_bookings b
                 INNER JOIN atc_agenda_slots s ON s.id = b.slot_id
                 INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
                 WHERE b.contact_id = ?
                 ORDER BY s.slot_start DESC LIMIT 10",
                [$contactId]
            );
            $bookings = [];
            while ($row = $db->fetch_array($res)) {
                $bookings[] = [
                    'id'       => (int) $row['id'],
                    'resource' => $row['resource_name'],
                    'date'     => $row['slot_start']
                        ? date('d/m/Y H:i', strtotime($row['slot_start'])) : '',
                    'date_end' => $row['slot_end']
                        ? date('H:i', strtotime($row['slot_end'])) : '',
                    'status'   => $row['status'],
                    'notes'    => $row['notes'],
                ];
            }
            $data['bookings'] = $bookings;
        }

        // ── DATI CONTATTO (per precompilare il wizard) ────────────────────────
        if ($type === 'all' || $type === 'contact') {
            $res = $db->pquery(
                "SELECT firstname, lastname, birthday, email, mobile, phone
                 FROM vtiger_contactdetails
                 WHERE contactid = ?",
                [$contactId]
            );
            $row = $db->fetch_array($res);
            $data['contact'] = $row ? [
                'firstname' => $row['firstname'] ?? '',
                'lastname'  => $row['lastname']  ?? '',
                'birthday'  => $row['birthday']  ?? '',
                'email'     => $row['email']     ?? '',
                'mobile'    => $row['mobile'] ?: ($row['phone'] ?? ''),
            ] : [];
        }

        // ── SERVIZI dal portal-config.json ────────────────────────────────────
        if ($type === 'all' || $type === 'services') {
            $root       = realpath(dirname(__FILE__) . '/../../..');
            $configFile = $root . '/portal/portal-config.json';
            $config     = file_exists($configFile)
                ? (json_decode(file_get_contents($configFile), true) ?: [])
                : [];
            $portal   = $config['portal'] ?? $config;
            $services = $portal['services'] ?? [];
            $active   = array_values(array_filter($services, fn($s) => !empty($s['active'])));
            $data['services'] = array_map(fn($s) => [
                'id'          => $s['id']          ?? '',
                'title'       => $s['title']        ?? '',
                'description' => $s['description']  ?? '',
                'category'    => $s['category']     ?? '',
                'icon'        => $s['icon']         ?? 'ti-grid-dots',
            ], $active);
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true, 'result' => $data]);
        exit;
    }
}
