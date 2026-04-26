<?php
/**
 * PDF-Katalog System-Modul Sprachdatei (Deutsch)
 *
 * Deutsche Sprachkonstanten für das BX PDF-Katalog System-Modul.
 * Enthält Modulbeschreibung, Konfigurationstexte und MessageStack-Feedback
 * für die Deep Uninstall Funktionalität.
 *
 * @package    modified
 * @subpackage lang/german/modules/system
 * @category   Language File
 * @author     BX Development Team
 * @copyright  Copyright (c) 2025, BX Development
 * @license    GNU General Public License v2.0
 * @link       https://www.modified-shop.org
 * @version    1.0.2
 * @since      2025-09-13
 *
 * @constants
 * - MODULE_SYSTEM_PDF_CATALOG_TITLE: Modulname
 * - MODULE_SYSTEM_PDF_CATALOG_DESCRIPTION: HTML-Beschreibung mit Deep Uninstall Button
 * - MODULE_SYSTEM_PDF_CATALOG_STATUS_TITLE/DESC: Modul aktivieren/deaktivieren
 * - MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER_TITLE/DESC: Sortierreihenfolge im Admin
 * - MODULE_SYSTEM_PDF_CATALOG_DEBUG_TITLE/DESC: Debug-Modus
 * - MODULE_SYSTEM_PDF_CATALOG_CONFIG_ID_TITLE/DESC: Konfigurations-Gruppen-ID
 * - MODULE_SYSTEM_PDF_CATALOG_FILES_DELETED: MessageStack Erfolg (Dateien gelöscht)
 * - MODULE_SYSTEM_PDF_CATALOG_DIRS_DELETED: MessageStack Erfolg (Verzeichnisse gelöscht)
 * - MODULE_SYSTEM_PDF_CATALOG_FILES_FAILED: MessageStack Fehler (Löschung fehlgeschlagen)
 * - MODULE_SYSTEM_PDF_CATALOG_SUCCESSFULLY_REMOVED: MessageStack Erfolg (vollständig entfernt)
 * - MODULE_SYSTEM_PDF_CATALOG_BACKUP_CREATED: MessageStack Info (Backup erstellt)
 * - MODULE_SYSTEM_PDF_CATALOG_REMOVAL_INCOMPLETE: MessageStack Warnung (teilweise entfernt)
 *
 * @changelog
 * - 2025-09-13: Initial release (v1.0.0)
 * - 2025-11-28: Deep Uninstall Feature hinzugefügt (v1.0.2)
 *               - Warnhinweis mit gelber Box
 *               - Deep Uninstall Button mit confirmLink()
 *               - MessageStack Konstanten für custom() Methode
 */

/* -----------------------------------------------------------------------------------------
   $Id: pdf_catalog.php 2025-09-13 $

   Sprachdatei Deutsch — PDF-Katalog Modul
   ---------------------------------------------------------------------------------------*/

define('MODULE_SYSTEM_PDF_CATALOG_TITLE', 'BX PDF-Katalog');
define('MODULE_SYSTEM_PDF_CATALOG_DESCRIPTION', '<h3 style="margin-top:0; display:flex; align-items:center; gap:8px;">'.xtc_image(DIR_WS_ICONS.'heading/bx_pdf_catalog.png', 'BX PDF-Katalog', '', '', 'style="max-height: 32px;"').' BX PDF-Katalog</h3><p><strong>Generiert PDF-Produktkataloge mit TCPDF.</strong></p><p>Konfiguration und PDF-Erstellung finden Sie im Admin-Menü unter<br><b>Hilfsprogramme → BX PDF-Katalog</b>.</p>
  <div style="background-color:#fff3cd; border:1px solid #ffc107; border-radius:4px; padding:12px; margin:10px 0;">
    <strong style="color:#856404;">⚠️ Vollständige Deinstallation (Deep Uninstall)</strong><br>
    <span style="color:#856404; font-size:12px;">Mit dem unten stehenden Button werden <u>alle</u> Moduldateien unwiderruflich gelöscht:<br>
    • Admin-Dateien, Sprachdateien, Templates<br>
    • Generierte PDFs, TCPDF-Bibliothek, PDF.js Viewer<br>
    Ein Backup der generierten Dateien wird automatisch unter <code>backups/pdf_catalog_[Datum]/</code> erstellt.</span>
  </div>
  <p><a class="button btnbox but_red" style="width: auto; text-align:center;" onclick="return confirmLink(\'Alle Moduldateien unwiderruflich löschen?\', \'\' ,this);" href="'.xtc_href_link(FILENAME_MODULE_EXPORT, 'set=system&module=pdf_catalog&action=custom').'">🗑️ Vollständige Deinstallation (Deep Uninstall)</a></p>');

define('MODULE_SYSTEM_PDF_CATALOG_STATUS_TITLE', 'Modul aktivieren');
define('MODULE_SYSTEM_PDF_CATALOG_STATUS_DESC', 'Soll das Modul aktiv sein?');

define('MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER_TITLE', 'Sortierreihenfolge');
define('MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER_DESC', 'Reihenfolge der Anzeige im Admin.');

define('MODULE_SYSTEM_PDF_CATALOG_DEBUG_TITLE', 'Fehlersuche');
define('MODULE_SYSTEM_PDF_CATALOG_DEBUG_DESC', 'Fehlersuche (Debug) einschalten.');

define('MODULE_SYSTEM_PDF_CATALOG_CONFIG_ID_TITLE', 'Konfigurations Id');
define('MODULE_SYSTEM_PDF_CATALOG_CONFIG_ID_DESC', 'Automatisch generierte Konfigurations Id');

// MessageStack Feedback (für custom() Methode)
define('MODULE_SYSTEM_PDF_CATALOG_FILES_DELETED', 'Dateien erfolgreich gelöscht');
define('MODULE_SYSTEM_PDF_CATALOG_DIRS_DELETED', 'Verzeichnisse gelöscht:');
define('MODULE_SYSTEM_PDF_CATALOG_FILES_FAILED', 'Fehler beim Löschen:');
define('MODULE_SYSTEM_PDF_CATALOG_SUCCESSFULLY_REMOVED', 'BX PDF-Katalog vollständig entfernt.');
define('MODULE_SYSTEM_PDF_CATALOG_BACKUP_CREATED', 'Backup erstellt unter:');
define('MODULE_SYSTEM_PDF_CATALOG_REMOVAL_INCOMPLETE', 'Deinstallation unvollständig. Einige Dateien konnten nicht gelöscht werden.');
