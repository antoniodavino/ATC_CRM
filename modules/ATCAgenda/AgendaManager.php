<?php
class AgendaManager {

    private $db;

    public function __construct() {
        $this->db = PearDatabase::getInstance();
    }

    /**
     * 1. Recupera slot disponibili per tipo agenda, risorsa e intervallo di date.
     *
     * @param string   $agendaTypeCode  Codice del tipo agenda (atc_agenda_types.code)
     * @param int|null $resourceId      ID risorsa; null = tutte le risorse del tipo
     * @param string   $dateFrom        Data inizio (Y-m-d o Y-m-d H:i:s)
     * @param string   $dateTo          Data fine   (Y-m-d o Y-m-d H:i:s)
     * @return array   Lista di slot con campi: id, resource_id, resource_name,
     *                 slot_start, slot_end, capacity, booked_count, available_seats
     */
    public function getAvailableSlots($agendaTypeCode, $resourceId, $dateFrom, $dateTo) {
        $sql = "SELECT s.id,
                       s.resource_id,
                       r.name            AS resource_name,
                       s.slot_start,
                       s.slot_end,
                       s.capacity,
                       s.booked_count,
                       (s.capacity - s.booked_count) AS available_seats,
                       t.slot_duration_minutes
                FROM atc_agenda_slots s
                INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
                INNER JOIN atc_agenda_types t     ON t.id = r.agenda_type_id
                WHERE t.code    = ?
                  AND s.status  = 'available'
                  AND s.is_active = 1
                  AND r.is_active = 1
                  AND t.is_active = 1
                  AND s.slot_start >= ?
                  AND s.slot_end   <= ?";

        $params = [$agendaTypeCode, $dateFrom, $dateTo];

        if ($resourceId !== null) {
            $sql .= " AND s.resource_id = ?";
            $params[] = $resourceId;
        }

        $sql .= " ORDER BY s.slot_start ASC";

        $result = $this->db->pquery($sql, $params);
        $slots = [];
        while ($row = $this->db->fetch_array($result)) {
            $slots[] = $row;
        }
        return $slots;
    }

    /**
     * 2. Prenota uno slot.
     *
     * Usa UPDATE condizionale (booked_count < capacity) per garantire atomicità
     * senza dipendere dalle transazioni PearDatabase.
     *
     * @param int    $slotId
     * @param string $entityType  Es. 'Contacts', 'Accounts'
     * @param int    $entityId
     * @param int    $contactId
     * @param string $notes
     * @return array ['success' => bool, 'booking_id' => int] | ['success' => false, 'error' => string]
     */
    public function bookSlot($slotId, $entityType, $entityId, $contactId, $notes = '') {
        // Verifica che lo slot esista e sia attivo
        $checkResult = $this->db->pquery(
            "SELECT id, capacity, booked_count, status FROM atc_agenda_slots WHERE id = ? AND is_active = 1",
            [$slotId]
        );
        if ($this->db->num_rows($checkResult) === 0) {
            return ['success' => false, 'error' => 'Slot non trovato'];
        }
        $slot = $this->db->fetch_array($checkResult);
        if ($slot['status'] === 'blocked') {
            return ['success' => false, 'error' => 'Slot bloccato'];
        }
        if ($slot['status'] === 'full' || (int)$slot['booked_count'] >= (int)$slot['capacity']) {
            return ['success' => false, 'error' => 'Slot al completo'];
        }

        // UPDATE atomico: incrementa solo se c'è ancora disponibilità
        $updateResult = $this->db->pquery(
            "UPDATE atc_agenda_slots
             SET booked_count = booked_count + 1,
                 status       = IF(booked_count + 1 >= capacity, 'full', 'available')
             WHERE id = ? AND is_active = 1 AND booked_count < capacity AND status != 'blocked'",
            [$slotId]
        );
        if ($this->db->getAffectedRowCount($updateResult) === 0) {
            return ['success' => false, 'error' => 'Slot non disponibile (aggiornamento fallito)'];
        }

        // Inserisci prenotazione
        $this->db->pquery(
            "INSERT INTO atc_agenda_bookings (slot_id, entity_type, entity_id, contact_id, status, notes, created_at)
             VALUES (?, ?, ?, ?, 'confirmed', ?, NOW())",
            [$slotId, $entityType, $entityId, $contactId, $notes]
        );
        $bookingId = $this->db->getLastInsertID();

        return ['success' => true, 'booking_id' => (int)$bookingId];
    }

    /**
     * 3. Cancella una prenotazione e ripristina la disponibilità dello slot.
     *
     * @param int $bookingId
     * @return array ['success' => bool] | ['success' => false, 'error' => string]
     */
    public function cancelBooking($bookingId) {
        $bookResult = $this->db->pquery(
            "SELECT id, slot_id, status FROM atc_agenda_bookings WHERE id = ?",
            [$bookingId]
        );
        if ($this->db->num_rows($bookResult) === 0) {
            return ['success' => false, 'error' => 'Prenotazione non trovata'];
        }
        $booking = $this->db->fetch_array($bookResult);
        if ($booking['status'] === 'cancelled') {
            return ['success' => false, 'error' => 'Prenotazione già annullata'];
        }

        $slotId = (int)$booking['slot_id'];

        // Cancella prenotazione
        $cancelResult = $this->db->pquery(
            "UPDATE atc_agenda_bookings SET status = 'cancelled' WHERE id = ? AND status != 'cancelled'",
            [$bookingId]
        );
        if ($this->db->getAffectedRowCount($cancelResult) === 0) {
            return ['success' => false, 'error' => 'Impossibile annullare la prenotazione'];
        }

        // Decrementa contatore slot e ripristina 'available' se necessario
        $this->db->pquery(
            "UPDATE atc_agenda_slots
             SET booked_count = GREATEST(0, booked_count - 1),
                 status       = IF(status = 'full' AND booked_count - 1 < capacity, 'available', status)
             WHERE id = ? AND status != 'blocked'",
            [$slotId]
        );

        return ['success' => true];
    }

    /**
     * 4. Sposta una prenotazione su un nuovo slot.
     *
     * Annulla la prenotazione esistente e crea una nuova sul nuovo slot.
     *
     * @param int $bookingId  ID prenotazione da spostare
     * @param int $newSlotId  ID nuovo slot
     * @return array ['success' => bool, 'new_booking_id' => int] | ['success' => false, 'error' => string]
     */
    public function moveBooking($bookingId, $newSlotId) {
        // Recupera prenotazione originale
        $bookResult = $this->db->pquery(
            "SELECT id, slot_id, entity_type, entity_id, contact_id, notes, status
             FROM atc_agenda_bookings
             WHERE id = ? AND status != 'cancelled'",
            [$bookingId]
        );
        if ($this->db->num_rows($bookResult) === 0) {
            return ['success' => false, 'error' => 'Prenotazione non trovata o già annullata'];
        }
        $booking = $this->db->fetch_array($bookResult);

        // Tenta prenotazione sul nuovo slot prima di cancellare il vecchio
        $bookNew = $this->bookSlot(
            $newSlotId,
            $booking['entity_type'],
            $booking['entity_id'],
            $booking['contact_id'],
            $booking['notes']
        );
        if (!$bookNew['success']) {
            return ['success' => false, 'error' => 'Nuovo slot: ' . $bookNew['error']];
        }

        // Cancella la prenotazione originale solo se il nuovo slot è stato prenotato con successo
        $cancelOld = $this->cancelBooking($bookingId);
        if (!$cancelOld['success']) {
            // Compensazione: cancella la nuova prenotazione appena creata
            $this->cancelBooking($bookNew['booking_id']);
            return ['success' => false, 'error' => 'Impossibile annullare la prenotazione originale'];
        }

        return ['success' => true, 'new_booking_id' => $bookNew['booking_id']];
    }

    /**
     * 5. Genera slot automaticamente per una risorsa in un intervallo di date.
     *
     * La durata degli slot è letta da atc_agenda_types.slot_duration_minutes.
     * La capacity è capacity_override della risorsa oppure capacity_default del tipo.
     *
     * @param int    $resourceId
     * @param string $dateFrom     Data inizio (Y-m-d)
     * @param string $dateTo       Data fine   (Y-m-d)
     * @param string $timeFrom     Ora inizio giornaliera (H:i, es. "09:00")
     * @param string $timeTo       Ora fine giornaliera   (H:i, es. "13:00")
     * @param array  $daysOfWeek   Giorni della settimana [1=lun .. 7=dom], default lun-ven
     * @return array ['success' => bool, 'generated' => int, 'skipped' => int]
     */
    public function generateSlots($resourceId, $dateFrom, $dateTo, $timeFrom, $timeTo, $daysOfWeek = [1, 2, 3, 4, 5]) {
        $resourceResult = $this->db->pquery(
            "SELECT r.id, r.capacity_override, t.slot_duration_minutes, t.capacity_default
             FROM atc_agenda_resources r
             INNER JOIN atc_agenda_types t ON t.id = r.agenda_type_id
             WHERE r.id = ? AND r.is_active = 1 AND t.is_active = 1",
            [$resourceId]
        );
        if ($this->db->num_rows($resourceResult) === 0) {
            return ['success' => false, 'error' => 'Risorsa non trovata o inattiva'];
        }
        $resource      = $this->db->fetch_array($resourceResult);
        $slotDuration  = (int)$resource['slot_duration_minutes'];
        $capacity      = ($resource['capacity_override'] !== null)
            ? (int)$resource['capacity_override']
            : (int)$resource['capacity_default'];

        if ($slotDuration <= 0) {
            return ['success' => false, 'error' => 'Durata slot non valida'];
        }

        list($startHour, $startMin) = array_map('intval', explode(':', $timeFrom));
        list($endHour, $endMin)     = array_map('intval', explode(':', $timeTo));

        $current  = new DateTime($dateFrom);
        $endDate  = new DateTime($dateTo);
        $generated = 0;
        $skipped   = 0;

        while ($current <= $endDate) {
            // format('N') restituisce 1=lun ... 7=dom
            if (in_array((int)$current->format('N'), $daysOfWeek)) {
                $dayEnd   = clone $current;
                $dayEnd->setTime($endHour, $endMin, 0);
                $slotStart = clone $current;
                $slotStart->setTime($startHour, $startMin, 0);

                while ($slotStart < $dayEnd) {
                    $slotEnd = clone $slotStart;
                    $slotEnd->modify("+{$slotDuration} minutes");
                    if ($slotEnd > $dayEnd) break;

                    $startStr = $slotStart->format('Y-m-d H:i:s');
                    $endStr   = $slotEnd->format('Y-m-d H:i:s');

                    // Salta se esiste già uno slot attivo identico
                    $existResult = $this->db->pquery(
                        "SELECT id FROM atc_agenda_slots WHERE resource_id = ? AND slot_start = ? AND is_active = 1",
                        [$resourceId, $startStr]
                    );
                    if ($this->db->num_rows($existResult) > 0) {
                        $skipped++;
                    } else {
                        $this->db->pquery(
                            "INSERT INTO atc_agenda_slots (resource_id, slot_start, slot_end, capacity, booked_count, status, is_active)
                             VALUES (?, ?, ?, ?, 0, 'available', 1)",
                            [$resourceId, $startStr, $endStr, $capacity]
                        );
                        $generated++;
                    }

                    $slotStart->modify("+{$slotDuration} minutes");
                }
            }
            $current->modify('+1 day');
        }

        return ['success' => true, 'generated' => $generated, 'skipped' => $skipped];
    }

    /**
     * 6. Recupera tutte le prenotazioni per una entità (non cancellate per default).
     *
     * @param string   $entityType
     * @param int      $entityId
     * @param string[] $statuses  Filtro stati; null = tutti tranne cancelled
     * @return array
     */
    public function getBookingsForEntity($entityType, $entityId, $statuses = null) {
        $sql = "SELECT b.id,
                       b.slot_id,
                       b.entity_type,
                       b.entity_id,
                       b.contact_id,
                       b.status,
                       b.notes,
                       b.created_at,
                       s.slot_start,
                       s.slot_end,
                       r.name AS resource_name,
                       t.name AS agenda_type_name,
                       t.code AS agenda_type_code
                FROM atc_agenda_bookings b
                INNER JOIN atc_agenda_slots    s ON s.id = b.slot_id
                INNER JOIN atc_agenda_resources r ON r.id = s.resource_id
                INNER JOIN atc_agenda_types     t ON t.id = r.agenda_type_id
                WHERE b.entity_type = ? AND b.entity_id = ?";

        $params = [$entityType, $entityId];

        if ($statuses === null) {
            $sql .= " AND b.status != 'cancelled'";
        } else {
            $placeholders = implode(',', array_fill(0, count($statuses), '?'));
            $sql .= " AND b.status IN ({$placeholders})";
            $params = array_merge($params, $statuses);
        }

        $sql .= " ORDER BY s.slot_start DESC";

        $result   = $this->db->pquery($sql, $params);
        $bookings = [];
        while ($row = $this->db->fetch_array($result)) {
            $bookings[] = $row;
        }
        return $bookings;
    }

    /**
     * 7. Recupera i tipi agenda attivi, opzionalmente filtrati per record_type.
     *
     * @param string|null $recordType  Es. 'Contacts', 'Accounts', null = tutti
     * @return array
     */
    public function getAgendaTypes($recordType = null) {
        $sql    = "SELECT id, code, name, record_type, slot_duration_minutes,
                          advance_days_min, advance_days_max, capacity_default
                   FROM atc_agenda_types
                   WHERE is_active = 1";
        $params = [];

        if ($recordType !== null) {
            $sql     .= " AND record_type = ?";
            $params[] = $recordType;
        }

        $sql .= " ORDER BY name ASC";

        $result = $this->db->pquery($sql, $params);
        $types  = [];
        while ($row = $this->db->fetch_array($result)) {
            $types[] = $row;
        }
        return $types;
    }

    /**
     * 8. Recupera le risorse attive per un tipo agenda.
     *
     * Restituisce anche effective_capacity = capacity_override ?? capacity_default.
     *
     * @param string $agendaTypeCode
     * @return array
     */
    public function getResourcesByType($agendaTypeCode) {
        $sql = "SELECT r.id,
                       r.name,
                       r.description,
                       r.capacity_override,
                       t.slot_duration_minutes,
                       t.capacity_default,
                       COALESCE(r.capacity_override, t.capacity_default) AS effective_capacity
                FROM atc_agenda_resources r
                INNER JOIN atc_agenda_types t ON t.id = r.agenda_type_id
                WHERE t.code     = ?
                  AND r.is_active = 1
                  AND t.is_active = 1
                ORDER BY r.name ASC";

        $result    = $this->db->pquery($sql, [$agendaTypeCode]);
        $resources = [];
        while ($row = $this->db->fetch_array($result)) {
            $resources[] = $row;
        }
        return $resources;
    }
}
