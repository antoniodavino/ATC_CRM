<?php
/**
 * ATCAgenda — Modulo Vtiger per la gestione dell'agenda appuntamenti.
 *
 * Modulo non-entity (isentitytype = 0): non usa vtiger_crmentity,
 * lavora direttamente sulle tabelle atc_agenda_*.
 */
class ATCAgenda extends CRMEntity {

    public $db;

    // Tabella principale (usata da Vtiger per alcune operazioni base)
    public $table_name  = 'atc_agenda_slots';
    public $table_index = 'id';

    public function __construct() {
        $this->db = PearDatabase::getInstance();
    }

    /**
     * Richiesto da alcuni path Vtiger anche per moduli non-entity.
     */
    public static function getInstance($module = '') {
        return new self();
    }
}
