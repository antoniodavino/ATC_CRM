<?php
/**
 * ATCCommunications — gestione tabella atc_ticket_communications.
 *
 * Tipi supportati:
 *   appointment_confirmed  payload: {resource_name, date_label, time_from, time_to}
 *   appointment_modified   payload: {old_date_label, old_time_from, new_date_label, new_time_from, new_time_to, resource_name}
 *   appointment_cancelled  payload: {} (nessun dato extra)
 *   slot_proposal          payload: {slots: [{slot_id, resource_name, date_label, time_from, time_to}]}
 *   slot_accepted          payload: {slot_id, resource_name, date_label, time_from, time_to}
 *   slot_rejected          payload: {}
 */
class ATCCommunications {

    public static function ensureTable() {
        $db = PearDatabase::getInstance();
        $db->pquery(
            "CREATE TABLE IF NOT EXISTS atc_ticket_communications (
                id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                ticket_id      INT UNSIGNED NOT NULL,
                type           VARCHAR(64)  NOT NULL,
                payload        TEXT         NOT NULL DEFAULT '{}',
                created_by     VARCHAR(64)  NOT NULL DEFAULT 'sistema',
                created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
                action_taken_at DATETIME    NULL,
                INDEX idx_ticket (ticket_id),
                INDEX idx_type   (type)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            []
        );
    }

    /**
     * Aggiunge una comunicazione al ticket.
     *
     * @param int          $ticketId
     * @param string       $type
     * @param array|string $payload  Array (viene serializzato) oppure JSON già codificato
     * @param string       $createdBy
     * @return int   ID della riga inserita
     */
    public static function add(int $ticketId, string $type, $payload = [], string $createdBy = 'sistema'): int {
        self::ensureTable();
        $json = is_array($payload)
            ? json_encode($payload, JSON_UNESCAPED_UNICODE)
            : (string)$payload;
        $db = PearDatabase::getInstance();
        $db->pquery(
            "INSERT INTO atc_ticket_communications (ticket_id, type, payload, created_by, created_at)
             VALUES (?, ?, ?, ?, NOW())",
            [$ticketId, $type, $json, $createdBy]
        );
        return (int)$db->getLastInsertID();
    }

    /**
     * Restituisce tutte le comunicazioni di un ticket, con payload decodificato.
     *
     * @param int $ticketId
     * @return array
     */
    public static function getByTicket(int $ticketId): array {
        self::ensureTable();
        $db = PearDatabase::getInstance();
        $r  = $db->pquery(
            "SELECT id, ticket_id, type, payload, created_by, created_at, action_taken_at
             FROM atc_ticket_communications
             WHERE ticket_id = ?
             ORDER BY created_at ASC",
            [$ticketId]
        );
        $rows = [];
        while ($row = $db->fetch_array($r)) {
            $row['payload'] = json_decode($row['payload'], true) ?: [];
            $rows[] = $row;
        }
        return $rows;
    }

    /**
     * Segna una comunicazione come "azione eseguita" (accettata / rifiutata).
     *
     * @param int $commId
     */
    public static function takeAction(int $commId): void {
        self::ensureTable();
        $db = PearDatabase::getInstance();
        $db->pquery(
            "UPDATE atc_ticket_communications SET action_taken_at = NOW() WHERE id = ?",
            [$commId]
        );
    }
}
