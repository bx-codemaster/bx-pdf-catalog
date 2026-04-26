<?php
/**
 * PDF-Katalog Admin-Menü-Integration
 *
 * Fügt den BX PDF-Katalog-Menüeintrag zum modified Admin-Backend hinzu.
 * Diese Datei wird automatisch über das modified Auto-Loading-System geladen
 * und registriert den Menüpunkt in der konfigurierten Box (BOX_HEADING_TOOLS).
 *
 * @package    modified
 * @subpackage admin/includes/extra/menu
 * @category   PDF Catalog
 * @author     benax
 * @copyright  Copyright (c) 2025, BX-Coding
 * @license    GNU General Public License v3.0
 * @link       https://www.modified-shop.org
 * @version    1.0.1
 * @since      2025-10-20
 *
 * @loadorder  500 (Standard für extra/menu/)
 * @hook       auto-loading via modified framework
 * @menu_box   BOX_HEADING_TOOLS (Tools-Menü)
 *
 * @features
 * - Mehrsprachige Menübezeichnung (DE/EN)
 * - Admin-Zugriffskontrolle (admin_access_name: pdf_catalog)
 * - Automatische Integration in bestehende Menüstruktur
 * - SSL-Support (optional konfigurierbar)
 *
 * @menu_entry
 * - admin_access_name: 'pdf_catalog' (für TABLE_ADMIN_ACCESS)
 * - filename: 'pdf_catalog.php' (Target-Datei)
 * - boxname: 'BX PDF-Katalog' (DE) / 'BX PDF Catalog' (EN)
 * - parameters: '' (keine zusätzlichen GET-Parameter)
 * - ssl: '' (NONSSL, kann auf 'SSL' gesetzt werden)
 *
 * @language_support
 * - Deutsch: 'BX PDF-Katalog'
 * - English: 'BX PDF Catalog'
 * - Fallback: English
 *
 * @global array $add_contents Array für Menüeinträge
 * @uses BOX_HEADING_TOOLS Konstante für Tools-Menü
 * @uses $_SESSION['language_code'] Aktuelle Admin-Sprache
 *
 * @example
 * // Automatische Integration durch modified:
 * // Der Menüeintrag erscheint automatisch unter "Tools"
 * // wenn das System-Modul installiert ist
 *
 * @security
 * - Zugriffskontrolle via admin_access_name
 * - Integration in modified's Rechtesystem (TABLE_ADMIN_ACCESS)
 * - Automatische Session-basierte Sprachauswahl
 *
 * @changelog
 * - 2025-10-20: Initial release (v1.0.0)
 *               - Menüeintrag erstellt
 *               - Mehrsprachigkeit implementiert (DE/EN)
 *               - Integration in BOX_HEADING_TOOLS
 * - 2025-11-27: Documentation update (v1.0.1) (benax)
 *               - Standard DocBlock hinzugefügt
 *               - Menükonfiguration dokumentiert
 *               - Security-Features beschrieben
 *
 * @todo Weitere Sprachen hinzufügen (FR, ES, IT)
 * @todo Icon für Menüeintrag definieren
 * @todo Submenu-Struktur für verschiedene PDF-Typen
 *
 * --------------------------------------------------------------
 * $Id: admin/includes/extra/menu/pdf_catalog.php 16361 2025-11-27 12:00:00Z benax $
 * modified eCommerce Shopsoftware
 * http://www.modified-shop.org
 *
 * Copyright (c) 2009 - 2013 [www.modified-shop.org]
 * --------------------------------------------------------------
 * Released under the GNU General Public License
 * --------------------------------------------------------------
 */

defined('_VALID_XTC') or die('Direct Access to this location is not allowed.');

// Sprachabhängige Menueeinträge
switch ($_SESSION['language_code']) {
  case 'de':
    define('MENU_NAME_PDF_CATALOG', 'BX PDF-Katalog');
    break;
  default:
    define('MENU_NAME_PDF_CATALOG', 'BX PDF Catalog');
    break;
}

//BOX_HEADING_TOOLS = Name der box in der der neue Menueeintrag erscheinen soll
$add_contents[BOX_HEADING_TOOLS][] = array( 
    'admin_access_name' => 'pdf_catalog',   //Eintrag fuer Adminrechte
    'filename' => 'pdf_catalog.php',        //Dateiname der neuen Admindatei
    'boxname' => MENU_NAME_PDF_CATALOG,     //Anzeigename im Menue
    'parameters' => '',                     //zusaetzliche Parameter z.B. 'set=export'
    'ssl' => ''                             //SSL oder NONSSL, kein Eintrag = NONSSL
  );
