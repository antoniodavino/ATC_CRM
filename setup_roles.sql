-- ============================================================
-- ATC_CRM — Configurazione ruoli/profili vtiger
-- Spec: Admin/DirettoreUfficio/OperatoreUfficio
-- perm=0 = CONSENTITO, perm=1 = NEGATO
-- Operations: 0=tab, 1=view, 2=edit, 3=delete, 4=create, 7=export
-- tabid: Accounts=6, Contacts=4, Documents=8, Faq=15, HelpDesk=13, Reports=25
-- ============================================================

START TRANSACTION;

-- ============================================================
-- 1. Rinomina profili esistenti
-- ============================================================
UPDATE vtiger_profile
    SET profilename = 'Amministratore Sistema',
        description = 'Accesso completo incluso elimina e cestino'
    WHERE profileid = 1;

UPDATE vtiger_profile
    SET profilename = 'Supporto',
        description = 'Operatore Ufficio: crea/modifica ticket/anagrafica/FAQ, report in sola lettura, NO elimina'
    WHERE profileid = 3;

-- ============================================================
-- 2. Rinomina ruoli esistenti
-- ============================================================
UPDATE vtiger_role SET rolename = 'Admin'             WHERE roleid = 'H2';
UPDATE vtiger_role SET rolename = 'Operatore Ufficio' WHERE roleid = 'H5';

-- ============================================================
-- 3. Crea profilo "Responsabile" (profileid = 6)
-- ============================================================
INSERT INTO vtiger_profile (profilename, description, directly_related_to_role)
VALUES ('Responsabile', 'Direttore Ufficio: gestione operatori + report, NO elimina', 0);

SET @resp = LAST_INSERT_ID();  -- sarà 6

-- Permessi Responsabile: tabid, op0, view, edit, delete(NEGATO), create, export
INSERT INTO vtiger_profile2standardpermissions (profileid, tabid, operation, permissions) VALUES
  -- HelpDesk (13)
  (@resp,13,0,0), (@resp,13,1,0), (@resp,13,2,0), (@resp,13,3,1), (@resp,13,4,0), (@resp,13,7,0),
  -- Contacts (4)
  (@resp,4,0,0),  (@resp,4,1,0),  (@resp,4,2,0),  (@resp,4,3,1),  (@resp,4,4,0),  (@resp,4,7,0),
  -- Accounts (6)
  (@resp,6,0,0),  (@resp,6,1,0),  (@resp,6,2,0),  (@resp,6,3,1),  (@resp,6,4,0),  (@resp,6,7,0),
  -- Faq (15)
  (@resp,15,0,0), (@resp,15,1,0), (@resp,15,2,0), (@resp,15,3,1), (@resp,15,4,0), (@resp,15,7,0),
  -- Documents (8)
  (@resp,8,0,0),  (@resp,8,1,0),  (@resp,8,2,0),  (@resp,8,3,1),  (@resp,8,4,0),  (@resp,8,7,0),
  -- Reports (25): tutto tranne delete
  (@resp,25,0,0), (@resp,25,1,0), (@resp,25,2,0), (@resp,25,3,1), (@resp,25,4,0), (@resp,25,7,0);

-- ============================================================
-- 4. Crea ruolo "Direttore Ufficio" (H6, figlio di Admin H2, depth=2)
-- ============================================================
INSERT INTO vtiger_role (roleid, rolename, parentrole, depth, allowassignedrecordsto)
VALUES ('H6', 'Direttore Ufficio', 'H1::H2::H6', 2, 1);

-- Mappa Direttore Ufficio → Responsabile
INSERT INTO vtiger_role2profile (roleid, profileid)
VALUES ('H6', @resp);

-- ============================================================
-- 5. Correggi permessi profilo Supporto (profileid=3)
--    Moduli principali: delete attualmente perm=0 → impostare a perm=1
-- ============================================================
UPDATE vtiger_profile2standardpermissions
    SET permissions = 1
    WHERE profileid = 3
      AND operation = 3
      AND tabid IN (13, 4, 6, 15, 8);  -- HelpDesk/Contacts/Accounts/Faq/Documents

-- Reports per Supporto: tab era bloccato (op=0 perm=1), rendere accessibile; view=ok; rest=negato
UPDATE vtiger_profile2standardpermissions
    SET permissions = 0
    WHERE profileid = 3 AND tabid = 25 AND operation IN (0, 1);  -- tab + view: CONSENTITI

UPDATE vtiger_profile2standardpermissions
    SET permissions = 1
    WHERE profileid = 3 AND tabid = 25 AND operation IN (2, 3, 4, 7);  -- edit/delete/create/export: NEGATI

-- ============================================================
-- 6. Rimappa ruolo H5 (Operatore Ufficio) → profilo Supporto (id=3)
--    Era mappato a Front-Office (id=5)
-- ============================================================
UPDATE vtiger_role2profile
    SET profileid = 3
    WHERE roleid = 'H5';

COMMIT;

-- ============================================================
-- 7. Verifica risultato
-- ============================================================
SELECT r.roleid, r.rolename, r.depth, p.profileid, p.profilename
FROM vtiger_role r
JOIN vtiger_role2profile rp ON r.roleid = rp.roleid
JOIN vtiger_profile p ON rp.profileid = p.profileid
ORDER BY r.depth, r.roleid;

SELECT p.profileid, p.profilename,
       t.name AS modulo,
       SUM(CASE WHEN ps.operation=0 THEN ps.permissions END) AS tab,
       SUM(CASE WHEN ps.operation=1 THEN ps.permissions END) AS view,
       SUM(CASE WHEN ps.operation=2 THEN ps.permissions END) AS edit,
       SUM(CASE WHEN ps.operation=3 THEN ps.permissions END) AS del,
       SUM(CASE WHEN ps.operation=4 THEN ps.permissions END) AS create_op,
       SUM(CASE WHEN ps.operation=7 THEN ps.permissions END) AS export
FROM vtiger_profile p
JOIN vtiger_profile2standardpermissions ps ON p.profileid = ps.profileid
JOIN vtiger_tab t ON ps.tabid = t.tabid
WHERE p.profileid IN (1,3,@resp)
  AND t.name IN ('HelpDesk','Contacts','Accounts','Faq','Documents','Reports')
GROUP BY p.profileid, p.profilename, t.name
ORDER BY p.profileid, t.name;
