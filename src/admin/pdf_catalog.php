<?php
/**
 * BX PDF Catalog - Configuration & Generation Interface
 * 
 * Administrative interface for creating and configuring professional PDF product catalogs
 * with TCPDF library integration. Supports custom fonts, multi-language output, customer
 * group pricing, and comprehensive design customization.
 * 
 * @category   Admin
 * @package    BX_PDF_Catalog
 * @subpackage admin
 * @author     Axel Benkert <info@bx-coding.de>
 * @copyright  2025 BX-Coding
 * @license    GNU General Public License v3.0
 * @version    1.0.2
 * @link       https://www.bx-coding.de
 * @since      File available since Release 1.0.0
 * 
 * Features:
 * - PDF catalog generation with TCPDF
 * - Custom font upload and conversion (TTF/OTF → TCPDF format)
 * - Unicode character support validation with test PDF generation
 * - Multi-language support (German/English) with .conf files
 * - Customer group-specific pricing
 * - Category-based product filtering (recursive)
 * - Configurable page margins, headers, footers
 * - Background images and colors
 * - Table of contents generation with product listing option
 * - Product images (main + additional images)
 * - Attribute images support
 * - Graduated pricing display
 * - Responsive design settings
 * - PDF.js viewer integration for inline PDF preview
 * 
 * Configuration Tabs:
 * 1. Global Settings - Shop name, language, currency, customer group
 * 2. Global Design - Page format, orientation, fonts, margins, header/footer
 * 3. Cover Page - Title page customization with background image/color
 * 4. Table of Contents - TOC settings and product inclusion
 * 5. Product Pages - Layout, images, descriptions, attributes
 * 6. Last Page - Ending page content
 * 7. File List - Generated PDF catalogs overview with delete function
 * 8. Help - Quick tips and font size calculator (pt ↔ mm)
 * 
 * Dependencies:
 * - TCPDF library (vendor/autoload.php)
 * - PdfCatalogConfig.php - Configuration management (Singleton pattern)
 * - PdfCatalogGenerator.php - PDF generation logic
 * - PdfCatalogTcpdf.php - TCPDF wrapper class
 * - PDF.js 3.11.174 (Mozilla) - PDF preview viewer
 * - xtc_get_categories.inc.php - Category tree helper
 * 
 * Database Tables:
 * - bx_pdf_catalog_config - Stores configuration settings (JSON fields)
 * - TABLE_PRODUCTS - Product data
 * - TABLE_PRODUCTS_DESCRIPTION - Product descriptions (multi-language)
 * - TABLE_PRODUCTS_TO_CATEGORIES - Product-category relationships
 * - TABLE_CATEGORIES - Category structure
 * - TABLE_CATEGORIES_DESCRIPTION - Category names (multi-language)
 * - TABLE_CUSTOMERS_STATUS - Customer groups
 * - TABLE_LANGUAGES - Available languages
 * - TABLE_CURRENCIES - Available currencies
 * 
 * File Structure:
 * - /admin/pdf_catalog.php - This file (admin interface)
 * - /admin/config/pdf_catalog.json - Configuration storage for PDF Cataloges settings
 * - /admin/includes/classes/PdfCatalogConfig.php - Config handler
 * - /admin/includes/classes/PdfCatalogGenerator.php - PDF generator
 * - /admin/includes/classes/PdfCatalogTcpdf.php - TCPDF extension
 * - /lang/german/extra/admin/pdf_catalog.php - German language constants
 * - /lang/english/extra/admin/pdf_catalog.php - English language constants
 * - /lang/german/pdf_catalog_german.conf - German product info labels
 * - /lang/english/pdf_catalog_english.conf - English product info labels
 * - /templates/tpl_modified_nova/pdf_catalog/ - Smarty templates for PDF layout
 *   - pdf_cover.html - Cover page template
 *   - pdf_header_default.html - Standard header template
 *   - pdf_header_custom.html - Custom header template
 *   - pdf_footer_default.html - Standard footer template
 *   - pdf_footer_custom.html - Custom footer template
 *   - pdf_toc_title.html - Table of contents title
 *   - pdf_toc_level_0.html - TOC category entries (level 0)
 *   - pdf_toc_level_1.html - TOC product entries (level 1)
 *   - pdf_product.html - Product page layout
 *   - pdf_price_listing.html - Graduated price table
 *   - pdf_ending.html - Ending page template
 * - /media/pdf_catalog/ - Generated PDF files
 * - /pub/ - Font files (TTF/OTF) and test PDFs
 * - /includes/external/pdfjs/ - PDF.js viewer library
 * - /admin/includes/classes/bx_classes/vendor/tecnickcom/tcpdf/ - TCPDF library
 * 
 * PDF.js Integration:
 * - Location: /includes/external/pdfjs/
 * - Custom .htaccess: Overrides includes/ directory restrictions
 * - MIME-Types: .mjs, .json, .map for JavaScript modules
 * - CORS headers: Allow cross-origin PDF loading
 * - Viewer: web/viewer.html with absolute PDF URLs
 * 
 * Usage Example:
 * ```php
 * // Access via: admin/pdf_catalog.php
 * // 1. Configure settings in tabs (saved to database)
 * // 2. Upload custom fonts (TTF/OTF) via sidebar
 * // 3. Test font rendering with generated test PDFs
 * // 4. Select customer group, language, currency, category
 * // 5. Click "Generate Catalog" button
 * // 6. Download from File List tab or media/pdf_catalog/
 * ```
 * 
 * Security:
 * - Requires admin authentication (application_top.php)
 * - CSRF token validation for POST requests (xtc_draw_form)
 * - File upload validation (TTF/OTF only, max 10MB)
 * - MIME-type verification (finfo_file)
 * - Path traversal protection (realpath validation)
 * - SQL injection prevention (integer casting, xtc_db_input)
 * - Filename sanitization (preg_replace alphanumeric only)
 * - XSS prevention (htmlspecialchars on output)
 * 
 * Font Management:
 * - Upload: TTF/OTF files to /pub/
 * - Conversion: TCPDF::addTTFfont() → /tcpdf/fonts/
 * - Test PDF: Auto-generates test_{fontname}.pdf in /pub/
 * - Unicode Test: Validates äöüßµ€ characters
 * - Delete: Removes font files + test PDF + TCPDF cache
 * - Auto-replacement: Changes active fonts to 'helvetica' if deleted
 * 
 * @changelog
 * - 2025-09-14: Initial release (v1.0.0)
 *               - TCPDF integration
 *               - Basic configuration system
 * - 2025-11-20: Feature enhancements (v1.0.1)
 *               - Custom font upload (TTF/OTF)
 *               - PDF.js viewer integration
 *               - Unicode test PDF generation
 * - 2025-11-27: Documentation update (v1.0.2) (benax)
 *               - Comprehensive DocBlock added
 *               - Security measures documented
 *               - File structure complete overview
 *               - Database schema documentation
 * 
 * @todo Add PDF template customization via admin interface
 * @todo Implement scheduled catalog generation (cron jobs)
 * @todo Add watermark support (text/image)
 * @todo Add batch processing for large catalogs (>1000 products)
 * @todo Implement PDF caching mechanism
 * @todo Add product image optimization (auto-resize)
 * @todo Create REST API for external PDF generation
 * 
 * --------------------------------------------------------------
 * $Id: admin/pdf_catalog.php 16358 2025-11-27 12:00:00Z benax $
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

require ('includes/application_top.php');

require_once(DIR_FS_CATALOG . 'includes/classes/bx_dependency_resolver.php');

// Defaults setzen
$modified_tcpdf   = false;
$modified_fontlib = false;
$result = [];

try {
  $result = bx_dependency_resolver::requireMultiple([
    'modified_tcpdf',
    'modified_fontlib',
  ]);
  
  // Verfügbarkeit prüfen (assoziatives Array)
  foreach ($result as $project_name => $project_data) {
    if ($project_name === 'modified_tcpdf' && $project_data['status'] === 'loaded') {
      $modified_tcpdf = true;
    }
    if ($project_name === 'modified_fontlib' && $project_data['status'] === 'loaded') {
      $modified_fontlib = true;
    }
  }
  
  // Kritische Dependencies prüfen
  if (!$modified_tcpdf) {
    throw new Exception('TCPDF Bibliothek konnte nicht geladen werden.');
  }
  if (!$modified_fontlib) {
    throw new Exception('FontLib Bibliothek konnte nicht geladen werden.');
  }
  
} catch (Exception $e) {
  error_log('PDF Catalog dependencies not available: ' . $e->getMessage());
  http_response_code(503); // Service Unavailable
  exit('PDF Katalog ist momentan nicht verfügbar: ' . htmlspecialchars($e->getMessage()));
}

require (DIR_FS_ADMIN.DIR_WS_CLASSES.'PdfCatalogConfig.php');
require (DIR_FS_ADMIN.DIR_WS_CLASSES.'PdfCatalogGenerator.php');
require (DIR_FS_ADMIN.DIR_WS_CLASSES.'PdfCatalogTcpdf.php'); 
require (DIR_FS_INC.'xtc_get_categories.inc.php'); 

use PdfKatalog\Includes\Classes\PdfCatalogConfig;
use PdfKatalog\Includes\Classes\PdfCatalogGenerator;

$config = new PdfCatalogConfig();

// Auswahl-Arrays für die draw_on_off_selection()-Funktion
$listHeaderMode = array(
                        array('id' => 'none',
                              'text' => PDF_CATALOG_TXT_NONE),
                        array('id' => 'standard',
                              'text' => PDF_CATALOG_TXT_STANDARD),
                        array('id' => 'custom',
                              'text' => PDF_CATALOG_TXT_CUSTOM)
                      );
$listYesNo = array(
                    array('id' => 'y',
                          'text' => CFG_TXT_YES),
                    array('id' => 'n',
                          'text' => CFG_TXT_NO)
                  );

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['save_config'])) {
    try {
      $config->save($_POST, $_FILES);
      $messageStack->add_session(PDF_CATALOG_MESSAGE_SAVED, 'success');
    } catch (Exception $e) {
      $messageStack->add_session(htmlspecialchars($e->getMessage()), 'error');
    }
    xtc_redirect(xtc_href_link(TCPDF_FILENAME));
    exit();
  }

  if (isset($_POST['generate_pdf'])) {
    try {
      $config    = new PdfCatalogConfig(); // Neu laden, damit evtl. Änderungen übernommen werden
      $generator = new PdfCatalogGenerator($config);

      // --- Filter-Variablen aus der Konfiguration holen und absichern ---
      $language_id       = (int)$config->get('language_id');
      $customer_group_id = (int)$config->get('customer_group_id');
      $category_id       = (int)$config->get('category_id');

      $get_name = xtc_get_categories_name($category_id, $language_id);

      if( !xtc_not_null($get_name) ) {
        $category_name = 'Top';
      } else {
        $category_name = PdfCatalogGenerator::slugifyFilename($get_name);
      }

      $customer  = get_customers_status_by_id($customer_group_id);
      // SICHERHEIT: Integer-Casting für SQL-Sicherheit  
      $langQuery = xtc_db_query("SELECT name, code, directory FROM ".TABLE_LANGUAGES." WHERE languages_id = ".(int)$language_id);
      $lang      = xtc_db_fetch_array($langQuery, true);

      $catalog_name = strtolower($customer['customers_status_name'].'_'.$category_name.'_'.$lang['name'].'_'.date('m_Y'));

      unset($customer);
      unset($category_name);
      unset($langQuery);
      unset($lang);

      // 1. REKURSIVE KATEGORIE-ID'S SAMMELN
      $category_list = '';
      if ($category_id > 0) {          
          // a) Rekursiven Baum für die gewählte Kategorie erstellen. 
          // Wir übergeben $category_id als $parent_id und setzen include_itself auf TRUE.
          $category_tree = xtc_get_category_tree(
              $category_id, 
              $spacing = '', 
              $exclude = '', 
              $category_tree_array = '', 
              $include_itself = true // Wichtig: Wir wollen die Start-ID mit drin haben!
          );

          // b) Flache ID-Liste extrahieren (unter Verwendung der neuen Funktion)
          $category_ids = PdfCatalogGenerator::get_flat_category_ids($category_tree);
          
          if (!empty($category_ids)) {
              // Liste für die SQL IN-Klausel vorbereiten
              $category_list = implode(',', $category_ids);
          }
      }

      // --- Die Hauptabfrage (Streaming-Basisdaten) ---
      $sql_query = "
          SELECT 
              p.products_id,
              p.products_tax_class_id, 
              p.products_sort,
              pd.products_name,
              p2c.categories_id,
              cd.categories_name,
              c.sort_order
          FROM 
              " . TABLE_PRODUCTS . " p
          INNER JOIN 
              " . TABLE_PRODUCTS_DESCRIPTION . " pd
              ON p.products_id = pd.products_id
          /* Unbedingter JOIN zur Hauptkategorie und dem Namen */
          INNER JOIN 
              " . TABLE_PRODUCTS_TO_CATEGORIES . " p2c 
              ON p.products_id = p2c.products_id
          INNER JOIN 
              " . TABLE_CATEGORIES_DESCRIPTION . " cd 
              ON p2c.categories_id = cd.categories_id
          INNER JOIN 
              " . TABLE_CATEGORIES . " c 
              ON p2c.categories_id = c.categories_id
          ";

      // 3. SPRACH-FILTER
      $sql_query .= "
          WHERE pd.language_id = " . $language_id . " 
          AND cd.language_id = " . $language_id . "
          AND p.products_status = 1  
      ";

      // 4. KATEGORIE-FILTER (Rekursiv)
      if (!empty($category_list)) {
          $sql_query .= "
          AND p2c.categories_id IN (" . $category_list . ")
          ";
      }

      // 5. KUNDENGRUPPEN-SICHTBARKEITS-FILTER
      // Prüft, ob das Produkt explizit für die Kundengruppe gesperrt ist.
      // Diese Spalte speichert die IDs der Kundengruppen, die das Produkt NICHT sehen dürfen.
      // SICHERHEIT: Integer-Casting verhindert SQL-Injection
      if(defined('GROUP_CHECK') && GROUP_CHECK == 'true') {
        $sql_query .= " AND p.group_permission_" . (int)$customer_group_id . " = 1 ";
      }      

      // 6. Sortierung  -- Wichtig, falls es durch den JOIN mehrfach auftaucht
      $sql_query .= "
          GROUP BY p.products_id, p2c.categories_id, cd.categories_name
          ORDER BY c.sort_order ASC, p.products_sort ASC";

      // 7. Abfrage ausführen und Result-Handle übergeben (STREAMING!)
      $products_query_handle = xtc_db_query($sql_query);

      $generator->renderCover();
      $generator->renderProducts($products_query_handle, $customer_group_id); // Übergabe des Handlers
      // TOC-Seite generieren. Wird als ALLERLETZTE Seite angefügt.
      // Die Variable speichert die Nummer dieser letzten Seite.
      $generator->generateTOC();
      $toc_page_num = $generator->epdf->getNumPages()+1;

      //TOC-Seite verschieben
      // Die TOC-Seite ($toc_page_num) wird nun an die 2. Position verschoben.
      // Die Produktseiten rücken automatisch nach hinten (beginnen nun auf Seite 3).
      $generator->epdf->movePage($toc_page_num, 2);

      $generator->renderEnding();

      /** TCPDF::Output( $name = 'doc.pdf',  $dest = 'I' )
       *  Send the document to a given destination: string, local file or browser.
       *  Description
       *  In the last case, the plug-in may be used (if present) or a download ("Save as" dialog box) may be forced.
       *  The method first calls Close() if necessary to terminate the document.
       *  Parameters
       *  $name
       *   (Optional) (string) The name of the file when saved. 
       *   Note that special characters are removed and blanks characters are replaced with the underscore character.
       *   Default value: 'doc.pdf'
       *  $dest
       *   (Optional) (string) Destination where to send the document. 
       *   It can take one of the following values:
       *     I: send the file inline to the browser (default). 
       *        The plug-in is used if available. 
       *        The name given by name is used when one selects the "Save as" option on the link generating the PDF.
       *     D: send to the browser and force a file download with the name given by name.
       *     F: save to a local server file with the name given by name.
       *     S: return the document as a string (name is ignored).
       *    FI: equivalent to F + I option
       *    FD: equivalent to F + D option
       *     E: return the document as base64 mime multi-part email attachment (RFC 2045)
       *   Default value: 'I'
       */
      $save_to_path = DIR_FS_CATALOG.'media/pdf_catalog/';
      
      // Prüfen ob "Im Browser öffnen" gewünscht ist
      if (isset($_POST['open_in_browser']) && $_POST['open_in_browser'] === '1') {
        // Datei speichern UND inline im Browser öffnen
        $generator->output($save_to_path.$catalog_name.'.pdf', 'FI');
        exit(); // Wichtig: Kein Redirect, damit PDF angezeigt wird
      } else {
        // Standard: Nur speichern, dann zurück zur Übersicht
        $generator->output($save_to_path.$catalog_name.'.pdf', 'F');
        $messageStack->add_session(PDF_CATALOG_TEXT_CATALOG_CREATED.$catalog_name.'.pdf', 'success');
        xtc_redirect(xtc_href_link(TCPDF_FILENAME, 'tab=filelist'));
        exit();
      }

    } catch (Exception $e) {
      $messageStack->add_session(PDF_CATALOG_TEXT_EXCEPTION . $e->getMessage(), 'error');
    }
    xtc_redirect(xtc_href_link(TCPDF_FILENAME));
    exit();
  }

  /**
   * Erstellt eine kleine Test-PDF und prüft, ob die Schriftart die kritischen Unicode-Zeichen unterstützt.
   *
   * @param string $fontname Der von addTTFfont zurückgegebene Name.
   * @return bool True, wenn die PDF erfolgreich erstellt wurde; False bei Fehler.
   */
  function test_font_rendering(string $fontname): void {
    global $messageStack;
    // Definieren Sie die kritischen Zeichen für den Test
    $test_text           = 'Ä, Ö, Ü, ä, ö, ü, ß, µ, @, #, $, € (Euro)';
    $test_text2          = PDF_CATALOG_NEW_PAGE_FONTS_TEXT;
    $pdf_output_filename = "test_".$fontname.".pdf"; 
    $pdf_output_path     = DIR_FS_CATALOG . 'pub/' . $pdf_output_filename;

    try {
      // 1. TCPDF-Instanz im UTF-8-Modus erstellen
      $pdf = new TCPDF('L', 'mm', [180, 40], true, 'UTF-8', false);
      $pdf->setPrintHeader(false);
      $pdf->setPrintFooter(false);
      $pdf->SetAutoPageBreak(FALSE, 0); // Wichtig für Mini-PDFs

      // 2. Registriere die konvertierte Schriftart
      // (Dies ist technisch unnötig, da addTTFfont dies bereits tut,
      // dient aber der Klarheit im Test-Skript)
      $pdf->AddFont($fontname, '', $fontname . '.php');
      
      // 3. Verwende die neue Schriftart

      // 4. Füge eine Seite hinzu und gib den Test-Text aus
      $pdf->AddPage();
      //$pdf->Write(0, "Test-Schrift: {$fontname}\n", '', 0, 'L', true, 0, false, false, 0);
      $pdf->Write(0, PDF_CATALOG_TXT_UNICODE_TEST.":\n", '', 0, 'L', true, 0, false, false, 0);
      $pdf->SetFont($fontname, '', 12, '', false);
      $pdf->Write(0, $test_text, '', 0, 'L', true, 0, false, false, 0);
      $pdf->Write(0, $test_text2, '', 0, 'L', true, 0, false, false, 0);

      // 5. PDF generieren und speichern (I ist wichtig für korrekte Einbettung)
      $pdf->Output($pdf_output_path, 'F');

      // 6. Redirect vorbereiten, um den Test-Zustand anzuzeigen
      if (file_exists($pdf_output_path)) {
        // Fügen Sie den Fontnamen und den PDF-Dateinamen zur URL hinzu
        $redirect_url = TCPDF_FILENAME;
        
        // Führen Sie die Weiterleitung durch
        header('Location: ' . $redirect_url);
        exit; // Wichtig, um die weitere Code-Ausführung zu stoppen
      } else {
        // Wenn die PDF nicht erstellt werden konnte, direkt Fehlermeldung
        throw new \Exception("Test-PDF konnte nicht gespeichert werden.");
      }
    } catch (\Exception $e) {
      // Bei einem Fehler (z.B. Speicherlimit) ist der Test fehlgeschlagen
      if (file_exists($pdf_output_path)) {
          unlink($pdf_output_path);
      }
      // Verwenden Sie $messageStack->add_session() für Fehlermeldungen vor dem Redirect
      $messageStack->add_session(PDF_CATALOG_TEXT_TEST_PDF_ERROR . $e->getMessage(), 'error');
      // Optional: Redirect zurück zur Hauptseite ohne Font-Parameter
      header('Location: ' . TCPDF_FILENAME);
      exit();
    }
  }

  // TrueTypeFont erstellen und speichern
  if (isset($_FILES['fontfile'])&& !empty($_FILES['fontfile']['name'])) {
    $uploadDir = DIR_FS_CATALOG.'pub/';
    $file      = $_FILES['fontfile'];
    $allowed_extensions = ['ttf', 'otf'];
    $allowed_mimes = ['font/sfnt', 'application/font-sfnt', 'font/ttf', 'application/x-font-ttf', 'font/otf', 'application/x-font-otf', 'application/octet-stream'];
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // SICHERHEIT: Umfassende Dateivalidierung
    if ($file['error'] !== UPLOAD_ERR_OK) {
      $messageStack->add_session(PDF_CATALOG_TEXT_UPLOAD_ERROR . $file['error'], 'error');
    } elseif (!in_array($ext, $allowed_extensions)) {
      $messageStack->add_session('❌ '.PDF_CATALOG_TEXT_FONT_UPLOAD_INVALID, 'error');
    } elseif ($file['size'] > 10 * 1024 * 1024) { // Max 10MB
      $messageStack->add_session(PDF_CATALOG_TEXT_FILE_TOO_LARGE, 'error');
    } else {
      // MIME-Type prüfen
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mime  = finfo_file($finfo, $file['tmp_name']);
      //finfo_close($finfo);
           
      if (!in_array($mime, $allowed_mimes)) {
        $messageStack->add_session(PDF_CATALOG_TEXT_INVALID_MIME_TYPE . $mime . ')', 'error');
      } else {
        // Sicherer Dateiname generieren
        $safe_name = preg_replace('/[^a-zA-Z0-9._-]/', '', basename($file['name']));
        if (strlen($safe_name) > 100) $safe_name = substr($safe_name, 0, 100);
        
        $target = $uploadDir . $safe_name;
        
        if (move_uploaded_file($file['tmp_name'], $target)) {
          try {
            // Schrift in TCPDF einfügen
            $fontname = TCPDF_FONTS::addTTFfont($target, 'TrueTypeUnicode', '', 32);
            if ($fontname) {
              test_font_rendering($fontname);
            } else {
              $messageStack->add_session('⚠️ '.PDF_CATALOG_TEXT_FONT_ADD_ERROR, 'warning');
            }
          } catch (Exception $e) {
            $messageStack->add_session('❌ Exception: ' . $e->getMessage(), 'error');
          }
        } else {
          $messageStack->add_session('❌ '.PDF_CATALOG_TEXT_FONT_UPLOAD_ERROR, 'error');
        }
      }
    }
  } else if(isset($_FILES['fontfile'])&& empty($_FILES['fontfile']['name'])) {
    $messageStack->add_session('❌ '.PDF_CATALOG_TEXT_FONT_UPLOAD_NO_FILE, 'error');
  }

  // Pdf-Katalog löschen
  if (isset($_POST['pdf-file'])) {
    $pdf_files_directory = DIR_FS_CATALOG.'media/pdf_catalog/';
    $pdf_to_delete = xtc_db_input($_POST['pdf-file']);
    
    // SICHERHEIT: Dateiname validieren
    if (!preg_match('/^[a-zA-Z0-9_.-]+\.pdf$/i', $pdf_to_delete) || 
        strpos($pdf_to_delete, '..') !== false ||
        strlen($pdf_to_delete) > 100) {
      $messageStack->add_session(PDF_CATALOG_TEXT_INVALID_FILENAME, 'error');
    } else {
      $full_path = $pdf_files_directory . $pdf_to_delete;
      
      // Zusätzliche Sicherheit: Prüfen ob Datei im erlaubten Verzeichnis liegt
      if (realpath($full_path) !== false && 
          strpos(realpath($full_path), realpath($pdf_files_directory)) === 0 &&
          file_exists($full_path) && 
          unlink($full_path)) {
        $messageStack->add_session(PDF_CATALOG_TEXT_PDF_DELETED, 'success');
      } else {
        $messageStack->add_session(PDF_CATALOG_TEXT_PDF_DELETE_ERROR, 'error');
      }
    }
  }

  xtc_redirect(xtc_href_link(TCPDF_FILENAME));
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  // Schriftart löschen (über URL-Parameter)
  if (isset($_GET['action']) && $_GET['action'] === 'delete_font') {
    if (isset($_GET['font_file']) && !empty($_GET['font_file'])) {
      // SICHERHEIT: Font-Namen validieren und sanitisieren
      $fontName = trim($_GET['font_file']);
      // Nur alphanumerische Zeichen, Bindestriche und Unterstriche erlauben
      if (!preg_match('/^[a-zA-Z0-9_-]+$/', $fontName) || strlen($fontName) > 50) {
        $messageStack->add_session(PDF_CATALOG_TEXT_INVALID_FONT_NAME, 'error');
        xtc_redirect(xtc_href_link(TCPDF_FILENAME));
        exit();
      }

      $fontsToDelete = PdfCatalogConfig::findFilesByName(DIR_FS_CATALOG.'pub/', $fontName, false);

      $fontsExists   = !empty($fontsToDelete);

      // Alternativ auch in TCPDF-Verzeichnis suchen
      $tcpdf_font_dir = DIR_FS_EXTERNAL.'bx_composer_libs/modified_tcpdf/vendor/tecnickcom/tcpdf/fonts/';
      if(is_dir($tcpdf_font_dir)) {
        $fontsToDelete  = array_merge($fontsToDelete, PdfCatalogConfig::findFilesByName($tcpdf_font_dir, $fontName, false));
      } else {
        $messageStack->add_session('⚠️ '.PDF_CATALOG_TEXT_TCPDF_FONT_DIR_NOT_FOUND.htmlspecialchars($tcpdf_font_dir), 'warning');
      }
      
      $pdf_filename = 'test_'.strtolower($fontName).'.pdf';
      array_push($fontsToDelete, DIR_FS_CATALOG.'pub/'.$pdf_filename);

      $config = PdfCatalogConfig::getInstance();

      // Felder, in denen Fonts vorkommen
      $fontFields = ['main_font_type', 'cover_font_type', 'toc_font_type', 'product_font_type', 'ending_font_type', 'header_font_type', 'footer_font_type'];

      $used = false;
      foreach ($fontFields as $field) {
        if (strtolower($config->get($field)) === strtolower($fontName)) {
          $config->set($field, 'helvetica'); // Fallback
          $used = true;
        }
      }
      if ($used === true) {
          $config->save();
          $messageStack->add_session(sprintf(PDF_CATALOG_TEXT_FONT_REPLACED, htmlspecialchars($fontName)), 'info');
      }

      if(!empty($fontsToDelete)) {
        $deleted = 0;
        foreach ($fontsToDelete as $file) {
          if (file_exists($file) && unlink($file)) {
            $deleted++;
          }
        }
        if ($deleted > 0) {
          $messageStack->add_session(PDF_CATALOG_TEXT_FONT_DELETE_SUCCESS_1.$fontName.PDF_CATALOG_TEXT_FONT_DELETE_SUCCESS_2, 'success');
        } else {
          $messageStack->add_session(PDF_CATALOG_TEXT_FONT_DELETE_ERROR, 'warning');
        }
      } else {
        $messageStack->add_session(PDF_CATALOG_TEXT_FONT_DELETE_NOT_FOUND, 'warning');
      }
    } else {
      $messageStack->add_session(PDF_CATALOG_TEXT_FONT_DELETE_INVALID, 'error');
    }
    xtc_redirect(xtc_href_link(TCPDF_FILENAME));
    exit();
  }
}
require_once (DIR_WS_INCLUDES.'head.php');

$messageStack->output();
?>
</head>
<!-- header //-->
<?php require(DIR_WS_INCLUDES.'header.php'); ?>
<?php //require_once(DIR_FS_ADMIN.'pdf_catalog_config.php'); ?>
<!-- header_eof //-->
<!-- body //-->
<table class="tableBody">
  <tr>
    <?php //left_navigation
    if (USE_ADMIN_TOP_MENU == 'false') {
      echo '<td class="columnLeft2">'.PHP_EOL;
      echo '<!-- left_navigation //-->'.PHP_EOL;
      require_once(DIR_WS_INCLUDES.'column_left.php');
      echo '<!-- left_navigation eof //-->'.PHP_EOL;
      echo '</td>'.PHP_EOL;
    }
    ?>
    <!-- body_text //-->
    <td class="boxCenter">
      <div class="pageHeadingImage" style="min-width: 45px;">
        <?php echo xtc_image(DIR_WS_ICONS.'heading/bx_pdf_catalog.png', PDF_CATALOG_HEADING_TITLE, '', '', 'style="max-height: 32px;"'); ?>
      </div>
      <div class="pageHeading flt-l">
        <?php echo PDF_CATALOG_HEADING_TITLE; ?>
        <div class="main pdg2">
          <?php echo PDF_CATALOG_INTRO_TEXT; ?>
        </div>
      </div>
      <div class="clear"></div>

      <table class="tableCenter" style="margin-top: 5px;">
        <tr>
          <td class="boxCenterLeft">
            <?php echo xtc_draw_form('config', TCPDF_FILENAME, '', 'post', 'enctype="multipart/form-data" id="configForm"', true).PHP_EOL; ?>
            <div class="main" style="display: flex; flex-direction: row; justify-content: center; align-items: center; background: #AF417E; border-radius: 4px; margin: 0 0 5px 0; padding: 4px 0 2px 0;">
              <div class="main" style="margin: 5px 10px;"><span style="display: inline-block; margin-bottom: 2px; color: #FFFFFF;"><?php echo PDF_CATALOG_TEXT_CUSTOMER_GROUP; ?>:</span>
<?php 
  $select_data = array(
    array('id' => '', 'text' => (PDF_CATALOG_TXT_ALL_CUSTOMERS)),
  );
  $customers_statuses_array = array();
  $customers_statuses_query = xtc_db_query("SELECT customers_status_id, 
                                                   customers_status_name 
                                              FROM ".TABLE_CUSTOMERS_STATUS." 
                                             WHERE language_id = '".(int)$_SESSION['languages_id']."' 
                                          ORDER BY customers_status_id");
  while ($customers_statuses = xtc_db_fetch_array($customers_statuses_query)) {
    $customers_statuses_array[] = array('id' => $customers_statuses['customers_status_id'],
                                        'text' => $customers_statuses['customers_status_name']);
  } 
  echo xtc_draw_pull_down_menu('customer_group_id', array_merge($select_data, $customers_statuses_array), $config->get('customer_group_id'), 'style="min-width: 160px;"');
?>
              </div>
              
              <div class="main" style="margin: 5px 10px;"><span style="display: inline-block; margin-bottom: 2px; color: #FFFFFF;"><?php echo PDF_CATALOG_TEXT_LANGUAGE; ?>:</span>
<?php
  $languages_array = array();
  $languages_query = xtc_db_query("SELECT languages_id, name FROM ".TABLE_LANGUAGES." ORDER BY name");
  
  while ($languages = xtc_db_fetch_array($languages_query)) {
    $languages_array[] = array('id' => $languages['languages_id'],
                               'text' => $languages['name']);
  }
  echo xtc_draw_pull_down_menu('language_id', $languages_array, $config->get('language_id'), 'style="min-width: 160px;"');
?>
              </div>
              
              <div class="main" style="margin: 5px 10px;"><span style="display: inline-block; margin-bottom: 2px; color: #FFFFFF;"><?php echo PDF_CATALOG_TEXT_CURRENCY; ?>:</span>
<?php
  $currencies_array = array();
  $currencies_query = xtc_db_query("SELECT title, code FROM ".TABLE_CURRENCIES." WHERE status = '1'");
    
  while ($currencies = xtc_db_fetch_array($currencies_query)) {
    $currencies_array[] = array('id' => $currencies['code'],
                               'text' => $currencies['title']);
  }
  echo xtc_draw_pull_down_menu('currencies_code', $currencies_array, $config->get('currencies_code'), 'style="min-width: 160px;"');
?>
              </div>

              <div class="main" style="margin: 5px 10px;"><span style="display: inline-block; margin-bottom: 2px; color: #FFFFFF;"><?php echo PDF_CATALOG_TEXT_CATEGORY; ?>:</span>
<?php echo xtc_draw_pull_down_menu('category_id',  xtc_get_category_tree('0'), $config->get('category_id'), 'style="min-width: 160px;"'); ?>
              </div>

              <div class="main" style="margin: 5px 10px; white-space: nowrap;">
                <span style="display: inline-block; margin-bottom: 2px; color: #FFFFFF;"><?php echo PDF_CATALOG_TEXT_OPEN_IN_BROWSER; ?>:</span>
                <label style="display: inline-block; position: relative; align-items: center; color: #FFFFFF; margin-right: 10px; padding: 5px 5px; border-radius: 50%; background-color: #f0b6d6; color: #000;">
                  <input type="checkbox" name="open_in_browser" value="1" style="margin-right: 5px;">
                </label>
                <button id="pdf_generate" type="submit" name="generate_pdf" class="btn" style="margin: 0; display: none;"><?php echo PDF_CATALOG_BUTTON_GENERATE; ?></button>
                <button id="pdf_save_config" type="submit" name="save_config" class="btn"" style="margin: 0; display: none;"><?php echo PDF_CATALOG_BUTTON_SAVE; ?></button>
              </div>
            </div>

            <div class="tabs">
              <ul class="tab-nav">
                <li><a href="#tab-global"><?php echo PDF_CATALOG_TAB_GLOBAL; ?></a></li>
                <li><a href="#tab-design"><?php echo PDF_CATALOG_TAB_DESIGN; ?></a></li>
                <li><a href="#tab-cover"><?php echo PDF_CATALOG_TAB_COVER; ?></a></li>
                <li><a href="#tab-toc"><?php echo PDF_CATALOG_TAB_TOC; ?></a></li>
                <li><a href="#tab-product"><?php echo PDF_CATALOG_TAB_PRODUCT; ?></a></li>
                <li><a href="#tab-ending"><?php echo PDF_CATALOG_TAB_ENDING; ?></a></li>
<?php
if($config->get('pdf_filelist') === 'y') {
  echo '<li><a href="#tab-filelist" class="file_list">'.PDF_CATALOG_TAB_FILELIST.'</a></li>';
}
?>
                <li><a href="#tab-help"><?php echo PDF_CATALOG_TAB_HELP; ?></a></li>
              </ul>

              <div class="tab-content">

                <div id="tab-global">
                  <table class="tableBoxCenter collapse">
                    <tr class="dataTableHeadingRow">
                      <td class="dataTableHeadingContent" colspan="3"><?php echo PDF_CATALOG_TAB_GLOBAL; ?></td>
                    </tr>

                    <tr class="dataTableRow">
                      <td class="dataTableContent" style="width: 20%;"><strong><?php echo PDF_CATALOG_TAB_FILELIST; ?></strong></td>
                      <td class="dataTableContent" style="width: 20%;">
                        <?php echo draw_on_off_selection('pdf_filelist', $listYesNo, $config->get('pdf_filelist')); ?>
                      </td>
                      <td class="dataTableContent" style="width: 60%;">&nbsp;</td>
                    </tr>

                    <tr class="dataTableRow">
                      <td class="dataTableContent"><strong><?php echo PDF_CATALOG_SHOPNAME; ?></strong></td>
                      <td class="dataTableContent">
                        <?php echo xtc_draw_input_field('shop_name', $config->get('shop_name')); ?>
                      </td>
                      <td class="dataTableContent">&nbsp;</td>
                    </tr>

                    <tr class="dataTableRow">
                      <td class="dataTableContent"><strong><?php echo PDF_CATALOG_SHOPURL; ?></strong></td>
                      <td class="dataTableContent">
                        <?php echo xtc_draw_input_field('shop_url', $config->get('shop_url')); ?>
                      </td>
                      <td class="dataTableContent">&nbsp;</td>
                    </tr>

                    <tr class="dataTableRow">
                      <td class="dataTableContent"><strong><?php echo PDF_CATALOG_CREATOR; ?></strong></td>
                      <td class="dataTableContent">
                        <?php echo xtc_draw_input_field('pdf_catalog_creator', $config->get('pdf_catalog_creator')); ?>
                      </td>
                      <td class="dataTableContent">&nbsp;</td>
                    </tr>

                    <tr class="dataTableRow">
                      <td class="dataTableContent"><strong><?php echo PDF_CATALOG_AUTHOR; ?></strong></td>
                      <td class="dataTableContent">
                        <?php echo xtc_draw_input_field('pdf_catalog_author', $config->get('pdf_catalog_author')); ?>
                      </td>
                      <td class="dataTableContent">&nbsp;</td>
                    </tr>
                    <tr class="dataTableRow">
                      <td class="dataTableContent"><strong><?php echo PDF_CATALOG_TITLE; ?></strong></td>
                      <td class="dataTableContent">
                        <?php echo xtc_draw_input_field('pdf_catalog_title', $config->get('pdf_catalog_title')); ?>
                      </td>
                      <td class="dataTableContent">&nbsp;</td>
                    </tr>

                    <tr class="dataTableRow">
                      <td class="dataTableContent"><strong><?php echo PDF_CATALOG_SUBJECT; ?></strong></td>
                      <td class="dataTableContent">
                        <?php echo xtc_draw_input_field('pdf_catalog_subject', $config->get('pdf_catalog_subject')); ?>
                      </td>
                      <td class="dataTableContent">&nbsp;</td>
                    </tr>

                    <tr class="dataTableRow">
                      <td class="dataTableContent"><strong><?php echo PDF_CATALOG_KEYWORDS; ?></strong></td>
                      <td class="dataTableContent">
                        <?php echo xtc_draw_input_field('pdf_catalog_keywords', $config->get('pdf_catalog_keywords')); ?>
                      </td>
                      <td class="dataTableContent">&nbsp;</td>
                    </tr>
                    
                  </table>
                </div>
                <!-- end tab-global //-->

                <div id="tab-design">
                  <table class="tableBoxCenter collapse">
                    <tbody>
                      <tr class="dataTableHeadingRow">
                        <td class="dataTableHeadingContent" colspan="4"><?php echo PDF_CATALOG_TAB_DESIGN; ?></td>
                      </tr>

                      <tr class="dataTableRow">
                        <td class="dataTableContent" style="width: 25%;"><strong><?php echo PDF_CATALOG_ORIENTATION; ?></strong></td>
                        <td class="dataTableContent" style="width: 25%;">
                          <?php
                          $orientationArray = array(
                                                array('id' => 'P', 
                                                      'text' => PDF_CATALOG_ORIENTATION_P),
                                                array('id' => 'L', 
                                                      'text' => PDF_CATALOG_ORIENTATION_L)
                                              );
                          echo draw_on_off_selection('orientation', $orientationArray, $config->get('orientation'));
                          ?>
                        </td>
                        <td class="dataTableContent" style="width: 25%;"><strong><?php echo PDF_CATALOG_PAGE_FORMAT; ?></strong></td>
                        <td class="dataTableContent" style="width: 25%;"><?php
                            $formatArray = array(
                                            array('id' => 'A3',
                                                  'text' => 'Din A3'),
                                            array('id' => 'A4',
                                                  'text' => 'Din A4'),
                                            array('id' => 'A5',
                                                  'text' => 'Din A5'),
                                            array('id' => 'A6',
                                                  'text' => 'Din A6'),
                                            array('id' => 'Letter',
                                                  'text' => 'US Letter'),
                                            array('id' => 'Legal',
                                                  'text' => 'US Legal')
                                          );
                          echo xtc_draw_pull_down_menu('format', $formatArray, $config->get('format'), 'style="min-width: 160px;"');
                          ?></td>
                      </tr>

                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_STANDARD_MODES; ?></strong></td>
                        <td class="dataTableContent">
                          <?php
                            echo PDF_CATALOG_STANDARD_MODES_HEADER.'<br>'.draw_on_off_selection('header_mode_default', $listHeaderMode, $config->get('header_mode_default'));
                          ?>
                        </td>
                        <td class="dataTableContent">
                          <?php
                            echo PDF_CATALOG_STANDARD_MODES_FOOTER.'<br>'.draw_on_off_selection('footer_mode_default', $listHeaderMode, $config->get('footer_mode_default'));
                          ?>
                        </td>
                        <td class="dataTableContent">&nbsp;</td>
                      </tr>

                      <tr class="dataTableRow">
                        <td class="dataTableContent" style="vertical-align: top !important;"><br>
                          <strong><?php echo PDF_CATALOG_PAGE_MARGINS; ?></strong>
                        </td>
                        <td class="dataTableContent">
                          <?php                            
                          echo '<label for="pdf_catalog_margin_top" class="inline-block">'.PDF_CATALOG_PAGE_MARGINS_TOP.' <span>in mm</span></label><br />';
                          echo xtc_draw_input_field('pdf_catalog_margin_top', $config->get('pdf_catalog_margin_top'),'id="pdf_catalog_margin_top"', false, 'number');

                          echo '<label for="pdf_catalog_margin_left" class="inline-block">'.PDF_CATALOG_PAGE_MARGINS_LEFT.' <span>in mm</span></label><br />';
                          echo xtc_draw_input_field('pdf_catalog_margin_left', $config->get('pdf_catalog_margin_left'),'id="pdf_catalog_margin_left"', false, 'number');
                          
                          echo'<hr>';
                          echo '<label for="pdf_catalog_margin_header" class="inline-block">'.PDF_CATALOG_PAGE_MARGINS_HEADER.' <span>in mm</span></label><br />';
                          echo xtc_draw_input_field('pdf_catalog_margin_header', $config->get('pdf_catalog_margin_header'),'id="pdf_catalog_margin_header"', false, 'number');
                          ?>
                        </td>
                        <td class="dataTableContent">
                          <?php
                          echo '<label for="pdf_catalog_margin_bottom" class="inline-block">'.PDF_CATALOG_PAGE_MARGINS_BOTTOM.' <span>in mm</span></label><br />';
                          echo xtc_draw_input_field('pdf_catalog_margin_bottom', $config->get('pdf_catalog_margin_bottom'),'id="pdf_catalog_margin_bottom"', false, 'number');
                          echo '<label for="pdf_catalog_margin_right" class="inline-block">'.PDF_CATALOG_PAGE_MARGINS_RIGHT.' <span>in mm</span></label><br />';
                          echo xtc_draw_input_field('pdf_catalog_margin_right', $config->get('pdf_catalog_margin_right'),'id="pdf_catalog_margin_right"', false, 'number');
                          echo'<hr>';
                          echo '<label for="pdf_catalog_margin_footer" class="inline-block">'.PDF_CATALOG_PAGE_MARGINS_FOOTER.' <span>in mm</span></label><br />';
                          echo xtc_draw_input_field('pdf_catalog_margin_footer', $config->get('pdf_catalog_margin_footer'),'id="pdf_catalog_margin_footer"', false, 'number');
                          ?>                            
                        </td>
                        <td class="dataTableContent"><?php echo PDF_CATALOG_PAGE_MARGINS_INFO; ?></td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent" rowspan="3" style="vertical-align: top !important;"><br><strong><?php echo PDF_CATALOG_HEADER_LOGO; ?></strong></td>
                        <td class="dataTableContent" rowspan="3">
<?php
if(!empty($config->get('pdf_header_logo'))) {
  $srcPath  = DIR_WS_IMAGES.'pdf_catalog/';
  $srcImage = basename($config->get('pdf_header_logo'));
  if(file_exists($config->get('pdf_header_logo'))) {
    echo '<div class="thumb">'.PHP_EOL
        .'  <!-- Fancybox-Link mit Thumbnail -->'.PHP_EOL
        .'  <a href="'.$srcPath.$srcImage.'" data-fancybox="pdf_header_logo" data-caption="'.$srcImage.'">'.PHP_EOL
        .xtc_image($srcPath.$srcImage.'?ver='.time(), $srcImage, '', '', 'style="max-width: 100%;"').PHP_EOL
        .'  </a>'.PHP_EOL
        .'  <!-- Overlay mit Dateiname + Delete-Checkbox -->'.PHP_EOL
        .'  <div class="overlay">'.PHP_EOL
        
        .'    <label class="delete-btn">'.PHP_EOL
        .xtc_draw_selection_field('pdf_header_logo_delete', 'checkbox', '1', false, '', 'noStyling="true" id="pdf_header_logo"').PHP_EOL
        .'      <span class="label-text">'.PDF_CATALOG_TXT_DELETE.'</span>'.PHP_EOL
        .'    </label>'.PHP_EOL
        .'  </div>'.PHP_EOL
        .'</div>'.PHP_EOL;
    }
  } else {
  echo xtc_draw_file_field('pdf_header_logo', false, 'accept="image/*" class="excludeValidation"');
}
?>
                        </td>
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_HEADER_LOGO_WIDTH; ?></strong> in mm</td>
                        <td class="dataTableContent">
                          <?php
                          echo xtc_draw_input_field('pdf_header_logo_width', (int)$config->get('pdf_header_logo_width', 30), '', false, 'number');
                          ?></td>
                      </tr>

                      <tr class="dataTableRow" style="background: none repeat scroll 0 0 rgba(175, 65, 126, 0.1);">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_HEADER_TEXT_COLOR; ?></strong></td>
                        <td class="dataTableContent"><?php echo xtc_draw_input_field('pdf_header_text_color', $config->get('pdf_header_text_color'), '', false, 'color'); ?></td>
                      </tr>

                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_HEADER_LINE_COLOR; ?></strong></td>
                        <td class="dataTableContent"><?php echo xtc_draw_input_field('pdf_header_line_color', $config->get('pdf_header_line_color'), '', false, 'color'); ?></td>
                      </tr>
<?php
function bereinige_schriftfamilienname(string $name): string {
  
  // Alle Stil-Wörter, die entfernt werden sollen (absteigend nach Länge sortiert)
  // Muss nach LÄNGE (absteigend) sortiert werden, um "Bold Italic" vor "Bold" zu entfernen
  $style_words_to_remove = [
      'SemiboldItalic', 'ExtraBoldItalic', 'BoldItalic', 'LightItalic',
      'SemiBold', 'ExtraBold', 'BlackItalic', 'MediumItalic',
      'Condensed', 'Oblique', 'Italic', 'Regular', 'Medium', 
      'Light', 'Bold', 'Thin', 'Black', 
      ' ', '-', '_'
  ];

  $original_name = trim($name);
  $cleaned_name  = $original_name;
  
  // Führe eine Schleife aus, solange sich der Name ändert
  do {
      $previous_name = $cleaned_name;

      foreach ($style_words_to_remove as $word) {
          
          // Muster: Suche das Stilwort am Ende des Strings, optional gefolgt von Trennzeichen.
          // Verwenden Sie preg_replace, um alle möglichen Trennzeichen/Enden zu erfassen.
          $pattern = '/(?:[\s\-_]*)?' . preg_quote($word, '/') . '$/i';
          
          $temp_name = preg_replace($pattern, '', $cleaned_name);
          
          // Wenn eine erfolgreiche Ersetzung stattgefunden hat
          if ($temp_name !== $cleaned_name) {
              $cleaned_name = trim($temp_name);
              // Beginne die innere Schleife neu, da sich der Name geändert hat
              break; 
          }
      }

  // Wiederhole, solange sich der Name in der inneren Schleife geändert hat (z.B. entfernt erst "Italic", dann "Bold")
  } while ($previous_name !== $cleaned_name);
  
  // Entferne alle verbleibenden Trennzeichen am Ende (falls z.B. nur ein Bindestrich übrig blieb)
  return trim($cleaned_name, " \-_");
}

$fonts = array();

// 1. Definition der TCPDF-Ausschluss-Muster
$patterns_to_exclude = '/(cs|ct|jp|kr|cid|dejavusanscondensed|pdfa|symbol|zapfdingbats)\.php$/i';

// 2. Definition des Mappings von Suffixen zu lesbaren Stil-Namen
// Dies ist die robusteste Methode zur Stilerkennung.
$style_suffix_map = [
  // Wichtigste Suffixe zuerst
  'bi' => 'Bold Italic', 
  'b'  => 'Bold',
  'i'  => 'Italic',
  
  // Häufige volle Stil-Namen
  'bolditalic' => 'Bold Italic',
  'bold'       => 'Bold',
  'italic'     => 'Italic',
  'light'      => 'Light',
  'medium'     => 'Medium',
  'semibold'   => 'Semibold',
  'extrabold'  => 'Extrabold',
  'regular'    => 'Regular',
];

$font_path = DIR_FS_EXTERNAL.'bx_composer_libs/modified_tcpdf/vendor/tecnickcom/tcpdf/fonts/';

foreach (glob($font_path . '*.php') as $filename) {
  
  $base_filename_ext = basename($filename); 
  $font_id           = pathinfo($filename, PATHINFO_FILENAME); // Technischer Name (z.B. 'arialb')

  // 3. ERSTER FILTER: Ausschluss von CJK- und Core-Fonts
  if (preg_match($patterns_to_exclude, $base_filename_ext)) {
      continue;
  }

  $fontfile = @file_get_contents($filename);
  
  if ($fontfile === false || strpos($fontfile, '$name=') === false) {
      continue;
  }

  // 4. Lesbaren Familiennamen aus der Datei extrahieren
  if (preg_match("/[$]name='(.*)';/i", $fontfile, $fontname) && isset($fontname[1])) {
    
      // NEU: Bereinige den Namen, um den Stil zu entfernen
      $readable_name = bereinige_schriftfamilienname(trim($fontname[1]));
      $style         = ''; // Standardwert

      // 5. STILANALYSE ÜBER DATEINAMEN (Kern der Lösung)
      // Iteriere über die Mappings, um das längste passende Suffix zu finden
      foreach ($style_suffix_map as $suffix => $readable_style) {
          // Prüft, ob der technische Name (z.B. 'dejavusansb') auf das Suffix endet
          if (substr($font_id, -strlen($suffix)) === $suffix) {
              $style = $readable_style;
              // Optional: Die Basis-ID könnte hier bereinigt werden, aber wir brauchen die volle ID für SetFont()
              break; 
          }
      }
      
      // Letzte Prüfung: Wenn kein Stil gefunden wurde, aber der Dateiname nicht auf 'regular' endet, 
      // wird angenommen, dass es die Basis-Regular-Variante ist.
      if (empty($style)) {
          $style = 'Regular';
      }
      
      // 6. Hinzufügen zum Array
      $display_text = $readable_name . " (" . $style . ")";

      if (!empty($readable_name) && !array_key_exists($font_id, $fonts)) {
          $fonts[$font_id] = array(
              'id'   => $font_id, // Z.B. 'arialb' -> Für SetFont()
              'text' => $display_text // Z.B. 'Arial (Bold)'
          );
      }

      // Sortiere das Array nach dem Schlüssel 'text'
      usort($fonts, function($a, $b) {
        return ($a['text'] ?? '') <=> ($b['text'] ?? '');
      });
  }
  
  unset($fontfile);
}
?>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><strong><?php echo PDF_CATALOG_FOOTER_TEXT_COLOR; ?></strong></td>
                        <td class="dataTableContent"><?php echo xtc_draw_input_field('pdf_footer_text_color', $config->get('pdf_footer_text_color'), '', false, 'color'); ?></td>
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_FOOTER_LINE_COLOR; ?></strong></td>
                        <td class="dataTableContent"><?php echo xtc_draw_input_field('pdf_footer_line_color', $config->get('pdf_footer_line_color'), '', false, 'color'); ?></td>
                      </tr>

                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_HEADER_FONT_TYPE; ?></strong></td>
                        <td class="dataTableContent"><?php echo xtc_draw_pull_down_menu('header_font_type', $fonts, $config->get('header_font_type')); ?></td>
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_HEADER_FONT_SIZE; ?></strong></td>
                        <td class="dataTableContent"><?php echo xtc_draw_input_field('header_font_size', (int)$config->get('header_font_size', 10), '', false, 'number');?></td>
                      </tr>

                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_FOOTER_FONT_TYPE; ?></strong></td>
                        <td class="dataTableContent"><?php echo xtc_draw_pull_down_menu('footer_font_type', $fonts, $config->get('footer_font_type')); ?></td>
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_FOOTER_FONT_SIZE; ?></strong></td>
                        <td class="dataTableContent"><?php echo xtc_draw_input_field('footer_font_size', (int)$config->get('footer_font_size', 10), '', false, 'number');?></td>
                      </tr>

                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_FONT_TYPE_MAIN; ?></strong>                          
                      </td>
                        <td class="dataTableContent"><?php echo xtc_draw_pull_down_menu('main_font_type', $fonts, $config->get('main_font_type')); ?></td>
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_FONT_SIZE_MAIN; ?></strong></td>
                        <td class="dataTableContent"><?php echo xtc_draw_input_field('main_font_size', (int)$config->get('main_font_size', 10), '', false, 'number');?></td>
                      </tr>

                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_DEFAULT_BG_COLOR; ?></strong></td>
                        <td class="dataTableContent">
                          <?php echo xtc_draw_input_field('pdf_page_default_bgcolor', $config->get('pdf_page_default_bgcolor'), '', false, 'color'); ?>
                        </td>
                        <td class="dataTableContent"><?php echo PDF_CATALOG_DEFAULT_BG_COLOR_DESC; ?></td>
                        <td class="dataTableContent"></td>
                      </tr>

                    </tbody>
                  </table>
                </div>
                <!-- end tab-design //-->

                <div id="tab-cover">
                  <table class="tableBoxCenter collapse">
                    <tbody>
                      <tr class="dataTableHeadingRow">
                        <td class="dataTableHeadingContent" colspan="4"><?php echo PDF_CATALOG_TAB_COVER; ?></td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent" style="width: 20%;"><strong><?php echo PDF_CATALOG_STANDARD_MODES_HEADER; ?></strong></td>
                        <td class="dataTableContent" style="width: 25%;">
                          <?php

                            echo draw_on_off_selection('cover_header_mode', $listHeaderMode, $config->get('cover_header_mode'));
                          ?>
                        </td>
                        <td class="dataTableContent" style="width: 55%;">
                          <ul>
                            <li><?php echo PDF_CATALOG_TXT_NONE_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_STANDARD_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_CUSTOM_INFO; ?></li>
                          </ul>
                        </td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_STANDARD_MODES_FOOTER; ?></strong></td>
                        <td class="dataTableContent">
                          <?php
                            echo draw_on_off_selection('cover_footer_mode', $listHeaderMode, $config->get('cover_footer_mode'));
                          ?>
                        </td>
                        <td class="dataTableContent">
                          <ul>
                            <li><?php echo PDF_CATALOG_TXT_NONE_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_STANDARD_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_CUSTOM_INFO; ?></li>
                          </ul>
                        </td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_BGCOLOR; ?></strong></td>
                        <td class="dataTableContent">
                          <?php echo xtc_draw_input_field('cover_bgcolor', $config->get('cover_bgcolor'), '', false, 'color'); ?>
                        </td>
                        <td class="dataTableContent" colspan="2">&nbsp;</td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_BGIMAGE; ?></strong></td>
                        <td class="dataTableContent">
<?php
if(!empty($config->get('cover_bgimage'))) {
  $srcPath  = DIR_WS_IMAGES.'pdf_catalog/';
  $srcImage = basename($config->get('cover_bgimage'));
  if(file_exists($config->get('cover_bgimage'))) {
    echo '<div class="thumb">'.PHP_EOL
        .'  <!-- Fancybox-Link mit Thumbnail -->'.PHP_EOL
        .'  <a href="'.$srcPath.$srcImage.'" data-fancybox="cover_bgimage" data-caption="'.$srcImage.'">'.PHP_EOL
        .xtc_image($srcPath.$srcImage.'?ver='.time(), $srcImage, '', '', 'style="max-width: 100%;"').PHP_EOL
        .'  </a>'.PHP_EOL
        .'  <!-- Overlay mit Dateiname + Delete-Checkbox -->'.PHP_EOL
        .'  <div class="overlay">'.PHP_EOL
        
        .'    <label class="delete-btn">'.PHP_EOL
        .xtc_draw_selection_field('cover_bgimage_delete', 'checkbox', '1', false, '', 'noStyling="true" id="delete_cover"').PHP_EOL
        .'      <span class="label-text">'.PDF_CATALOG_TXT_DELETE.'</span>'.PHP_EOL
        .'    </label>'.PHP_EOL
        .'  </div>'.PHP_EOL
        .'</div>'.PHP_EOL;
    }
  } else {
  echo xtc_draw_file_field('cover_bgimage', false, 'accept="image/*"');
}
?>
                        </td>
                        <td class="dataTableContent" colspan="2">&nbsp;</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <!-- end tab-cover //-->

                <div id="tab-toc">
                  <table class="tableBoxCenter collapse">
                    <tbody>
                      <tr class="dataTableHeadingRow">
                        <td class="dataTableHeadingContent" colspan="3"><?php echo PDF_CATALOG_TAB_TOC; ?></td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent" style="width: 20%;"><strong><?php echo PDF_CATALOG_TOC_PRODUCTS; ?></strong></td>
                        <td class="dataTableContent" style="width: 25%;">
                          <?php
                            $listTocProdArray = array(
                              array('id' => 'y',
                                    'text' => PDF_CATALOG_TEXT_YES),
                              array('id' => 'n',
                                    'text' => PDF_CATALOG_TEXT_NO)
                            );
                            echo draw_on_off_selection('pdf_toc_include_products', $listTocProdArray, $config->get('pdf_toc_include_products'));
                          ?>
                        </td>
                        <td class="dataTableContent" style="width: 55%;">
                          <?php echo PDF_CATALOG_TOC_PRODUCTS_DESC; ?>
                        </td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent" style="width: 20%;"><strong><?php echo PDF_CATALOG_STANDARD_MODES_HEADER; ?></strong></td>
                        <td class="dataTableContent" style="width: 25%;">
                          <?php
                            echo draw_on_off_selection('toc_header_mode', $listHeaderMode, $config->get('toc_header_mode'));
                          ?>
                        </td>
                        <td class="dataTableContent" style="width: 55%;">
                          <ul style="margin: 0; padding: 0;">
                            <li><?php echo PDF_CATALOG_TXT_NONE_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_STANDARD_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_CUSTOM_INFO; ?></li>
                          </ul>
                        </td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_STANDARD_MODES_FOOTER; ?></strong></td>
                        <td class="dataTableContent">
                          <?php
                            echo draw_on_off_selection('toc_footer_mode', $listHeaderMode, $config->get('toc_footer_mode'));
                          ?>
                        </td>
                        <td class="dataTableContent">
                          <ul style="margin: 0; padding: 0;">
                            <li><?php echo PDF_CATALOG_TXT_NONE_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_STANDARD_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_CUSTOM_INFO; ?></li>
                          </ul>
                        </td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_BGCOLOR; ?></strong></td>
                        <td class="dataTableContent">
                          <?php echo xtc_draw_input_field('toc_bgcolor', $config->get('toc_bgcolor'), '', false, 'color'); ?>
                        </td>
                        <td class="dataTableContent">&nbsp;</td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_BGIMAGE; ?></strong></td>
                        <td class="dataTableContent">
<?php
if(!empty($config->get('toc_bgimage'))) {
  $srcPath  = DIR_WS_IMAGES.'pdf_catalog/';
  $srcImage = basename($config->get('toc_bgimage'));
  if(file_exists($config->get('toc_bgimage'))) {
    echo '<div class="thumb">'.PHP_EOL
        .'  <!-- Fancybox-Link mit Thumbnail -->'.PHP_EOL
        .'  <a href="'.$srcPath.$srcImage.'" data-fancybox="toc_bgimage" data-caption="'.$srcImage.'">'.PHP_EOL
        .xtc_image($srcPath.$srcImage.'?ver='.time(), $srcImage, '', '', 'style="max-width: 100%;"').PHP_EOL
        .'  </a>'.PHP_EOL
        .'  <!-- Overlay mit Dateiname + Delete-Checkbox -->'.PHP_EOL
        .'  <div class="overlay">'.PHP_EOL
        
        .'    <label class="delete-btn">'.PHP_EOL
        .xtc_draw_selection_field('toc_bgimage_delete', 'checkbox', '1', false, '', 'noStyling="true" id="delete_toc"').PHP_EOL
        .'      <span class="label-text">'.PDF_CATALOG_TXT_DELETE.'</span>'.PHP_EOL
        .'    </label>'.PHP_EOL
        .'  </div>'.PHP_EOL
        .'</div>'.PHP_EOL;
    }
  } else {
  echo xtc_draw_file_field('toc_bgimage', false, 'accept="image/*"');
}
?>
                        </td>
                        <td class="dataTableContent">&nbsp;</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <!-- end tab-toc //-->

                <div id="tab-product">
                  <table class="tableBoxCenter collapse">
                    <tbody>
                      <tr class="dataTableHeadingRow">
                        <td class="dataTableHeadingContent" colspan="3"><?php echo PDF_CATALOG_TAB_PRODUCT; ?></td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent" style="width: 20%;"><strong><?php echo PDF_CATALOG_STANDARD_MODES_HEADER; ?></strong></td>
                        <td class="dataTableContent" style="width: 25%;">
                          <?php
                            echo draw_on_off_selection('product_header_mode', $listHeaderMode, $config->get('product_header_mode'));
                          ?>
                        </td>
                        <td class="dataTableContent" style="width: 55%;">
                          <ul>
                            <li><?php echo PDF_CATALOG_TXT_NONE_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_STANDARD_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_CUSTOM_INFO; ?></li>
                          </ul>
                        </td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_STANDARD_MODES_FOOTER; ?></strong></td>
                        <td class="dataTableContent">
                          <?php
                            echo draw_on_off_selection('product_footer_mode', $listHeaderMode, $config->get('product_footer_mode'));
                          ?>
                        </td>
                        <td class="dataTableContent">
                          <ul>
                            <li><?php echo PDF_CATALOG_TXT_NONE_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_STANDARD_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_CUSTOM_INFO; ?></li>
                          </ul>
                        </td>
                      </tr>

                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_TXT_ATTRIBUTE_IMAGES_TITLE; ?></strong></td>
                        <td class="dataTableContent">
                          <?php
                            echo draw_on_off_selection('product_attribute_images', $listYesNo, $config->get('product_attribute_images'));
                          ?>
                        </td>
                        <td class="dataTableContent">
                          <?php echo PDF_CATALOG_TXT_ATTRIBUTE_IMAGES_DESC; ?>
                        </td>
                      </tr>

                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_TXT_MORE_IMAGES_TITLE; ?></strong></td>
                        <td class="dataTableContent">
                          <?php
                            echo draw_on_off_selection('product_more_images', $listYesNo, $config->get('product_more_images'));
                          ?>
                        </td>
                        <td class="dataTableContent">
                          <?php echo PDF_CATALOG_TXT_MORE_IMAGES_DESC; ?>
                        </td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_TXT_DESCRIPTION_TITLE; ?></strong></td>
                        <td class="dataTableContent">
                          <?php
                            $descriptionArray = array(
                              array('id' => 'none',
                                    'text' => DESC_TXT_NONE),
                              array('id' => 'short',
                                    'text' => DESC_TXT_SHORT),
                              array('id' => 'long',
                                    'text' => DESC_TXT_LONG)
                            );
                            echo draw_on_off_selection('product_description', $descriptionArray, $config->get('product_description'));
                          ?>
                        </td>
                        <td class="dataTableContent">
                          <?php echo PDF_CATALOG_TXT_DESCRIPTION_DESC; ?>
                        </td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_BGCOLOR; ?></strong></td>
                        <td class="dataTableContent">
                          <?php echo xtc_draw_input_field('product_bgcolor', $config->get('product_bgcolor'), '', false, 'color'); ?>
                        </td>
                        <td class="dataTableContent">&nbsp;</td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_BGIMAGE; ?></strong></td>
                        <td class="dataTableContent">
<?php
if(!empty($config->get('product_bgimage'))) {
  $srcPath  = DIR_WS_IMAGES.'pdf_catalog/';
  $srcImage = basename($config->get('product_bgimage'));
  if(file_exists($config->get('product_bgimage'))) {
    echo '<div class="thumb">'.PHP_EOL
        .'  <!-- Fancybox-Link mit Thumbnail -->'.PHP_EOL
        .'  <a href="'.$srcPath.$srcImage.'" data-fancybox="product_bgimage" data-caption="'.$srcImage.'">'.PHP_EOL
        .xtc_image($srcPath.$srcImage.'?ver='.time(), $srcImage, '', '', 'style="max-width: 100%;"').PHP_EOL
        .'  </a>'.PHP_EOL
        .'  <!-- Overlay mit Dateiname + Delete-Checkbox -->'.PHP_EOL
        .'  <div class="overlay">'.PHP_EOL
        
        .'    <label class="delete-btn">'.PHP_EOL
        .xtc_draw_selection_field('product_bgimage_delete', 'checkbox', '1', false, '', 'noStyling="true" id="delete_product"').PHP_EOL
        .'      <span class="label-text">'.PDF_CATALOG_TXT_DELETE.'</span>'.PHP_EOL
        .'    </label>'.PHP_EOL
        .'  </div>'.PHP_EOL
        .'</div>'.PHP_EOL;
    }
  } else {
  echo xtc_draw_file_field('product_bgimage', false, 'accept="image/*"');
}
?>
                        </td>
                        <td class="dataTableContent">&nbsp;</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <!-- end tab-product //-->

                <div id="tab-ending">
                  <table class="tableBoxCenter collapse">
                    <tbody>
                      <tr class="dataTableHeadingRow">
                        <td class="dataTableHeadingContent" colspan="3"><?php echo PDF_CATALOG_TAB_ENDING; ?></td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent" style="width: 20%;"><strong><?php echo PDF_CATALOG_STANDARD_MODES_HEADER; ?></strong></td>
                        <td class="dataTableContent" style="width: 25%;">
                          <?php
                            echo draw_on_off_selection('ending_header_mode', $listHeaderMode, $config->get('ending_header_mode'));
                          ?>
                        </td>
                        <td class="dataTableContent" style="width: 55%;">
                          <ul>
                            <li><?php echo PDF_CATALOG_TXT_NONE_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_STANDARD_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_CUSTOM_INFO; ?></li>
                          </ul>
                        </td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_STANDARD_MODES_FOOTER; ?></strong></td>
                        <td class="dataTableContent">
                          <?php
                            echo draw_on_off_selection('ending_footer_mode', $listHeaderMode, $config->get('ending_footer_mode'));
                          ?>
                        </td>
                        <td class="dataTableContent">
                          <ul>
                            <li><?php echo PDF_CATALOG_TXT_NONE_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_STANDARD_INFO; ?></li>
                            <li><?php echo PDF_CATALOG_TXT_CUSTOM_INFO; ?></li>
                          </ul>
                        </td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_BGCOLOR; ?></strong></td>
                        <td class="dataTableContent">
                          <?php echo xtc_draw_input_field('ending_bgcolor', $config->get('ending_bgcolor'), '', false, 'color'); ?>
                        </td>
                        <td class="dataTableContent">&nbsp;</td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent"><strong><?php echo PDF_CATALOG_BGIMAGE; ?></strong></td>
                        <td class="dataTableContent">
<?php
if(!empty($config->get('ending_bgimage'))) {
  $srcPath  = DIR_WS_IMAGES.'pdf_catalog/';
  $srcImage = basename($config->get('ending_bgimage'));
  if(file_exists($config->get('ending_bgimage'))) {
    echo '<div class="thumb">'.PHP_EOL
        .'  <!-- Fancybox-Link mit Thumbnail -->'.PHP_EOL
        .'  <a href="'.$srcPath.$srcImage.'" data-fancybox="ending_bgimage" data-caption="'.$srcImage.'">'.PHP_EOL
        .xtc_image($srcPath.$srcImage.'?ver='.time(), $srcImage, '', '', 'style="max-width: 100%;"').PHP_EOL
        .'  </a>'.PHP_EOL
        .'  <!-- Overlay mit Dateiname + Delete-Checkbox -->'.PHP_EOL
        .'  <div class="overlay">'.PHP_EOL
        
        .'    <label class="delete-btn">'.PHP_EOL
        .xtc_draw_selection_field('ending_bgimage_delete', 'checkbox', '1', false, '', 'noStyling="true" id="delete_ending"').PHP_EOL
        .'      <span class="label-text">'.PDF_CATALOG_TXT_DELETE.'</span>'.PHP_EOL
        .'    </label>'.PHP_EOL
        .'  </div>'.PHP_EOL
        .'</div>'.PHP_EOL;
    }
  } else {
  echo xtc_draw_file_field('ending_bgimage', false, 'accept="image/*"');
}
?>
                        </td>
                        <td class="dataTableContent">&nbsp;</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <!-- end tab-ending //-->
<?php
if($config->get('pdf_filelist') === 'y') {
?>
                <div id="tab-filelist">
<?php
// 1. Definition der Pfade
$pdf_directory = DIR_FS_CATALOG . 'media/pdf_catalog/';
$pdf_url_base = DIR_WS_CATALOG . 'media/pdf_catalog/'; 

$pdf_files = [];

// 2. Dateien mit glob() finden
// Suchmuster: Nur Dateien im Verzeichnis, die mit ".pdf" enden.
$file_paths = glob($pdf_directory . '*.pdf'); 

if ($file_paths !== false && count($file_paths) > 0) {
    
    foreach ($file_paths as $file_path) {
        
        // Dateiname ohne Pfad
        $filename = basename($file_path);
        
        // Metadaten direkt über fstat/stat abrufen (sehr effizient)
        $stat = stat($file_path);
        
        if ($stat) {
            $filesize_bytes = $stat['size'];
            $creation_time  = $stat['mtime']; // mtime ist oft der letzte Änderungszeitpunkt, der hier als Erstellungsdatum dient
            
            $pdf_files[] = [
                'filename'          => $filename,
                'filesize_bytes'    => $filesize_bytes,
                'filesize_readable' => number_format($filesize_bytes / 1024 / 1024, 2) . ' MB',
                'timestamp'         => $creation_time,
                'file_date'         => date('d.m.Y H:i:s', $creation_time),
                'file_url'          => $pdf_url_base . rawurlencode($filename) // URL-Encoding für Sicherheit
            ];
        }
    }
    
    // 3. Sortierung (optional: Neueste Datei zuerst)
    usort($pdf_files, function($a, $b) {
        return $b['timestamp'] <=> $a['timestamp'];
    });
    
} else {
    // Es wurden keine Dateien gefunden oder das Verzeichnis existiert nicht/ist nicht lesbar
    $pdf_files = [];
}

if (!empty($pdf_files)) { ?>
<table class="tableBoxCenter collapse">
  <tr class="dataTableHeadingRow">
    <td style="width: 5%;" class="dataTableHeadingContent">&nbsp;</td>
    <td style="width: 50%;" class="dataTableHeadingContent"><?php echo PDF_CATALOG_TEXT_FILE_NAME; ?></td>
    <td style="width: 25%;" class="dataTableHeadingContent"><?php echo PDF_CATALOG_TEXT_FILE_CREATED; ?></td>
    <td style="width: 15%;" class="dataTableHeadingContent"><?php echo PDF_CATALOG_TEXT_FILE_SIZE; ?></td>
    <td style="width: 5%;" class="dataTableHeadingContent">&nbsp;</td>
  </tr>
<?php foreach ($pdf_files as $file) { ?>
  <tr class="dataTableRow">
    <td class="dataTableContent" style="text-align: center;"><i class="fa-regular fa-file-pdf" style="font-size: 18pt; color: #AF417E;"></i></td>
    <td class="dataTableContent">
      <a href="<?php echo $file['file_url']; ?>" target="_blank" title="<?php echo PDF_CATALOG_TEXT_FILE_DOWNLOAD; ?>">
        <strong><?php echo htmlspecialchars($file['filename']); ?></strong>
      </a>
    </td>
    <td class="dataTableContent">
      <?php echo $file['file_date']; ?>
    </td>
    <td class="dataTableContent"><?php echo $file['filesize_readable']; ?></td>
    <td class="dataTableContent" style="text-align: center;">
<?php
    echo '<button type="button" class="button" style="padding: 6px 8px;" onclick="deletePdf(\''.basename($file['filename']).'\'); this.blur();"><i class="fa-solid fa-trash-can"></i></button>';
?>
    </td>
  </tr>
<?php    } ?>
</table>
<?php } else { ?>
<p>ℹ️ <?php echo PDF_CATALOG_TEXT_NOT_FOUND; ?></p>
<?php } ?>
                </div>
                <!-- end tab-filelist //-->
<?php
  } // pdf_filelist
?>
                <div id="tab-help">

                  <table class="tableBoxCenter collapse">
                    <tbody>
                      <tr class="dataTableHeadingRow">
                        <td class="dataTableHeadingContent" colspan="2"><?php echo PDF_CATALOG_TAB_HELP; ?></td>
                      </tr>
                      <tr class="dataTableRow">
                        <td class="dataTableContent" style="width: 35%; vertical-align: top !important;">
                          <?php echo PDF_CATALOG_TXT_UNIT_OF_MEASUREMENT; ?>
                        </td>
                        <td class="dataTableContent" style="width: 35%; vertical-align: top !important;">
                          <?php echo PDF_CATALOG_TXT_IMPORTANT_CONVERSION; ?>
                          <button id="openModalBtn"><?php echo PDF_CATALOG_BUTTON_OPEN_CALCULATOR; ?></button>
                        </td>
                      </tr>
                    </tbody>
                  </table>

                </div>
                <!-- end tab-help //-->

              </div>
            </div>
            <div class="main txta-r">
              <button type="submit" name="save_config" class="btn"><?php echo PDF_CATALOG_BUTTON_SAVE; ?></button>
            </div>
            </form>
          </td>
          <td class="boxRight">
<?php
  $heading  = array();
  $contents = array();

  $heading[]  = array('text' => '<strong>'.PDF_CATALOG_TEXT_FONT_ADD.'</strong>');
  $contents   = array('form' => xtc_draw_form('font_conversion', TCPDF_FILENAME, '', 'post', 'enctype="multipart/form-data" id="font_conversion"'));
  $contents[] = array('text' => PDF_CATALOG_TEXT_FONT_UPLOAD);
  $contents[] = array('text' => xtc_draw_file_field('fontfile', false, 'class="excludeValidation"'));
  $contents[] = array('text' => PDF_CATALOG_TEXT_FONT_CONVERTED);
  $contents[] = array('text' => '<button name="font_converstion" value="true" type="submit" class="btn">'.PDF_CATALOG_BUTTON_CONVERT.'</button>');

  if ( (xtc_not_null($heading)) && (xtc_not_null($contents)) ) {
    $box = new box;
    echo $box->infoBox($heading, $contents);
  }

  // Hochgeladene Schriftarten anzeigen
  // Verzeichnis mit den Original-Fonts (nicht die TCPDF .php/.z Dateien!)
  $addfontDir = DIR_FS_CATALOG.'pub';
  // Suche nach ttf und otf
  $addfonts = glob($addfontDir . '/*.{ttf,TTF,otf,OTF}', GLOB_BRACE);

  $uploadedFonts = '';
  foreach ($addfonts as $i => $fontfile) {
    $fontName = 'font_' . $i;
    $basename = pathinfo($fontfile, PATHINFO_FILENAME);
    $fontInfo = PdfCatalogConfig::getFontInfos($fontfile);

    if (!empty($fontInfo['fontFullName'])) {
      $fontFullName = $fontInfo['fontFullName'];
    } else {
      $fontFullName = $basename;
    }
    
    $pdf_filename = 'test_'.strtolower($basename).'.pdf';

    $uploadedFonts .= '<div class="font-sample">'.PHP_EOL
                     .'  <div class="clear" style="position: relative;">'.PHP_EOL
                     .'    <table class="tableInput" style="margin-bottom: 2px;">'.PHP_EOL
                     .'      <tr>'.PHP_EOL
                     .'        <td><span style="font-weight: bold;">'.$fontFullName.'</span> (<span style="color: #cc0000;">font-family: '.$basename.'</span>)</td>'.PHP_EOL
                     .'        <td class="txta-r">'.PHP_EOL
                     .'          <a class="button" style="padding: 3px 6px;" href="'.xtc_href_link(TCPDF_FILENAME, xtc_get_all_get_params(array('action')).'action=delete_font&font_file='.$basename).'">'.BUTTON_DELETE.'</a>'.PHP_EOL
                     .'        </td>'.PHP_EOL
                     .'      </tr>'.PHP_EOL                     
                     .'      <tr>'.PHP_EOL
                     .'        <td colspan="2">'.PHP_EOL
                     .PDF_CATALOG_NEW_PAGE_FONTS_CHECK.PHP_EOL
                     .'        </td>'.PHP_EOL
                     .'      </tr>'.PHP_EOL
                     .'      <tr>'.PHP_EOL
                     .'        <td colspan="2">'.PHP_EOL;    
                      // PDF.js mit eigener .htaccess (überschreibt includes-Blockierung)
                      $pdf_full_url = HTTP_SERVER . DIR_WS_DOWNLOAD_PUBLIC . $pdf_filename;
                      $viewer_url   = '../includes/external/pdfjs/web/viewer.html?file=' . urlencode($pdf_full_url);
                      
                      $uploadedFonts .= // PDF.js Viewer (Mozilla) - Browserübergreifende PDF-Anzeige
                                // Zeigt PDF direkt im Browser ohne Download-Zwang
                     '          <iframe src="'.$viewer_url.'" '.PHP_EOL
                     .'                  width="100%" '.PHP_EOL
                     .'                  height="140px" '.PHP_EOL
                     .'                  style="border: 1px solid #dee2e6; border-radius: 4px;">'.PHP_EOL
                     .'          </iframe>'.PHP_EOL
                     .'          <p style="margin-top: 10px; font-size: 11px; color: #666;">'
                     .sprintf(PDF_CATALOG_NEW_PAGE_KLICK_HERE, '<a href="'.$pdf_full_url.'" target="_blank">'.htmlspecialchars($pdf_filename).'</a>').'</p>'.PHP_EOL
                     .'        </td>'.PHP_EOL
                     .'      </tr>'.PHP_EOL
                     .'    </table>'.PHP_EOL
                     .'  </div>'.PHP_EOL;
    $uploadedFonts .= '</div>'.PHP_EOL;
  }

  $heading  = array();
  $contents = array();

  if( !empty($uploadedFonts) ) {
    $heading[]  = array('text' => '<strong>'.PDF_CATALOG_NEW_PAGE_FONTS.'</strong>');
    $contents[] = array('text' => $uploadedFonts);
  }
  if ( (xtc_not_null($heading)) && (xtc_not_null($contents)) ) {
    $box = new box;
    echo $box->infoBox($heading, $contents);
  }

  // Vollständige Validierung mit transitiven Dependencies
  $report = bx_dependency_resolver::validateProjects([
      'modified_fontlib',
      'modified_tcpdf',
  ]);

  // Kritische Konflikte prüfen
  if (!$report['valid']) {
      echo '<div style="margin-top: 20px; padding: 15px; background: #fff5f5; border: 1px solid #dc3545; border-radius: 4px;">';
      echo '<h4 style="margin-top: 0; color: #dc3545;">❌ Kritische Konflikte</h4>';
      
      foreach ($report['conflicts'] as $conflict) {
          echo '<div style="margin-bottom: 10px; padding: 10px; background: white; border-left: 3px solid #dc3545;">';
          echo '<strong style="color: #dc3545;">⚠️ Konflikt:</strong><br>';
          echo '<p style="margin-left: 20px; margin-top: 0; color: #333;">' . htmlspecialchars($conflict['message']) . '</p>';
          echo '</div>';
      }
      
      echo '</div>';
  }

  // Transitive Warnings prüfen
  if (!empty($report['transitive_warnings'])) {
      echo '<div style="margin-top: 20px; padding: 15px; background: #fff8e1; border: 1px solid #ffc107; border-radius: 4px;">';
      echo '<h4 style="margin-top: 0; color: #ff8f00;">⚠️  Transitive Warnings</h4>';
      
      foreach ($report['transitive_warnings'] as $warning) {
          echo '<div style="margin-bottom: 10px; padding: 10px; background: white; border-left: 3px solid #ffc107;">';
          echo '<strong style="color: #ff8f00;">💡 Warnung:</strong><br>';
          echo '<p style="margin-left: 20px; margin-top: 0; color: #333;">' . strip_tags($warning['message'], '<br>') . '</p>';
          echo '</div>';
      }
      
      echo '</div>';
  }

  // Dependency-Graph für Visualisierung
  $graph = bx_dependency_resolver::getDependencyGraph();

  if (!empty($graph)) {
      echo '<div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 4px;">';
      echo '<h4 style="margin-top: 0;">📊 Dependency Graph</h4>';
      
      foreach ($graph as $project => $data) {
          echo '<div style="margin-bottom: 15px; padding: 10px; background: white; border-left: 3px solid #AF417E;">';
          echo '<strong style="color: #AF417E;">📦 ' . htmlspecialchars($project) . '</strong><br>';
          
          // Packages anzeigen
          if (!empty($data['packages'])) {
              echo '<div style="margin-left: 20px; margin-top: 5px;">';
              echo '<em>Packages:</em><br>';
              foreach ($data['packages'] as $pkg => $details) {
                  echo '<span style="color: #666;">└─ ' . htmlspecialchars($pkg) . ' <small>(v' . htmlspecialchars($details['version']) . ')</small></span><br>';
              }
              echo '</div>';
          }
          
          // Dependencies anzeigen
          if (!empty($data['dependencies'])) {
              echo '<div style="margin-left: 20px; margin-top: 5px;">';
              echo '<em>Dependencies:</em><br>';
              foreach ($data['dependencies'] as $dep) {
                  echo '<span style="color: #28a745;">└─ ' . htmlspecialchars($dep) . '</span><br>';
              }
              echo '</div>';
          } else {
              echo '<div style="margin-left: 20px; margin-top: 5px; color: #999;">';
              echo '<em>└─ Keine Package-Dependencies (nur PHP/Extensions)</em>';
              echo '</div>';
          }
          
          echo '</div>';
      }
      
      echo '</div>';
  }

?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
<!-- body_eof //-->
<!-- footer //-->
<?php require(DIR_WS_INCLUDES.'footer.php'); ?>
<!-- footer_eof //-->

<!-- Modal für Schriftgrößen-Rechner -->
<div id="pdfModal">
  <div class="modal-content">    
    <h3>
      <span class="close">&times;</span><?php echo PDF_CATALOG_MODAL_TITLE; ?>
    </h3>                          
    <div style="padding: 15px;">
      <div>
        <label for="input_pt"><?php echo PDF_CATALOG_MODAL_POINT; ?>:</label>
        <input type="number" id="input_pt" placeholder="z.B. 12">
      </div>
      
      <div>
        <label for="input_mm"><?php echo PDF_CATALOG_MODAL_MM; ?>:</label>
        <input type="number" id="input_mm" placeholder="z.B. 4.23">
      </div>
      
      <div>
        <span><?php echo PDF_CATALOG_MODAL_CURRENT_VALUE; ?>:</span>
        <strong id="result_output">0.00 pt / 0.00 mm</strong>
      </div>
    </div>
  </div>
</div>

<!--// 
  Das unsichtbare Formular dient dem sicheren Löschen der PDF-Dateien. 
  So umgehen wir das Löschen über einen unsicheren GET-Link und können die Daten per POST senden.
//-->

<?php echo xtc_draw_form('delete-form', TCPDF_FILENAME, '', 'post', 'enctype="multipart/form-data" id="delete-form" style="display:none;"', true).PHP_EOL; ?>
  <input type="hidden" name="action" value="delete_pdf">
  <input type="hidden" name="pdf-file" id="delete-file-input" value="">
</form>
</body>
</html>
<?php require(DIR_WS_INCLUDES.'application_bottom.php'); ?>