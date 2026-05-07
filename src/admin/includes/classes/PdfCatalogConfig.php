<?php
/* -----------------------------------------------------------------------------------------
   PdfCatalogConfig.php
   Konfigurations-Manager für PDF-Katalog
   ---------------------------------------------------------------------------------------*/
namespace PdfKatalog\Includes\Classes;

use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use FilesystemIterator;
use DirectoryIterator;
use Exception;

class PdfCatalogConfig {
    private static ?PdfCatalogConfig $instance = null; // Singleton-Pattern
    protected string $configFile;
    protected array $data = [];

    public function __construct() {
        $this->configFile = DIR_FS_ADMIN.'config/pdf_catalog.json';
        $this->load();
    }

    /**
     * Lade die JSON-Datei oder lege Defaults an.
     */
    protected function load() {
        if (file_exists($this->configFile)) {
            $json = file_get_contents($this->configFile);
            $data = json_decode($json, true);
            if (is_array($data)) {
                $this->data = $data;
                return;
            }
        }
        // Defaults laden, falls Datei fehlt oder ungültig
        $this->data = $this->getDefaultConfig();
        $this->save();
    }

    /**
     * Speichere aktuelle Konfiguration in JSON.
     */
    public function save(array $data = [], array $files= []): void {
        $allowedFields = [
            'pdf_filelist',
            'shop_name',
            'shop_url',
            'pdf_catalog_creator',
            'pdf_catalog_author',
            'pdf_catalog_title',
            'pdf_catalog_subject',
            'pdf_catalog_keywords',

            'orientation',
            'format',
            'pdf_catalog_margin_left',
            'pdf_catalog_margin_right',
            'pdf_catalog_margin_top',
            'pdf_catalog_margin_bottom',
            'pdf_catalog_margin_header',
            'pdf_catalog_margin_footer',
            'pdf_header_logo',
            'pdf_header_logo_width',
            'pdf_header_text_color',
            'pdf_header_line_color',
            'pdf_footer_text_color',
            'pdf_footer_line_color',
            'header_font_type',
            'header_font_size',
            'footer_font_type',
            'footer_font_size',

            'pdf_page_default_bgcolor',
            'main_font_type',
            'main_font_size',
            
            'header_mode_default',
            'footer_mode_default',

            'cover_header_mode',
            'cover_footer_mode',
            'cover_bgcolor',
            'cover_bgimage',

            'toc_header_mode',
            'toc_footer_mode',
            'toc_bgcolor',
            'toc_bgimage',
            
            'product_header_mode',
            'product_footer_mode',
            'product_bgcolor',
            'product_bgimage',
            
            'ending_header_mode',
            'ending_footer_mode',
            'ending_bgcolor',
            'ending_bgimage',

            'category_id',
            'customer_group_id',
            'currencies_code',
            'language_id',
            'pdf_toc_include_products',
            'product_more_images',
            'product_description',
            'product_attribute_images'

        ];

        if(empty($data)) $data = $this->data;

        foreach ($data as $k => $v) {
            if (in_array($k, $allowedFields)) {
                // SICHERHEIT: Input-Sanitization je nach Feldtyp
                $this->data[$k] = $this->sanitizeInput($k, $v);
            }
        }

        $toDeleteBgImg = array( 'cover_bgimage', 
                                'toc_bgimage', 
                                'product_bgimage', 
                                'ending_bgimage',
                                'pdf_header_logo');

        foreach($toDeleteBgImg as $delete) {
            if (isset($_POST[$delete.'_delete'])) {
                if (!empty($this->data[$delete]) && file_exists($this->data[$delete])) {
                unlink($this->data[$delete]);
                }
                $this->data[$delete] = '';
            }
        }

        if(!empty($files)) {
            foreach ($files as $field => $file) {
                if ($file['error'] === UPLOAD_ERR_OK) {
                    $targetDir = DIR_FS_ADMIN.DIR_WS_IMAGES.'pdf_catalog/';
                    if (!file_exists($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }

                    // SICHERHEIT: Dateivalidierung
                    $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    
                    $finfo = new \finfo(FILEINFO_MIME_TYPE);
                    $mimeType = $finfo->file($file['tmp_name']);
                    
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    
                    if (!in_array($mimeType, $allowedImageTypes) || !in_array($ext, $allowedExtensions)) {
                        throw new Exception("Ungültiger Dateityp für $field. Nur Bilder erlaubt.");
                    }
                    
                    if ($file['size'] > 5 * 1024 * 1024) { // Max 5MB
                        throw new Exception("Datei zu groß für $field (max. 5MB)");
                    }

                    // Sicherer Dateiname
                    $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '', $field . '.' . $ext);
                    $targetFile = $targetDir . $safeName;

                    if (pathinfo($targetFile, PATHINFO_FILENAME) === pathinfo($this->data[$field], PATHINFO_FILENAME) && file_exists($this->data[$field])) {
                        unlink($this->data[$field]);
                    }

                    if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
                        throw new Exception("Fehler beim Speichern von $field");
                    }
                    $this->data[$field] = $targetFile;
                }
            }
        }
        file_put_contents($this->configFile, json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Sanitisiert Eingabedaten basierend auf dem Feldtyp
     */
    private function sanitizeInput(string $field, $value) {
        // Numerische Felder
        $numericFields = ['pdf_catalog_margin_left', 'pdf_catalog_margin_right', 'pdf_catalog_margin_top', 
                         'pdf_catalog_margin_bottom', 'pdf_catalog_margin_header', 'pdf_catalog_margin_footer',
                         'pdf_header_logo_width', 'header_font_size', 'footer_font_size', 'main_font_size'];
        
        // Farb-Felder (Hex-Werte)
        $colorFields = ['pdf_header_text_color', 'pdf_header_line_color', 'pdf_footer_text_color', 
                       'pdf_footer_line_color', 'pdf_page_default_bgcolor', 'cover_bgcolor', 
                       'toc_bgcolor', 'product_bgcolor', 'ending_bgcolor'];
        
        // URL-Felder
        $urlFields = ['shop_url'];
        
        if (in_array($field, $numericFields)) {
            return max(0, min(9999, (float)$value)); // Zwischen 0 und 9999
        } elseif (in_array($field, $colorFields)) {
            return preg_match('/^#[0-9A-Fa-f]{6}$/', $value) ? $value : '#000000';
        } elseif (in_array($field, $urlFields)) {
            return filter_var($value, FILTER_SANITIZE_URL);
        } else {
            // Standard: HTML-Entities escapen, maximale Länge
            return substr(htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8'), 0, 255);
        }
    }

    /** 
     * Standardwerte zurückgeben.
     */
    protected function getDefaultConfig() {
        return [
            'pdf_filelist'              => 'y',
            'shop_name'                 => 'Der Eisenhans',
            'shop_url'                  => 'www.der-eisenhans.de',
            'pdf_catalog_creator'       => '',
            'pdf_catalog_author'        => '',
            'pdf_catalog_title'         => 'Produktkatalog',
            'pdf_catalog_subject'       => 'Kollektion 2025',
            'pdf_catalog_keywords'      => 'TCPDF, PDF, example, test, guide',

            'orientation'               => 'P',
            'format'                    => 'A4',
            'pdf_catalog_margin_left'   => 15,
            'pdf_catalog_margin_right'  => 15,
            'pdf_catalog_margin_top'    => 27,
            'pdf_catalog_margin_bottom' => 25,
            'pdf_catalog_margin_header' => 5,
            'pdf_catalog_margin_footer' => 10,
            'pdf_header_logo'           => '',
            'pdf_header_logo_width'     => 20,
            'pdf_header_text_color'     => '#000000',
            'pdf_header_line_color'     => '#AF417E',
            'pdf_footer_text_color'     => '#000000',
            'pdf_footer_line_color'     => '#AF417E',
            'header_font_type'          => 'dejavusans',
            'header_font_size'          => 14,
            'footer_font_type'          => 'dejavusans',
            'footer_font_size'          => 10,
            'pdf_page_default_bgcolor'  => '#FFFFFF',
            'main_font_type'            => 'dejavusans',
            'main_font_size'            => 10,
            
            'header_mode_default'       => 'standard',
            'footer_mode_default'       => 'standard',

            'cover_header_mode'         => 'standard',
            'cover_footer_mode'         => 'standard',
            'cover_bgcolor'             => '#ffffff',
            'cover_bgimage'             => '',

            'toc_header_mode'           => 'standard',
            'toc_footer_mode'           => 'standard',
            'toc_bgcolor'               => '#ffffff',
            'toc_bgimage'               => '',
            
            'product_header_mode'       => 'standard',
            'product_footer_mode'       => 'standard',
            'product_bgcolor'           => '#ffffff',
            'product_bgimage'           => '',
            
            'ending_header_mode'        => 'standard',
            'ending_footer_mode'        => 'standard',
            'ending_bgcolor'            => '#ffffff',
            'ending_bgimage'            => '',

            'category_id'               => '1',
            'customer_group_id'         => '1',
            'language_id'               => '2',
            'currencies_code'           => 'EUR',
            'pdf_toc_include_products'  => 'y',
            'product_more_images'       => 'y',
            'product_description'       => 'long',
            'product_attribute_images'  =>  'y'
        ];
    }

    /**
     * Einzelnen Wert holen.
     */
    public function get(string $key, mixed $default = null): mixed {
        return array_key_exists($key, $this->data) ? $this->data[$key] : $default;
    }

    /**
     * Einzelnen Wert setzen.
     */
    public function set(string $key, mixed $value): void {
        $this->data[$key] = $value;
    }

    /**
     * Alle Konfigurationswerte zurückgeben.
     */
    public function all() {
        return $this->data;
    }
    
    /**
     * Utility-Funktionen für Dateisuche (Case-Insensitive, beliebige Endungen, auch Doppel-Endungen).
     */

    /**
     * Gibt den Kern-Dateinamen ohne jegliche Endungen zurück.
     * Beispiel: "backup.tar.gz" → "backup"
     */
    public static function getBasenameWithoutExtensions(string $filename): string {
        $pos = strpos($filename, '.');
        return $pos === false ? $filename : substr($filename, 0, $pos);
    }

    /**
     * Sucht Dateien nach exaktem Kernnamen (Case-Insensitive).
     *
     * @param string $directory  Verzeichnis, in dem gesucht werden soll
     * @param string $basename   Gesuchter Name ohne Endung(en), z. B. "backup"
     * @param bool   $recursive  Soll rekursiv in Unterordnern gesucht werden?
     * @return array Pfade zu allen Treffern
     */
    public static function findFilesByName(string $directory, string $basename, bool $recursive = true): array {
        $basename = strtolower($basename);
        $matches = [];

        if ($recursive) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS)
            );
        } else {
            $iterator = new DirectoryIterator($directory);
        }

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $nameWithoutExt = self::getBasenameWithoutExtensions($file->getFilename());
                if (strtolower($nameWithoutExt) === $basename) {
                    $matches[] = $file->getPathname();
                }
            }
        }

        return $matches;
    }

    /**
     * Sucht Dateien, die einen bestimmten Teilstring im Kernnamen enthalten.
     * Beispiel: "backup" findet auch "mybackup.tar.gz"
     */
    public static function findFilesBySubstring(string $directory, string $needle, bool $recursive = true): array {
        $needle = strtolower($needle);
        $matches = [];

        if ($recursive) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS)
            );
        } else {
            $iterator = new DirectoryIterator($directory);
        }

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $nameWithoutExt = self::getBasenameWithoutExtensions($file->getFilename());
                if (str_contains(strtolower($nameWithoutExt), $needle)) {
                    $matches[] = $file->getPathname();
                }
            }
        }
        return $matches;
    }

    /**
     * Liest grundlegende Font-Informationen aus einer TTF/OTF-Datei.
     * Gibt ein assoziatives Array mit den wichtigsten Infos zurück.
     */
    public static function getFontInfos(string $filename): array {
        try {
            $font = \FontLib\Font::load($filename);
            $font->parse();
            $info = [
                'fontName'          => $font->getFontName(),
                'fontSubfamily'     => $font->getFontSubfamily(),
                'fontSubfamilyID'   => $font->getFontSubfamilyID(),
                'fontFullName'      => $font->getFontFullName(),
                'fontVersion'       => $font->getFontVersion(),
                'fontWeight'        => $font->getFontWeight(),
                'fontPostscriptName'=> $font->getFontPostscriptName(),
            ];
            $font->close();
            return $info;
        } catch (\Throwable $e) {
            return ['error' => $e->getMessage()];
        }
    }


    /**
     * Ermittelt den TCPDF-Stil-Code ('', 'B', 'I', 'BI') basierend auf den Font-Infos.
     */

    public static function getTcpdfStyle(array $fontInfos): string {
        $style     = '';
        $subfamily = strtolower($fontInfos['fontSubfamily'] ?? '');
        $weight    = $fontInfos['fontWeight'] ?? 400;

        // 1. Gewicht prüfen (700 = Bold)
        if (strpos($subfamily, 'bold') !== false || $weight >= 600) {
            $style .= 'B';
        }

        // 2. Stil prüfen (Italic)
        if (strpos($subfamily, 'italic') !== false || strpos($subfamily, 'oblique') !== false) {
            $style .= 'I';
        }

        // 3. Wenn leer, ist es Regular/Standard
        if (empty($style)) {
            return ''; 
        }

        // 4. BI oder IB sortieren (TCPDF akzeptiert beides, aber BI ist Standard)
        return strtoupper($style);
    }
    
    /**
     * Entwurfsmuster Singleton 
     * Sicherstellen dass die Klasse nur eine Instanz hat, während ein globaler Zugriffspunkt auf diese Instanz bereitgestell wird.
     * @return PdfCatalogConfig 
     */
    public static function getInstance(): PdfCatalogConfig {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
}
