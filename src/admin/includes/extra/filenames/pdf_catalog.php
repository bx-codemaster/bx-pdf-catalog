<?php
/**
 * PDF-Katalog Filename Constants
 *
 * Definiert Dateinamen-Konstanten für das BX PDF-Katalog Modul.
 * Diese Konstanten werden vom modified Auto-Loading-System geladen und
 * stellen standardisierte Dateinamen für die Admin-Navigation bereit.
 *
 * @package    modified
 * @subpackage admin/includes/extra/filenames
 * @category   PDF Catalog
 * @author     BX Development Team
 * @copyright  Copyright (c) 2025, BX Development
 * @license    GNU General Public License v2.0
 * @link       https://www.modified-shop.org
 * @version    1.0.1
 * @since      2025-09-30
 *
 * @loadorder  Standard (extra/filenames/)
 * @hook       auto-loading via modified framework
 *
 * @constants
 * - TCPDF_FILENAME: Admin-Dateiname für PDF-Katalog Hauptseite ('pdf_catalog.php')
 *
 * @usage
 * // In Modified eCommerce Code:
 * xtc_href_link(TCPDF_FILENAME, 'action=generate');
 * // Generiert: admin/pdf_catalog.php?action=generate
 *
 * @integration
 * Wird verwendet in:
 * - admin/includes/extra/menu/pdf_catalog.php (Menü-Link)
 * - admin/includes/modules/system/pdf_catalog.php (Display-Methode)
 * - lang/x/modules/system/pdf_catalog.php (Deep Uninstall Button)
 *
 * @changelog
 * - 2025-09-30: Initial release (v1.0.0) (benax)
 *               - TCPDF_FILENAME Konstante definiert
 * - 2025-11-28: DocBlock aktualisiert (v1.0.1) (benax)
 *               - Standard-Dokumentation hinzugefügt
 *               - Usage-Beispiele dokumentiert
 *               - Integration-Punkte dokumentiert
 *
 * --------------------------------------------------------------
 * $Id: admin/includes/extra/filenames/pdf_catalog.php 16358 2025-11-28 10:20:00Z benax $
 * modified eCommerce Shopsoftware
 * http://www.modified-shop.org
 * 
 * Copyright (c) 2009 - 2013 [www.modified-shop.org]
 * --------------------------------------------------------------
 * based on:
 * (c) 2000-2001 The Exchange Project  (earlier name of osCommerce)
 * (c) 2002-2003 osCommercecoding standards www.oscommerce.com
 * (c) 2003	nextcommerce www.nextcommerce.org
 * (c) 2003 XT-Commerce
 * 
 * Released under the GNU General Public License
 * --------------------------------------------------------------
 */

$filename_array = array_merge($filename_array, array("TCPDF_FILENAME" => "pdf_catalog.php"));
