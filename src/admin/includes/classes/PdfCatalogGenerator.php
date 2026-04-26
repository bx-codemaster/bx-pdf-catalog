<?php
namespace PdfKatalog\Includes\Classes;
use TCPDF;
use Smarty;
use xtcPrice;
use main;
use product;

require_once(DIR_FS_CATALOG . DIR_WS_CLASSES . 'main.php');
require_once(DIR_FS_CATALOG . DIR_WS_CLASSES . 'product.php');
require_once(DIR_FS_CATALOG . DIR_WS_CLASSES . 'xtcPrice.php');
require_once(DIR_FS_INC.'xtc_get_products_mo_images.inc.php');
require_once(DIR_FS_INC.'xtc_get_category_data.inc.php');
require_once(DIR_FS_INC.'get_customers_status_by_id.inc.php');
require_once(DIR_FS_INC.'xtc_image_button.inc.php');

define('K_PATH_IMAGES', 'images/pdf_catalog/');

defined('DIR_WS_IMAGES')               ||  define('DIR_WS_IMAGES', 'images/');
defined('DIR_WS_ORIGINAL_IMAGES')      ||  define('DIR_WS_ORIGINAL_IMAGES', DIR_WS_IMAGES .'product_images/original_images/');
defined('DIR_WS_MINI_IMAGES')          ||  define('DIR_WS_MINI_IMAGES', DIR_WS_IMAGES .'product_images/mini_images/');
defined('DIR_WS_THUMBNAIL_IMAGES')     ||  define('DIR_WS_THUMBNAIL_IMAGES', DIR_WS_IMAGES .'product_images/thumbnail_images/');
defined('DIR_WS_MIDI_IMAGES')          ||  define('DIR_WS_MIDI_IMAGES', DIR_WS_IMAGES .'product_images/midi_images/');
defined('DIR_WS_INFO_IMAGES')          ||  define('DIR_WS_INFO_IMAGES', DIR_WS_IMAGES .'product_images/info_images/');
defined('DIR_WS_POPUP_IMAGES')         ||  define('DIR_WS_POPUP_IMAGES', DIR_WS_IMAGES .'product_images/popup_images/');
defined('DIR_WS_ICONS')                ||  define('DIR_WS_ICONS', DIR_WS_IMAGES . 'icons/');

defined('FILENAME_PRODUCT_INFO')       || define('FILENAME_PRODUCT_INFO', 'product_info.php');
defined('FILENAME_POPUP_CONTENT')      || define('FILENAME_POPUP_CONTENT', 'popup_content.php');

defined('TAX_INFO_INCL')               || define('TAX_INFO_INCL','inkl. %s MwSt.');
defined('TAX_INFO_EXCL')               || define('TAX_INFO_EXCL','exkl. %s MwSt.');
defined('TAX_INFO_ADD')                || define('TAX_INFO_ADD','zzgl. %s MwSt.');

defined('TEXT_DATE_ADDED')             || define('TEXT_DATE_ADDED', 'Hinzugefügt am: ');
defined('TEXT_LINK_TITLE_INFORMATION') || define('TEXT_LINK_TITLE_INFORMATION', 'Information');

defined('TEXT_INFO_DETAILS')           || define('TEXT_INFO_DETAILS', 'Details: ');
defined('SHIPPING_EXCL')               || define('SHIPPING_EXCL', 'zzgl. Versand');
defined('SHIPPING_INCL')               || define('SHIPPING_INCL', 'inkl. Versand');
defined('SHIPPING_COSTS')              || define('SHIPPING_COSTS', 'Versandkosten: ');

class PdfCatalogGenerator {
    protected PdfCatalogConfig $config;
    public PdfCatalogTcpdf $epdf;
    protected Smarty $smarty;
    protected xtcPrice $xtPrice;
    protected main $main;
    protected int $customer_group_id;
    protected int $target_language_id;
    protected int $original_language_id;
    protected string $catalog_currency;
    protected int $graduated_break;
    protected array $tocEntries;
    protected int $tocPageCount;
    protected int $usable_page_width;

    public function __construct(PdfCatalogConfig $config) {
        $this->config  = $config;

        $this->customer_group_id    = (int)$this->config->get('customer_group_id');
        $this->target_language_id   = (int)$this->config->get('language_id');
        $this->original_language_id = (int)$_SESSION['languages_id'];
        $this->catalog_currency     = (string)$this->config->get('currencies_code', 'EUR');
        $this->graduated_break      = 3;
        $this->tocEntries           = [];
        $this->tocPageCount         = 0;
        $this->usable_page_width    = 0;

        $this->main    = new main($this->target_language_id);
        $this->xtPrice = new xtcPrice($this->catalog_currency, $this->customer_group_id);

        // Smarty-Setup
        $GLOBALS['xtPrice'] = $this->xtPrice;
        $GLOBALS['main']    = $this->main;

        // Smarty-Setup
        $this->smarty = new Smarty();
        $this->smarty->caching = 0;
        $this->smarty->assign('tpl_path', DIR_FS_CATALOG.'templates/'.CURRENT_TEMPLATE.'/');
        $this->smarty->assign('K_PATH_IMAGES', K_PATH_IMAGES);
        
        // Holt das Sprachverzeichnis (z.B. "german") für die korrekte Einbindung von Sprachdateien im Template.
        $languageQuery = xtc_db_query("SELECT directory FROM ".TABLE_LANGUAGES." WHERE languages_id = ".(int)$this->target_language_id);
        $languageDir   = xtc_db_fetch_array($languageQuery);
        
        // Fallback wenn Sprachdatei nicht gefunden wird
        if (empty($languageDir['directory'])) {
            $languageDir['directory'] = ($_SESSION['language'] ?? 'german');
        }
        
        $this->smarty->assign('language', $languageDir['directory']);

        $current_category_id = (int)$config->get('category_id');
        $current_category_data = xtc_get_category_data($current_category_id, $this->target_language_id);

        $this->smarty->assign('categories_image', $current_category_data['categories_image']);
        $this->smarty->assign('categories_name', $current_category_data['categories_name']);
        $this->smarty->assign('categories_heading_title', $current_category_data['categories_heading_title']);
        $this->smarty->assign('categories_description', $current_category_data['categories_description']);

        $this->smarty->load_filter('output', 'trimwhitespace');
     
        $this->initPdf();
    }
/*
ISO 8859-1 (Latin-1)    Western European
ISO 8859-2 (Latin-2)    Central European
ISO 8859-3 (Latin-3)    South European
ISO 8859-4 (Latin-4)    North European
ISO 8859-5              Cyrillic
ISO 8859-6              Arabic
ISO 8859-7              Greek
ISO 8859-8              Hebrew
ISO 8859-9 (Latin-5)    Turkish
ISO 8859-10 (Latin-6)   Nordic
ISO 8859-11             Thai
ISO 8859-13 (Latin-7)   Baltic Rim
ISO 8859-14 (Latin-8)   Celtic
ISO 8859-15 (Latin-9)   Western European with Euro and other characters
ISO 8859-16 (Latin-10)  South-Eastern European
 */

    protected function initPdf(): void {  
        // Konfiguration muss jetzt an den Konstruktor von PdfCatalogTcpdf übergeben werden
        $this->epdf = new PdfCatalogTcpdf(
            $this->config, 
            $this->config->get('orientation', 'P'), 
            'mm', 
            $this->config->get('format', 'A4'), 
            true, 
            'UTF-8', 
            false, 
            false
        );
        $this->epdf->SetCreator($this->config->get('pdf_catalog_creator'));
        $this->epdf->SetAuthor($this->config->get('pdf_catalog_author'));
        $this->epdf->SetTitle($this->config->get('pdf_catalog_title'));
        $this->epdf->SetSubject($this->config->get('pdf_catalog_subject'));
        $this->epdf->SetKeywords($this->config->get('pdf_catalog_keywords'));

        // set default header data
        $this->epdf->SetHeaderData(basename($this->config->get('pdf_header_logo')), 
                                (int)$this->config->get('pdf_header_logo_width'),
                                (string)$this->config->get('pdf_catalog_title'),
                                (string)$this->config->get('pdf_catalog_subject'),
                                $this->hex2rgb($this->config->get('pdf_header_text_color')),
                                $this->hex2rgb($this->config->get('pdf_header_line_color'))
                                );

        $this->epdf->setFooterData(
                                $this->hex2rgb($this->config->get('pdf_footer_text_color')),   // Text Color
                                $this->hex2rgb($this->config->get('pdf_footer_line_color'))  // Line color
                                );

        // set header and footer fonts
        $this->epdf->setHeaderFont(Array($this->config->get('header_font_type'), '', $this->config->get('header_font_size')));
        $this->epdf->setFooterFont(Array($this->config->get('footer_font_type'), '', $this->config->get('footer_font_size')));

        $this->epdf->SetMargins(
            (float)$this->config->get('pdf_catalog_margin_left'),
            (float)$this->config->get('pdf_catalog_margin_top'),
            (float)$this->config->get('pdf_catalog_margin_right')
        );

        $this->epdf->SetHeaderMargin((float)$this->config->get('pdf_catalog_margin_header'));
        $this->epdf->SetFooterMargin((float)$this->config->get('pdf_catalog_margin_footer'));

        $this->epdf->SetAutoPageBreak(true, (float)$this->config->get('pdf_catalog_margin_bottom'));
        
        $font = $this->config->get('main_font_type', 'dejavusans');
        $size = (int)$this->config->get('main_font_size');
        
        $this->epdf->SetFont($font, '', $size, '', 'default', true);

        /**TCPDF::SetDisplayMode( $zoom,  $layout = 'SinglePage',  $mode = 'UseNone' )
         * Defines the way the document is to be displayed by the viewer.
         * Parameters #Parameters
         *   $zoom
         *     (Required) (mixed) The zoom to use. 
         *     It can be one of the following string values or a number indicating the zooming factor to use.
         *     - fullpage: displays the entire page on screen
         *     - fullwidth: uses maximum width of window
         *     - real: uses real size (equivalent to 100% zoom)
         *     - default: uses viewer default mode
         *   $layout
         *     (Optional) (string) The page layout. 
         *     Possible values are:<
         *     - SinglePage: Display one page at a time
         *     - OneColumn: Display the pages in one column
         *     - TwoColumnLeft: Display the pages in two columns, with odd-numbered pages on the left
         *     - TwoColumnRight: Display the pages in two columns, with odd-numbered pages on the right
         *     - TwoPageLeft  (PDF 1.5): Display the pages two at a time, with odd-numbered pages on the left
         *     - TwoPageRight (PDF 1.5): Display the pages two at a time, with odd-numbered pages on the right
         *     Default value: 'SinglePage'
         *   $mode
         *     (Optional) (string) A name object specifying how the document should be displayed when opened:
         *     - UseNone: Neither document outline nor thumbnail images visible
         *     - UseOutlines: Document outline visible
         *     - UseThumbs: Thumbnail images visible
         *     - FullScreen: Full-screen mode, with no menu bar, window controls, or any other window visible
         *     - UseOC (PDF 1.5): Optional content group panel visible
         *     - UseAttachments (PDF 1.6): Attachments panel visible
         *     Default value: 'UseNone'
         */
        $this->epdf->SetDisplayMode('fullpage');
        
        // Berechnung der nutzbaren Seitenbreite für Tabellen
        $this->usable_page_width = $this->epdf->getPageWidth() - $this->epdf->getMargins()['left'] - $this->epdf->getMargins()['right'];
        $this->smarty->assign('FINAL_TABLE_WIDTH', round($this->usable_page_width));
    }

    /**
     * Hilfsmethode, die alle Einstellungen für eine Render-Funktion sammelt.
     */
    protected function buildPageSettings(string $prefix): array {
        $header_mode = $this->config->get($prefix . '_header_mode');
        $footer_mode = $this->config->get($prefix . '_footer_mode');

        $settings = [
            'header_mode' => $header_mode,
            'footer_mode' => $footer_mode,
            'header_html' => ($header_mode === 'custom') ? $this->smarty->fetch($this->smarty->tpl_vars['tpl_path'] . 'pdf_catalog/pdf_header_custom.html') : '',
            'footer_html' => ($footer_mode === 'custom') ? $this->smarty->fetch($this->smarty->tpl_vars['tpl_path'] . 'pdf_catalog/pdf_footer_custom.html') : '',
            'background'  => ['image' => $this->config->get($prefix . '_bgimage'),
                              'color' => $this->config->get($prefix . '_bgcolor')]
        ];
        
        return $settings;
    }

    /**
     * Coverseite rendern
     */
    public function renderCover(): void {
        $this->smarty->assign('PAGE_TOTAL_PAGES', $this->epdf->getAliasNbPages());
        $this->smarty->assign('PAGE_NUM_PAGES', $this->epdf->getAliasNumPage());

        $this->smarty->assign('SHOP_NAME', $this->config->get('shop_name'));
        $this->smarty->assign('SHOP_URL', $this->config->get('shop_url'));
        $this->smarty->assign('CATALOG_TITLE', $this->config->get('pdf_catalog_title'));
        $this->smarty->assign('CATALOG_SUBJECT', $this->config->get('pdf_catalog_subject'));
        $this->smarty->assign('CATALOG_YEAR', date("Y"));

        $settings = $this->buildPageSettings('cover');
        
        $this->epdf->setNextPageSettings($settings); 
        
        // Jetzt neue Seite erstellen -> Header() setzt Zustand von NEXT auf CURRENT und resettet NEXT auf null.
        $this->epdf->AddPage();
        $this->epdf->SetBookMark(PDF_CATALOG_TAB_COVER, 1, 0, '', 'B', array(0,64,128));

        $html = $this->smarty->fetch($this->smarty->tpl_vars['tpl_path'].'pdf_catalog/pdf_cover.html');
        $this->epdf->writeHTML($html, true, false, true, false, '');

        // Nach AddPage() und Inhalt ist NEXT = NULL. Die nächste Seite erbt den DEFAULT-Modus.
    }

    /**
     * Generiert das Inhaltsverzeichnis als letzte Seite und gibt dessen Seitenzahl zurück.
     * @return int Die Seitennummer der generierten TOC-Seite.
     */
    public function generateTOC(): void {
        
        // 1. NEUE TOC-Seite am Ende des Dokuments hinzufügen
        // Dies erstellt die neue Seite, setzt die notwendigen internen TOC-Flags und springt dorthin.
        $this->epdf->addTOCPage();

        // 2. TOC-Titel als Smarty-Template laden und rendern
        $tpl_path       = $this->smarty->tpl_vars['tpl_path'] . 'pdf_catalog/';
        $toc_title_html = $this->smarty->fetch($tpl_path . 'pdf_toc_title.html');
        
        $this->epdf->writeHTML($toc_title_html, true, false, true, false, 'C');
        $this->epdf->SetFont('helvetica', '', 10); 


        // 3. Bookmark-Templates vorbereiten und laden (Level 0 und 1)
        $bookmark_level_0 = $this->smarty->fetch($tpl_path . 'pdf_toc_level_0.html');
        
        $bookmark_level_1 = '';
        if ($this->config->get('pdf_toc_include_products') === 'y') {
            $bookmark_level_1 = $this->smarty->fetch($tpl_path . 'pdf_toc_level_1.html');
        }

        // 4. Bookmark-Templates-Array aufbauen
        $bookmark_templates = [];
        $bookmark_templates[0] = $bookmark_level_0;
        if (!empty($bookmark_level_1)) {
            $bookmark_templates[1] = $bookmark_level_1;
        }
        
        // 5. Inhaltsverzeichnis (TOC) zur Seite hinzufügen
        // Die Inhalte beginnen NACH dem Cover (1) und dem TOC (2), also bei Seite 3.
        $content_start_page = 2; 
        
        $this->epdf->addHTMLTOC(
            $content_start_page, 
            PDF_CATALOG_TAB_TOC, 
            $bookmark_templates, 
            true, 
            'B', 
            array(128,0,0)
        );
        
        // 6. Ende der TOC-Seite definieren (sehr wichtig für die Lesezeichen-Aktualisierung)
        $this->epdf->endTOCPage();
    }

    public function renderToc(int $toc_page_num): void {
        $this->smarty->assign('SHOP_NAME', $this->config->get('shop_name'));
        $this->smarty->assign('SHOP_URL', $this->config->get('shop_url'));
        $this->smarty->assign('CATALOG_TITLE', $this->config->get('pdf_catalog_title'));
        $this->smarty->assign('CATALOG_SUBJECT', $this->config->get('pdf_catalog_subject'));
        $this->smarty->assign('CATALOG_YEAR', date("Y"));

        // Setze die aktuelle Seite auf die TOC-Platzhalterseite (Seite 2)
         $this->epdf->setPage($toc_page_num);
         
        // 1. Neue TOC-Seite hinzufügen
        $this->epdf->AddPage();

        // 2. TOC-Titel als Smarty-Template laden und rendern
        $tpl_path = $this->smarty->tpl_vars['tpl_path'] . 'pdf_catalog/';
    
        // Titel-Template laden
        $toc_title_html = $this->smarty->fetch($tpl_path . 'pdf_toc_title.html');
        
        // Titel-HTML rendern
        $this->epdf->writeHTML($toc_title_html, true, false, true, false, 'C');
        
        // Schriftart für die folgenden TOC-Einträge neu setzen
        $this->epdf->SetFont('helvetica', '', 10);
        // ---------------------------------------------

        // 3. Smarty-Templates für die Bookmark-Ebenen vorbereiten und laden
        
        // Lade die HTML-Templates über Smarty
        $bookmark_level_0 = $this->smarty->fetch($tpl_path . 'pdf_toc_level_0.html');
    
        // Level 1 (Produkte) nur laden, wenn sie im TOC sichtbar sein sollen
        $bookmark_level_1 = '';
        if ($this->config->get('pdf_toc_include_products') === 'y') {
            $bookmark_level_1 = $this->smarty->fetch($tpl_path . 'pdf_toc_level_1.html');
        }

        // 4. Bookmark-Templates-Array aufbauen
        $bookmark_templates = [];
    
        // Level 0: Kategorien (Immer)
        $bookmark_templates[0] = $bookmark_level_0;
        
        // Level 1: Produkte (Optional)
        if (!empty($bookmark_level_1)) {
            $bookmark_templates[1] = $bookmark_level_1;
        }
    
        // 5. Inhaltsverzeichnis (TOC) zur Seite hinzufügen
        // Erster Parameter ist die Seitenzahl, auf der die TOC beginnen soll (oft 1, abhängig von der PDF-Struktur).
        $this->epdf->addHTMLTOC(
            1, // Startseite der Gliederung (üblicherweise Seite 1 des Hauptdokuments)
            PDF_CATALOG_TAB_TOC, // Name der Gliederung (optional)
            $bookmark_templates, // Die erstellten HTML-Templates
            true, // bool: display numbers (Seite anzeigen)
            'B', // style: B=Bold, I=Italic
            array(128,0,0) // Farbe
        );

        // 6. Ende der TOC-Seite definieren
        $this->epdf->endTOCPage();
    }

    /**
     * Erzeugt die Produktseiten im Katalog.
     * Verarbeitet das Datenbank-Resultat per Streaming und nutzt die 'product'-Klasse
     * zur korrekten Preis- und Datenermittlung pro Produkt.
     * @param resource $products_query_handle Das Result-Handle der DB-Abfrage (Streaming).
     * @param int $this->customer_group_id Die ID der Kundengruppe für die Preisberechnung (optional, da in product-Klasse).
     */
    public function renderProducts($products_query_handle): void {

      // DEBUG: Überprüfen, auf welcher Seite das Rendering beginnt
      $this->smarty->assign('ERROR_LOG', "renderProducts beginnt auf Seite: " . $this->epdf->getPage()); 
      // Diese Zeile sollte "renderProducts beginnt auf Seite: 2" oder "3" ausgeben. 
      // Wenn das Cover Seite 1 ist, und die TOC Seite 2, MUSS es mit Seite 3 beginnen.
      
      // Stellt sicher, dass das Datenbank-Resultat-Handle gültig ist (Streaming-Abfrage erfolgreich).
      if (!$products_query_handle) {
          return;
      }

      // --- Globale Zustände für die gesamte Funktion vorbereiten ---

      // Kundenstatus abrufen (dieser Zustand bleibt für den gesamten Katalog erhalten).
      $customers_status             = get_customers_status_by_id($this->customer_group_id);
      $_SESSION['customers_status'] = $customers_status;

      // --- Produkt-Loop (Streaming) ---
      $current_category_id   = null;
      $toc_last_category_id = null; // Zustand für den TOC-Eintrag

      // Iteriert über jedes Produkt aus der Datenbank
      while ($product_stream_data = xtc_db_fetch_array($products_query_handle)) {

          // PRÜFUNG: Hat die Kategorie gewechselt?
          if ($product_stream_data['categories_id'] != $current_category_id) {              
            $current_category_id = $product_stream_data['categories_id'];
            $category_breadcrumb = $this->getCategoryPathString($current_category_id, $this->target_language_id);

            $this->smarty->assign('CATEGORY_NAME', $product_stream_data['categories_name']); 
            $this->smarty->assign('CATEGORY_BREADCRUMB', $category_breadcrumb);
            
            // HIER KANN ZUKÜNFTIG DER AUFRUF FÜR DAS KATEGORIE-HEADER-RENDERING ERFOLGEN
          }

          $pID = (int)$product_stream_data['products_id'];

          // 1. Temporäres Setzen der Zielsprache in der Session (wichtig für das product-Objekt).
          $_SESSION['languages_id'] = $this->target_language_id;

          // 2. Erhöhung in den globalen Scope (notwendig für xtPrice und andere Helfer)
          $GLOBALS['xtPrice'] = $this->xtPrice;
          $GLOBALS['main']    = $this->main;

          // 3. Instanziierung des product-Objekts.
          $product_object = new product($pID);

          // 4. Setzen des product-Objekts im globalen Scope.
          $GLOBALS['product'] = $product_object;

          $productDataArray = $product_object->buildDataArray($product_object->data, 'info');

          foreach ($productDataArray as $key => $value) {
              $this->smarty->assign($key, $value);
          }
          // Sollen die Zusatzbilder angezeigt werden?
          $this->smarty->assign('IS_ACTIV_MORE_IMAGES', $this->config->get('product_more_images'));
          // Welche Version der Produktbeschreibung wird angezeigt?
          $this->smarty->assign('WHICH_PRODUCTS_DESCRIPTION', $this->config->get('product_description') ?? 'long');

          // 5. Wiederherstellen der ursprünglichen Admin-Sprache.
          $_SESSION['languages_id'] = $this->original_language_id;
          
          // 6. Sichtbarkeitsprüfung/Ladefehler.
          if (!$product_object->isProduct) {
              // Bereinigung des globalen Zustands und des Speichers vor dem 'continue'.
              unset($GLOBALS['xtPrice']);
              unset($GLOBALS['main']);
              unset($GLOBALS['product']);
              unset($product_object);
              unset($product_stream_data);
              continue;
          }

          // --- Smarty-Zuweisungen (Generelle Katalog-Daten und Layout) ---

          // (Dynamische Breitenberechnung und statische Shop-Daten)
          $this->smarty->assign('PAGE_TOTAL_PAGES', $this->epdf->getAliasNbPages());
          $this->smarty->assign('PAGE_NUM_PAGES', $this->epdf->getAliasNumPage());

          $left_column_width  = $this->usable_page_width * 0.38;
          $right_column_width = $this->usable_page_width * 0.62;
          $this->smarty->assign('LEFT_COLUMN_WIDTH', round($left_column_width));
          $this->smarty->assign('RIGHT_COLUMN_WIDTH', round($right_column_width));

          $this->smarty->assign('SHOP_NAME', $this->config->get('shop_name'));
          $this->smarty->assign('SHOP_URL', $this->config->get('shop_url'));
          $this->smarty->assign('CATALOG_TITLE', $this->config->get('pdf_catalog_title'));
          $this->smarty->assign('CATALOG_SUBJECT', $this->config->get('pdf_catalog_subject'));

          // --- Smarty-Zuweisungen (Produktdaten) ---
          // (Produktdaten und Rabatt-Logik wie zuvor)
          $this->smarty->assign('PRODUCTS_INFO_IMAGE_PATH', DIR_FS_CATALOG_INFO_IMAGES);
          $this->smarty->assign('PRODUCTS_MIDI_IMAGE_PATH', DIR_FS_CATALOG_MIDI_IMAGES);
          $this->smarty->assign('PRODUCTS_MINI_IMAGE_PATH', DIR_FS_CATALOG_MINI_IMAGES);
          $this->smarty->assign('PRODUCTS_POPUP_IMAGE_PATH', DIR_FS_CATALOG_POPUP_IMAGES);
          $this->smarty->assign('PRODUCTS_THUMBNAIL_IMAGE_PATH', DIR_FS_CATALOG_THUMBNAIL_IMAGES);

          $this->smarty->assign('PRODUCTS_AVERAGE_RATING', $product_object->getReviewsAverage() ?? '');
          $this->smarty->assign('PRODUCTS_RATING_COUNT', $product_object->getReviewsCount() ?? '');
          
          $this->smarty->assign('PRODUCTS_ORIGIN', $product_object->data['products_origin'] ?? '');
          $this->smarty->assign('PRODUCTS_TARIFF', $product_object->data['products_tariff'] ?? '');
          $this->smarty->assign('PRODUCTS_TARIFF_TITLE', $product_object->data['products_tariff_title'] ?? '');
          
          $this->smarty->assign('PRODUCTS_SHOW_SHIPPING', (SHOW_SHIPPING_EXCL == 'false') ? SHIPPING_INCL : SHIPPING_EXCL);

          $discount = $this->xtPrice->xtcCheckDiscount($product_object->data['products_id']);
          if ($discount != '0.00') {
              $this->smarty->assign('PRODUCTS_DISCOUNT', $discount.'%');
          }

          // --- OPTIMIERTE ATTRIBUT-LOGIK (Single Pass SQL) ---
          $attributes_count = $product_object->getAttributesCount();

          if ($attributes_count > 0) {
            $products_options_data = array ();
            $current_option_id     = null;
            $row                   = -1; 

            // KOMBINIERTE SQL-ABFRAGE
            $products_options_query = xtDBquery("
                SELECT
                    popt.products_options_id,
                    popt.products_options_name,
                    popt.products_options_sortorder,
                    pov.products_options_values_id,
                    pov.products_options_values_name,
                    pa.*
                FROM " . TABLE_PRODUCTS_ATTRIBUTES . " pa
                JOIN " . TABLE_PRODUCTS_OPTIONS . " popt
                    ON pa.options_id = popt.products_options_id
                    AND popt.language_id = '" . $this->target_language_id . "'
                JOIN " . TABLE_PRODUCTS_OPTIONS_VALUES . " pov
                    ON pa.options_values_id = pov.products_options_values_id
                    AND pov.language_id = '" . $this->target_language_id . "'
                    AND trim(pov.products_options_values_name) != ''
                WHERE pa.products_id = '" . $product_object->data['products_id'] . "' 
                ORDER BY 
                    popt.products_options_sortorder, 
                    popt.products_options_id,
                    pa.sortorder, 
                    pov.products_options_values_sortorder, 
                    pa.options_values_id
            ");
            $show_attribute_images =  $this->config->get('product_attribute_images');

            while ($products_options = xtc_db_fetch_array($products_options_query, true)) {
                
              // Gruppierung: Wenn die Option wechselt, starte ein neues Options-Array
              if ($products_options['products_options_id'] != $current_option_id) {
                  $current_option_id = $products_options['products_options_id'];
                  $row++; 
                  
                  $products_options_data[$row] = [
                      'PRODUCTS_ID' => $product_object->data['products_id'],
                      'NAME'        => $products_options['products_options_name'],
                      'ID'          => $products_options['products_options_id'],
                      'SORTORDER'   => $products_options['products_options_sortorder'],
                      'DATA'        => []
                  ];
              }
              
              // Verarbeitung des Optionswerts (Value)
              $col = count($products_options_data[$row]['DATA']); // Index für den Wert
              
              $price   = 0;
            
              // Logik für Kundengruppen, die keine Preise sehen dürfen.
              if ($customers_status['customers_status_show_price'] == '0') {
                $products_options_data[$row]['DATA'][$col] = array(
                  'ID'          => $products_options['products_options_values_id'],
                  'TEXT'        => $products_options['products_options_values_name'],
                  'MODEL'       => $products_options['attributes_model'],
                  'PRICE'       => '',
                  'FULL_PRICE'  => '',
                  'PLAIN_PRICE' => '',
                  'STOCK'       => $products_options['attributes_stock'],
                  'SORTORDER'   => $products_options['sortorder'],
                  'PREFIX'      => $products_options['price_prefix'],
                  'IMAGE'       => ((isset($products_options['attributes_image']) && $show_attribute_images === 'y') ? $products_options['attributes_image'] : ''),
                );
              } else {
                // Preise berechnen und formatieren (Attribute)
                if ($products_options['options_values_price'] != '0.00') {
                  $CalculateCurr = ($product_object->data['products_tax_class_id'] == 0) ? true : false; 
                  $price         = $this->xtPrice->xtcFormat($products_options['options_values_price'], false, $product_object->data['products_tax_class_id'], $CalculateCurr);
                }

                // Attribut-Rabatte anwenden, falls konfiguriert
                if ($customers_status['customers_status_discount_attributes'] == 1) {
                  $discount = $this->xtPrice->xtcCheckDiscount($product_object->data['products_id']);
                  if ($discount != '0.00') {
                    $price -= $price / 100 * $discount;
                  }
                }

                $attr_price = $price;
                if ($products_options['price_prefix'] == "-") {
                    $attr_price = $price*(-1);
                }
                    
                // Der Gesamtpreis ist Produktpreis + Attributpreis
                $full = $product_object->data['products_price'] + $attr_price;

                $products_options_data[$row]['DATA'][$col] = array(
                  'ID'          => $products_options['products_options_values_id'],
                  'TEXT'        => $products_options['products_options_values_name'],
                  'MODEL'       => $products_options['attributes_model'],
                  'PRICE'       => $this->xtPrice->xtcFormat($price, true, $product_object->data['products_tax_class_id']), // Nur Attributpreis
                  'FULL_PRICE'  => $this->xtPrice->xtcFormat($full, true, $product_object->data['products_tax_class_id']),  // Gesamtpreis
                  'PLAIN_PRICE' => $this->xtPrice->xtcFormat($price, false, $product_object->data['products_tax_class_id']),
                  'STOCK'       => $products_options['attributes_stock'],
                  'SORTORDER'   => $products_options['sortorder'],
                  'PREFIX'      => $products_options['price_prefix'],
                  'IMAGE'       => ((isset($products_options['attributes_image']) && $show_attribute_images === 'y') ? $products_options['attributes_image'] : ''),
                );

                if ($price == 0) {
                    unset ($products_options_data[$row]['DATA'][$col]['PRICE']);
                    unset ($products_options_data[$row]['DATA'][$col]['PREFIX']);
                }
              }
            }
            // Freigabe des Datenbank-Resultats
            xtc_db_free_result($products_options_query);

            // Zuweisung der kompletten Attribut-Struktur an Smarty
            reset($products_options_data);
            $this->smarty->assign('OPTIONS', $products_options_data);
          }
          
          // --- Mehr Bilder Logik und Staffelpreise (unverändert) ---
          
          if (defined('MO_PICS') && MO_PICS != '0') {
              $mo_images = xtc_get_products_mo_images($pID);

              if ($mo_images != false) {
                  $more_images_data = array();
                  foreach ($mo_images as $img) {
                      $mo_img = $product_object->productImage($img['image_name'], 'info');
                      $mo_img_nr = $img['image_nr'];
                      if ($mo_img != '') {
                          $more_images_data[$mo_img_nr] = array();
                          foreach ($img as $key => $value) {
                              $more_images_data[$mo_img_nr][strtoupper($key)] = $value;
                          }
                          $more_images_data[$mo_img_nr]['PRODUCTS_IMAGE'] = $mo_img;
                      }
                  }
                  $this->smarty->assign('MORE_IMAGES', $more_images_data);
                  unset($more_images_data);
              }
          }

          $graduated = $product_object->getGraduated($pID);
          $this->smarty->assign('GRADUATED_COUNT', count($graduated));
          if(count($graduated) > 1) {
              $this->smarty->assign('GRADUATED_CONTENT', $graduated);
              $this->smarty->assign('GRADUATED_BREAK', $this->graduated_break);
          }

          // --- PDF Rendering ---          
          // Lädt Seiteneinstellungen für die Produktseite.
          $settings = $this->buildPageSettings('product');
          $this->epdf->setNextPageSettings($settings);

          // Fügt eine neue Seite hinzu (wendet die Settings an).
          $this->epdf->AddPage();

          // KATEGORIE-EINTRAG (nur beim ersten Produkt der Kategorie)
          if ($product_stream_data['categories_id'] != $toc_last_category_id) {
            $toc_last_category_id = (int)$product_stream_data['categories_id'];

            // SPRUNGZIEL ERSTELLEN: Lesezeichen für Kategorie (Ebene 0)
            // Die Farbe kann aus der Konfigurationsvariable kommen.
            $this->epdf->SetBookMark(
                $product_stream_data['categories_name'], // Text
                0, // Ebene 0 (Hauptkapitel)
                0, // y_pos (0 = aktuelle Position)
                0, // x_pos (0 = aktuelle Position)
                'B', // Stil: Bold
                array(0,64,128) // Farbe
            );
          }

          // PRODUKT-EINTRAG (Optional)
          if ($this->config->get('pdf_toc_include_products') === 'y') { 
            // SPRUNGZIEL ERSTELLEN: Lesezeichen für Produkt (Ebene 1 unter Kategorie)
            $this->epdf->SetBookMark(
                $product_object->data['products_name'], // Text
                1, // Ebene 1 (Unterkapitel)
                0, // y_pos
                0, // x_pos
                '', // Stil: Normal
                array(0,64,128) // Farbe
            );
          }
/*
ob_start();
echo '$current_page'."\n";
var_dump($current_page);
echo '$pID'."\n";
var_dump($pID);
echo '$product_page_link_id'."\n";
var_dump($product_page_link_id);
echo "\n\n";
$content_text = ob_get_contents();
ob_end_clean();
error_log( $content_text, 3, 'C:/xampp/htdocs/modified2/log/mo_pics_error.log');
*/
          // Rendert das Smarty-Template in HTML und schreibt es in die PDF.
          $html = $this->smarty->fetch($this->smarty->tpl_vars['tpl_path'].'pdf_catalog/pdf_product.html');
          $this->epdf->writeHTML($html, true, false, true, false, '');

          // Finale Bereinigung der globalen Variablen und Objekte für den nächsten Loop
          unset($GLOBALS['xtPrice']);    // Nicht zwingend nötig, da Klassen-Property existiert, aber sauber
          unset($GLOBALS['main']);       // Nicht zwingend nötig, aber sauber
          unset($GLOBALS['product']);    // **Wichtig:** product-Objekt global dereferenzieren
          unset($product_object);        // product-Objekt dereferenzieren
          unset($product_stream_data);   // Datenbankzeile dereferenzieren
      }

      // --- FINALE BEREINIGUNG NACH DER SCHLEIFE ---
      
      // Datenbank-Ressource freigeben (abschließend)
      xtc_db_free_result($products_query_handle); 
      
      // Einmalig erzeugtes xtcPrice-Objekt freigeben (abschließend)
      unset($this->xtPrice);
    }

    /**
     * Endseite rendern
     */
    public function renderEnding(): void {
        $this->smarty->assign('STORE_NAME_ADDRESS', STORE_NAME_ADDRESS);
        $this->smarty->assign('SHOP_URL', $this->config->get('shop_url'));

        $settings = $this->buildPageSettings('ending');
        
        $this->epdf->setNextPageSettings($settings); 

        // Jetzt neue Seite erstellen -> Header() setzt Zustand von NEXT auf CURRENT und resettet NEXT auf null.
        $this->epdf->AddPage();
        $this->epdf->SetBookMark(PDF_CATALOG_TAB_ENDING, 0, 0, '', 'B', array(0,64,128));

        $html = $this->smarty->fetch($this->smarty->tpl_vars['tpl_path'].'pdf_catalog/pdf_ending.html');
        $this->epdf->writeHTML($html, true, false, true, false, '');
    }

    public function output(string $filename, string $destination = 'I'): void {
        $this->epdf->Output($filename, $destination);
    }

    public function getPdf(): TCPDF {
        return $this->epdf;
    }
    
    /**
     * Hilfsfunktion: Hex-Color -> RGB array
     */
    protected function hex2rgb(string $hex): array {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2))
        ];
    }

    /**
     * Ruft den vollständigen Kategoriepfad (Breadcrumb) als String ab.
     * @param int $category_id Die ID der Startkategorie.
     * @param int $language_id Die aktuelle Sprach-ID.
     * @return string Der formatierte Pfad (z.B. "Top -> Jacken -> Fleece").
     */
    protected function getCategoryPathString(int $category_id, int $language_id): string {
        // Wir verwenden ein Array, um die Pfade zu speichern und später umzukehren/zu verbinden.
        $path_array = [];
        $current_id = $category_id;
        
        // Die Schleife läuft von der aktuellen ID nach oben, bis die Parent-ID 0 erreicht ist.
        while ($current_id > 0) {
            $category_query = "SELECT 
                                   c.parent_id, 
                                   cd.categories_name 
                               FROM " . TABLE_CATEGORIES . " c
                               JOIN " . TABLE_CATEGORIES_DESCRIPTION . " cd 
                                 ON c.categories_id = cd.categories_id
                               WHERE 
                                   c.categories_id = " . (int)$current_id . " 
                                   AND cd.language_id = " . (int)$language_id;
            
            $category_data = xtc_db_fetch_array(xtc_db_query($category_query));
            
            if ($category_data) {
                // Den Namen an den Anfang des Arrays einfügen (für die korrekte Reihenfolge: Top -> Unterkategorie)
                array_unshift($path_array, $category_data['categories_name']);
                
                // Zur Parent-Kategorie wechseln
                $current_id = (int)$category_data['parent_id'];
            } else {
                // Stopp, falls die Kategorie nicht gefunden wird (Sicherheit)
                break;
            }
        }
        
        // Rückgabe des Pfads, verbunden mit einem Pfeil (Arrow)
        return implode(' &rarr; ', $path_array);
    }

    /**
     * Konvertiert das assoziative Array des modified Category-Trees in ein einfaches Array von IDs.
     * * @param array $category_tree_array Das Ergebnis von xtc_get_category_tree().
     *   @return array Ein flaches Array mit den Integer-Kategorie-IDs.
     */
    public static function get_flat_category_ids(array $category_tree_array): array {
        $flat_ids = [];
        foreach ($category_tree_array as $category_item) {
            // Stellen Sie sicher, dass der 'id'-Schlüssel existiert und einen Wert hat.
            // Konvertieren Sie den Wert direkt in einen Integer, um die Sicherheit zu erhöhen.
            if (isset($category_item['id']) && is_numeric($category_item['id'])) {
                $flat_ids[] = (int)$category_item['id'];
            }
        }
        // Entfernen Sie doppelte IDs (falls die Tree-Funktion die ID mehrfach listet)
        // und den Eintrag '0' (Hauptkategorie / TEXT_TOP), falls vorhanden.
        $flat_ids = array_unique($flat_ids);
        
        // Filtert den Hauptkategorie-Eintrag '0' heraus, falls er enthalten ist
        return array_filter($flat_ids, function($id) {
            return $id > 0;
        });
    }


    /**
     * Bereinigt einen String für die Verwendung als sicherer Dateiname.
     * Umlaute werden transliteriert.
     * Leerzeichen werden durch Bindestriche (-) ersetzt.
     * Alle anderen Sonderzeichen werden durch Unterstriche (_) ersetzt.
     * @param string $text Der zu bereinigende String.
     * @return string Der bereinigte Dateiname.
     */
    public static function slugifyFilename(string $text): string {
        // 1. Text in Kleinbuchstaben umwandeln
        $text = mb_strtolower($text, 'UTF-8'); 

        // 2. Umlaute und Sonderzeichen in ASCII-ähnliche Zeichen transliterieren (z.B. "ä" -> "ae")
        if (function_exists('iconv')) {
            $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        }

        // --- ZWEI-PHASEN-ERSETZUNG ---

        // PHASE 1: Alle Nicht-Alphanumerischen Zeichen (außer Leerzeichen und dem gewünschten Trennzeichen Bindestrich/-)
        // werden durch den UNTERSTRICH ersetzt.
        // Erlaubt: a-z, 0-9, Leerzeichen (\s), Unterstrich (_) und Bindestrich (-)
        $text = preg_replace('/[^a-z0-9\s_-]/u', '_', $text);

        // PHASE 2: Alle Leerzeichen (\s) und Mehrfach-Bindestriche/-Unterstriche konsolidieren.
        // a) Leerzeichen (\s) werden zu Bindestrichen (-).
        // b) Mehrfache Bindestriche/Unterstriche werden auf einen reduziert.
        $text = preg_replace('/[\s_]+/', '-', $text);

        // 3. Führende/Endende Bindestriche entfernen
        $text = trim($text, '-');
        
        return $text;
    }

}
