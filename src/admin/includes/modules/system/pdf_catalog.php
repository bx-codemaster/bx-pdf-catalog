<?php
/**
 * PDF-Katalog System-Modul für modified eCommerce
 *
 * Dieses System-Modul ermöglicht die Erstellung von PDF-Katalogen mit anpassbaren
 * Vorlagen für Cover, Inhaltsverzeichnis, Produktseiten und Abschlussseiten.
 * Es bietet umfassende Konfigurationsmöglichkeiten für Layout, Farben, Hintergrundbilder
 * und kategoriespezifische Katalogexporte.
 *
 * @package    modified
 * @subpackage admin/includes/modules/system
 * @category   System Module
 * @author     BX Development Team
 * @copyright  Copyright (c) 2025, BX Development
 * @license    GNU General Public License v2.0
 * @link       https://www.modified-shop.org
 * @version    1.0.2
 * @since      2025-09-14
 *
 * @example
 * Installiert folgende Konfigurationsschlüssel:
 * - MODULE_SYSTEM_PDF_CATALOG_STATUS: Modul aktivieren/deaktivieren
 * - MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER: Sortierreihenfolge
 * - MODULE_SYSTEM_PDF_CATALOG_DEBUG: Debug-Modus aktivieren
 * - MODULE_SYSTEM_PDF_CATALOG_CONFIG_ID: Konfigurations-Gruppen-ID
 *
 * @features
 * - Anpassbare PDF-Vorlagen (Cover, TOC, Product, Ending)
 * - Hintergrundbild-Support für alle Sektionen
 * - Farbkonfiguration (Background-Colors)
 * - Kategorie- und Kundengruppen-basierte Exporte
 * - Mehrsprachigkeits-Support
 * - Debug-Modus für Entwicklung
 * - Admin-Zugriffskontrolle (TABLE_ADMIN_ACCESS)
 * - JSON-basierte Konfiguration (config/pdf_catalog.json)
 * - Media-Verzeichnis für Upload-Dateien (media/pdf_catalog/)
 * - Deep Uninstall: Vollständiges Löschen aller Moduldateien mit Backup
 *
 * @methods
 * - install(): Datenbank-Setup (Tables, Configuration, Admin-Access)
 * - remove(): Standard-Deinstallation (nur Datenbank-Cleanup)
 * - custom(): Deep Uninstall - Löscht alle Moduldateien mit automatischem Backup
 * - deleteDirectory($dir): Hilfsmethode für rekursives Verzeichnis-Löschen
 * - keys(): Gibt Array der Konfigurations-Schlüssel zurück
 * - check(): Prüft ob Modul installiert ist
 * - display(): Zeigt Save/Cancel Buttons im Admin
 * - process($file): Verarbeitet Formulardaten (nicht verwendet)
 *
 * @database_changes
 * Installation:
 * - ALTER TABLE admin_access: Fügt Spalte `pdf_catalog` hinzu
 * - INSERT TABLE_CONFIGURATION_GROUP: Erstellt Gruppe "BX Pdf Catalog"
 * - INSERT TABLE_CONFIGURATION: 4 Konfigurationsschlüssel
 *
 * Deinstallation (remove):
 * - ALTER TABLE admin_access: Entfernt Spalte `pdf_catalog`
 * - DELETE TABLE_CONFIGURATION: Entfernt alle Modul-Einträge
 * - DELETE TABLE_CONFIGURATION_GROUP: Entfernt Gruppe "BX Pdf Catalog"
 *
 * Deep Uninstall (custom):
 * - Führt remove() aus (Datenbank-Cleanup)
 * - Erstellt Backup unter backups/pdf_catalog_[timestamp]/
 * - Löscht alle Admin-Dateien (pdf_catalog.php, Classes, Extra-Files)
 * - Löscht alle Sprachdateien (DE/EN, Admin + System)
 * - Löscht Templates (tpl_modified_nova/pdf_catalog/)
 * - Löscht TCPDF-Bibliothek (bx_classes/vendor/tecnickcom/tcpdf/)
 * - Löscht PDF.js Viewer (includes/external/pdfjs/)
 * - Löscht generierte PDFs (media/pdf_catalog/)
 * - Löscht Dokumentation (*.md Dateien)
 * - Log-Eintrag in log/module_uninstall.log
 * - MessageStack-Feedback für User
 *
 * @files_created
 * - admin/includes/extra/css/pdf_catalog.php: Modul-spezifisches CSS
 * - admin/includes/extra/javascript/pdf_catalog.php: Tab-Navigation JS
 * - admin/config/pdf_catalog.json: Hauptkonfigurationsdatei
 * - media/pdf_catalog/: Verzeichnis für Hintergrundbilder
 *
 * @deep_uninstall_trigger
 * URL: /admin/module_export.php?set=system&module=pdf_catalog&action=custom
 * Button in Sprachdatei: lang/german|english/modules/system/pdf_catalog.php
 * Bestätigung: confirmLink() JavaScript-Dialog
 *
 * @changelog
 * - 2025-09-14: Initial release (v1.0.0)
 *               - System-Modul erstellt
 *               - Admin-Zugriffskontrolle implementiert
 *               - JSON-Config-System eingerichtet
 * - 2025-11-27: DocBlock hinzugefügt (v1.0.1) (benax)
 *               - Vollständige Dokumentation aller Methoden
 *               - Features und Database-Changes dokumentiert
 * - 2025-11-28: Deep Uninstall Feature (v1.0.2) (benax)
 *               - custom() Methode implementiert
 *               - Automatisches Backup-System
 *               - Rekursives Verzeichnis-Löschen
 *               - MessageStack-Feedback
 *               - Log-System für Uninstall-Tracking
 *               - Deep Uninstall Button in Sprachdateien
 *               - Warnhinweis mit gelber Box
 *               - deleteDirectory() Hilfsmethode
 *
 *               - Vollständige Dokumentation aller Methoden
 *               - Features und Database-Changes dokumentiert
 */

defined('_VALID_XTC') or die('Direct Access to this location is not allowed.');

class pdf_catalog {
  public $code;
  public $title;
  public $version;
  public $description;
  public $enabled;
  public $sort_order;
  public $_check;
  public $development_status;
  

  public function __construct() 
  {
    $this->code        = 'pdf_catalog';
    $this->title       = MODULE_SYSTEM_PDF_CATALOG_TITLE;
    $this->description = MODULE_SYSTEM_PDF_CATALOG_DESCRIPTION;
    $this->version     = '1.0.2';
    $this->sort_order  = defined('MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER') ? MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER : 0;
    $this->enabled     = ((defined('MODULE_SYSTEM_PDF_CATALOG_STATUS') && MODULE_SYSTEM_PDF_CATALOG_STATUS == 'True') ? true : false);
    $this->development_status = 'p'; // 'p' = production ready, 'd' = in development
  }

  public function process($file): void 
  {
    // keine direkte Verarbeitung notwendig
  }
  
  public function display(): array 
  {
    return array('text' => '<br /><div align="center">'.xtc_button(BUTTON_SAVE) .
                           xtc_button_link(BUTTON_CANCEL, xtc_href_link(FILENAME_MODULE_EXPORT, 'set='.$_GET['set'].'&module=pdf_catalog'))."</div>");
  }

  public function check(): bool
  {
    if (!isset($this->_check)) {
      if (defined('MODULE_SYSTEM_PDF_CATALOG_STATUS')) {
        $this->_check = true;
      } else {
        $check_query = xtc_db_query("SELECT configuration_value
                                       FROM ".TABLE_CONFIGURATION."
                                      WHERE configuration_key = 'MODULE_SYSTEM_PDF_CATALOG_STATUS'");
        $this->_check = (xtc_db_num_rows($check_query) > 0);
      }
    }

    return $this->_check;
  }

  public function install(): void 
  {
		xtc_db_query("ALTER TABLE ".TABLE_ADMIN_ACCESS." ADD pdf_catalog INTEGER(1)");
		xtc_db_query("UPDATE ".TABLE_ADMIN_ACCESS." SET pdf_catalog = 1");

  	$freeId_query = xtc_db_query("SELECT (configuration_group_id+1) AS id 
	                                FROM ".TABLE_CONFIGURATION_GROUP." 
																	WHERE (configuration_group_id+1) NOT IN (SELECT configuration_group_id FROM ".TABLE_CONFIGURATION_GROUP." WHERE configuration_group_id IS NOT NULL) 
																	LIMIT 1;");
		$freeId = xtc_db_fetch_array($freeId_query);

		$freeSort_query = xtc_db_query("SELECT (sort_order+1) AS sort_order 
	                                  FROM ".TABLE_CONFIGURATION_GROUP." 
																		WHERE (sort_order+1) NOT IN (SELECT sort_order FROM ".TABLE_CONFIGURATION_GROUP." WHERE sort_order IS NOT NULL) 
																		LIMIT 1;");
		$freeSort = xtc_db_fetch_array($freeSort_query);
		
		xtc_db_query("INSERT INTO ".TABLE_CONFIGURATION_GROUP." ( configuration_group_id,
																															configuration_group_title, 
																															configuration_group_description, 
																															sort_order, 
																															visible) 
																										 VALUES ( ".$freeId["id"].", 
																										 					'BX Pdf Catalog', 
																															'Grundeinstellungen BX Pdf Catalog', 
																															".$freeSort["sort_order"].", 
																															1)");

		xtc_db_query("INSERT INTO ".TABLE_CONFIGURATION." ( configuration_id,
		                                                    configuration_key, 
																												configuration_value, 
																												configuration_group_id, 
																												sort_order, 
																												date_added, 
																												use_function, 
																												set_function )
																							 VALUES ( '', 
																							          'MODULE_SYSTEM_PDF_CATALOG_STATUS',
																												'True', 
																												'6', 
																												'1', 
																												now(), 
																												'', 
																												'xtc_cfg_select_option(array(\'True\', \'False\'), ')");

		xtc_db_query("INSERT INTO ".TABLE_CONFIGURATION." ( configuration_id,
		                                                    configuration_key, 
																												configuration_value, 
																												configuration_group_id, 
																												sort_order, 
																												date_added, 
																												use_function, 
																												set_function )
																							 VALUES ( '', 
																							          'MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER',
																												'True', 
																												'6', 
																												'2', 
																												now(), 
																												'', 
																												'xtc_cfg_select_option(array(\'True\', \'False\'), ')");


		xtc_db_query("INSERT INTO ".TABLE_CONFIGURATION." ( configuration_id,
		                                                    configuration_key, 
																												configuration_value, 
																												configuration_group_id, 
																												sort_order, 
																												date_added, 
																												use_function, 
																												set_function )
																							 VALUES ( '', 
																							          'MODULE_SYSTEM_PDF_CATALOG_DEBUG',
																												'False', 
																												'6', 
																												'3', 
																												now(), 
																												'', 
																												'xtc_cfg_select_option(array(\'True\', \'False\'), ')");

		xtc_db_query("INSERT INTO ".TABLE_CONFIGURATION." ( configuration_id, 
		                                                    configuration_key, 
																												configuration_value, 
																												configuration_group_id, 
																												sort_order, 
																												date_added, 
																												use_function, 
																												set_function )
																							 VALUES ( '', 
																							          'MODULE_SYSTEM_PDF_CATALOG_CONFIG_ID',
																							          '".$freeId["id"]."', 
																												'6', 
																												'4', 
																												now(), 
																												'', 
																												'xtc_convert_value( ')");
  }

  public function remove(): void 
  {
    xtc_db_query("ALTER TABLE admin_access DROP pdf_catalog");
    xtc_db_query("DELETE FROM ".TABLE_CONFIGURATION." WHERE configuration_key in ('".implode("', '", $this->keys())."')");
		xtc_db_query("DELETE FROM ".TABLE_CONFIGURATION_GROUP." WHERE configuration_group_title = 'BX Pdf Catalog'");
		xtc_db_query("ALTER TABLE ".TABLE_ADMIN_ACCESS." DROP pdf_catalog");
  }
  
  public function keys(): array 
  {
    return array(
      'MODULE_SYSTEM_PDF_CATALOG_STATUS',
      'MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER',
      'MODULE_SYSTEM_PDF_CATALOG_DEBUG',
      'MODULE_SYSTEM_PDF_CATALOG_CONFIG_ID',
    );
  }
  
  /**
   * Custom Deinstallation - Vollständiges Entfernen aller Moduldateien (Deep Uninstall)
   * 
   * Diese Methode wird von Modified eCommerce über die URL aufgerufen:
   * /admin/module_export.php?set=system&module=pdf_catalog&action=custom
   * 
   * Sie ermöglicht die komplette Löschung aller zum Modul gehörenden Dateien
   * und erstellt automatisch ein Backup vor der Löschung.
   * 
   * Workflow:
   * 1. Standard remove() für Datenbank-Cleanup
   * 2. Backup erstellen (Config + PDFs)
   * 3. Dateiliste definieren (Admin, Sprachen, Templates, etc.)
   * 4. Dateien einzeln löschen mit Fehlerbehandlung
   * 5. Verzeichnisse rekursiv löschen
   * 6. User-Feedback via MessageStack
   * 7. Log-Eintrag erstellen
   * 8. Systemmodul-Datei selbst löschen (als letztes)
   * 
   * @since 1.0.2
   * @return void
   */
  public function custom(): void 
  {
    global $messageStack;
    
    // 1. Standard Deinstallation (Datenbank)
    $this->remove();
    
    // 2. BACKUP ERSTELLEN
    $backup_dir = DIR_FS_CATALOG.'backups/pdf_catalog_'.date('Ymd_His').'/';
    @mkdir($backup_dir, 0755, true);
    
    // Config-Backup
    $config_file = DIR_FS_ADMIN.'config/pdf_catalog.json';
    if (file_exists($config_file)) {
      @copy($config_file, $backup_dir.'pdf_catalog_config.json');
    }
    
    // PDF-Backup (nur wenn Verzeichnis existiert und nicht leer)
    $pdf_dir = DIR_FS_CATALOG.'media/pdf_catalog/';
    if (is_dir($pdf_dir) && count(glob($pdf_dir.'*.pdf')) > 0) {
      @mkdir($backup_dir.'media/', 0755, true);
      foreach (glob($pdf_dir.'*.pdf') as $pdf) {
        @copy($pdf, $backup_dir.'media/'.basename($pdf));
      }
    }
    
    // 3. ALLE MODULDATEIEN DEFINIEREN
    $files_to_delete = array(
      // Admin-Dateien
      DIR_FS_ADMIN.'pdf_catalog.php',
      DIR_FS_ADMIN.'includes/classes/PdfCatalogConfig.php',
      DIR_FS_ADMIN.'includes/classes/PdfCatalogGenerator.php',
      DIR_FS_ADMIN.'includes/classes/PdfCatalogTcpdf.php',
      DIR_FS_ADMIN.'includes/extra/javascript/pdf_catalog.php',
      DIR_FS_ADMIN.'includes/extra/menu/pdf_catalog.php',
      DIR_FS_ADMIN.'includes/extra/css/pdf_catalog.php',
      DIR_FS_ADMIN.'includes/extra/filenames/pdf_catalog.php',
      DIR_FS_ADMIN.'config/pdf_catalog.json',
      
      // Sprachdateien
      DIR_FS_CATALOG.'lang/german/extra/admin/pdf_catalog.php',
      DIR_FS_CATALOG.'lang/english/extra/admin/pdf_catalog.php',
      DIR_FS_CATALOG.'lang/german/modules/system/pdf_catalog.php',
      DIR_FS_CATALOG.'lang/english/modules/system/pdf_catalog.php',
      DIR_FS_CATALOG.'lang/german/pdf_catalog_german.conf',
      DIR_FS_CATALOG.'lang/english/pdf_catalog_english.conf',
      
      // Dokumentation
      DIR_FS_CATALOG.'BX_PDF_CATALOG_MODULE_DOCUMENTATION.md',
      DIR_FS_CATALOG.'BX_PDF_CATALOG_TEMPLATE_GUIDE.md',
      DIR_FS_CATALOG.'BX_PDF_CATALOG_DEEP_UNINSTALL_GUIDE.md',
      DIR_FS_CATALOG.'BX_PDF_CATALOG_FORUM_POST.md',
    );
    
    // 4. DATEIEN LÖSCHEN MIT FEHLERBEHANDLUNG
    $deleted = array();
    $failed  = array();
    
    foreach ($files_to_delete as $file) {
      if (file_exists($file)) {
        if (@unlink($file)) {
          $deleted[] = basename($file);
        } else {
          $failed[] = basename($file);
        }
      }
    }
    
    // 5. VERZEICHNISSE LÖSCHEN (rekursiv)
    $dirs_to_delete = array(
      DIR_FS_CATALOG.'templates/tpl_modified_nova/pdf_catalog/',
      DIR_FS_CATALOG.'media/pdf_catalog/',
      DIR_FS_CATALOG.'includes/external/pdfjs/',
      DIR_FS_ADMIN.DIR_WS_CLASSES.'modified_tcpdf/',
    );
    
    $deleted_dirs = 0;
    foreach ($dirs_to_delete as $dir) {
      if (is_dir($dir) && $this->deleteDirectory($dir)) {
        $deleted_dirs++;
      }
    }
    
    // 6. TEST-PDFs in pub/ löschen (nur test_*.pdf)
    $pub_test_pdfs = glob(DIR_FS_CATALOG.'pub/test_*.pdf');
    foreach ($pub_test_pdfs as $file) {
      if (@unlink($file)) {
        $deleted[] = basename($file);
      }
    }
    
    // 7. USER-FEEDBACK VIA MESSAGESTACK
    if (!empty($deleted)) {
      $messageStack->add_session(MODULE_SYSTEM_PDF_CATALOG_FILES_DELETED . ' (' . count($deleted) . '): ' . implode(', ', array_slice($deleted, 0, 5)) . (count($deleted) > 5 ? '...' : ''), 'success');
    }
    
    if ($deleted_dirs > 0) {
      $messageStack->add_session(MODULE_SYSTEM_PDF_CATALOG_DIRS_DELETED . ' ' . $deleted_dirs, 'success');
    }
    
    if (!empty($failed)) {
      $messageStack->add_session(MODULE_SYSTEM_PDF_CATALOG_FILES_FAILED . ' ' . implode(', ', $failed), 'error');
    }
    
    // 8. LOG-EINTRAG ERSTELLEN
    $log_dir = DIR_FS_CATALOG.'log/';
    if (!is_dir($log_dir)) {
      @mkdir($log_dir, 0755, true);
    }
    
    $admin_id = isset($_SESSION['customer_id']) ? (int)$_SESSION['customer_id'] : 0;
    $log_msg = date('Y-m-d H:i:s')." - PDF Catalog Deep Uninstall (custom)\n";
    $log_msg .= "Admin ID: ".$admin_id."\n";
    $log_msg .= "Deleted Files: ".count($deleted)."\n";
    $log_msg .= "Deleted Directories: ".$deleted_dirs."\n";
    $log_msg .= "Failed: ".count($failed)."\n";
    $log_msg .= "Backup Location: ".$backup_dir."\n";
    $log_msg .= str_repeat('-', 80)."\n\n";
    
    @error_log($log_msg, 3, $log_dir.'module_uninstall.log');
    
    // 9. ERFOLGS- ODER FEHLERMELDUNG
    if (empty($failed)) {
      $messageStack->add_session(MODULE_SYSTEM_PDF_CATALOG_SUCCESSFULLY_REMOVED . ' ' . MODULE_SYSTEM_PDF_CATALOG_BACKUP_CREATED . ' ' . $backup_dir, 'success');
    } else {
      $messageStack->add_session(MODULE_SYSTEM_PDF_CATALOG_REMOVAL_INCOMPLETE, 'warning');
    }
    
    // 10. SYSTEMMODUL-DATEI SELBST LÖSCHEN (als allerletzte Aktion)
    @unlink(__FILE__);
    
    // 11. REDIRECT ZUR MODUL-ÜBERSICHT
    xtc_redirect(xtc_href_link(FILENAME_MODULE_EXPORT, 'set=system'));
  }
  
  /**
   * Rekursives Löschen eines Verzeichnisses
   * 
   * @param string $dir Absoluter Pfad zum Verzeichnis
   * @return bool True bei Erfolg, False bei Fehler
   */
  private function deleteDirectory($dir): bool 
  {
    if (!is_dir($dir)) {
      return false;
    }
    
    $items = array_diff(scandir($dir), array('.', '..'));
    
    foreach ($items as $item) {
      $path = $dir . DIRECTORY_SEPARATOR . $item;
      
      if (is_dir($path)) {
        $this->deleteDirectory($path);
      } else {
        @unlink($path);
      }
    }
    
    return @rmdir($dir);
  }

}
