<?php
namespace PdfKatalog\Includes\Classes;

use TCPDF;
use Smarty;
use PdfKatalog\Includes\Classes\PdfCatalogConfig;

class PdfCatalogTcpdf extends TCPDF {
    // Enthält alle Einstellungen (Modi, HTML, Background) für die aktuelle Seite.
    protected ?array $current_settings = null;
    
    // Enthält alle Einstellungen für die nächste Seite. Wird in Header() konsumiert.
    protected ?array $page_settings_next = null;
    
    // Default-Einstellungen (Modi/Background)
    protected array $page_settings_default = [];

    // Optional: Smarty-Instanz, falls Sie HTML im Footer/Header rendern müssen
    protected Smarty $smarty;

    public function __construct(
        private PdfCatalogConfig $config,
        $orientation = 'P', 
        $unit = 'mm', 
        $format = 'A4', 
        $unicode = true, 
        $encoding = 'UTF-8', 
        $diskcache = false, 
        $pdfa = false
    ) {
        // 1. Parent-Konstruktor aufrufen
        parent::__construct($orientation, $unit, $format, $unicode, $encoding, $diskcache, $pdfa);
        
        // 2. Smarty-Setup (nur für Default-Footer/Header, falls benötigt)
        $this->smarty = new Smarty();
        $this->smarty->caching = 0;
        $this->smarty->assign('language', $config->get('language_id', 2));
        $this->smarty->assign('tpl_path', DIR_FS_CATALOG.'templates/'.CURRENT_TEMPLATE.'/pdf_catalog/');

        $this->smarty->assign('STORE_NAME_ADDRESS', STORE_NAME_ADDRESS);
        $this->smarty->assign('PAGE_TOTAL_PAGES', $this->getAliasNbPages());
        $this->smarty->assign('PAGE_NUM_PAGES', $this->getAliasNumPage());
        // ... weitere Smarty-Zuweisungen ...
        
        $tpl_path = $this->smarty->tpl_vars['tpl_path'];
        // 3. Default-Werte aus der Konfiguration setzen
        $this->page_settings_default = [
            'header_mode' => $this->config->get('header_mode_default') ?? 'standard',
            'footer_mode' => $this->config->get('footer_mode_default') ?? 'standard',
            'background'  => ['image' => ''], // Setzen Sie hier Ihren Default-Hintergrund
            'header_html' => $this->smarty->fetch($tpl_path . 'pdf_header_default.html'),
            'footer_html' => $this->smarty->fetch($tpl_path . 'pdf_footer_default.html')
        ];

        // Die 'next'-Einstellungen bleiben NULL, um das Chaos zu Beginn zu vermeiden.
    }

    /**
     * Setzt alle Header-, Footer- und Hintergrund-Einstellungen für die nächste Seite.
     */
    public function setNextPageSettings(array $settings): void {
        $this->page_settings_next = $settings;
    }
    
    /**
     * Header wird immer aufgerufen, wenn AddPage() oder AutoPageBreak beginnt.
     * Dient als ZENTRALER PUNKT für das Verschieben/Zurücksetzen des Zustands.
     */
    public function Header(): void {
        // 1. Zustand für DIESE Seite setzen (Next wird zu Current)
        $this->current_settings = $this->page_settings_next ?? $this->page_settings_default;
        
        // 2. Zustand für die NÄCHSTE Seite zurücksetzen
        $this->page_settings_next = null; 
        
        // 3. Hintergrund zeichnen (aus current_settings)
        $this->drawBackground();

        // 4. Header-Inhalt zeichnen (aus current_settings)
        $mode = $this->current_settings['header_mode'] ?? 'standard';
        
        if ($mode === 'standard') {
            parent::Header();
        } elseif ($mode === 'custom') {
            $html = $this->current_settings['header_html'] ?? '';
            if (!empty($html)) {
                $this->SetY((float)$this->config->get('pdf_catalog_margin_header'));
                $this->SetFont($this->config->get('main_font_type'), '', $this->config->get('main_font_size'));
                $this->writeHTMLCell(0, 0, '', '', $html, 0, 1, false, true, '', true);
            }
        }
        // 'none' => nichts tun
    }

    /**
     * Footer analog. Verwendet den in Header() gesetzten Zustand (current_settings).
     * KEIN RESET IST HIER NÖTIG ODER ERLAUBT!
     */
    public function Footer(): void {
        // Zustand ist bereits in $this->current_settings verfügbar (gesetzt durch Header)
        $mode = $this->current_settings['footer_mode'] ?? 'standard';
        
        if ($mode === 'standard') {
            parent::Footer();
        } elseif ($mode === 'custom') {
            $html = $this->current_settings['footer_html'] ?? '';
            if (!empty($html)) {
                $this->SetY(((float)$this->config->get('pdf_catalog_margin_footer') * -1));
                $this->SetFont($this->config->get('main_font_type'), '', $this->config->get('main_font_size'));
                $this->writeHTMLCell(0, 0, '', '', $html, 0, 1, false, true, '', true);
            }
        }
        // 'none' => nichts tun
    }
    
    // Hilfsmethode zur Zentralisierung der Hintergrundlogik
    protected function drawBackground(): void {
        $bg = $this->current_settings['background'] ?? [];
        $ch = $this->current_settings['bgcolor'] ?? [];
        $w  = $this->getPageWidth();
        $h  = $this->getPageHeight();
        
        // Zuerst nach seiten-spezifischem Bild prüfen
        if (!empty($bg['image']) && is_file($bg['image'])) {
            $bMargin = $this->getBreakMargin();
            $auto_page_break = $this->AutoPageBreak;
            $this->SetAutoPageBreak(false, 0);
            $this->Image($bg['image'], 0, 0, $w, $h, '', '', '', false, 300, '', false, false, 0);
            $this->SetAutoPageBreak($auto_page_break, $bMargin);
            $this->setPageMark();
        } else {  // Wenn KEIN Bild gesetzt ist, die Hintergrundfarbe verwenden.
             $color_hex = $bg['color'] ?? $this->config->get('pdf_page_default_bgcolor'); 

            if (!empty($color_hex)) {
                // WICHTIG: Die Farbe darf nicht als Array übergeben werden, nur der Hex-Wert
                $rgb = $this->hex2rgb($color_hex);
                $this->SetFillColorArray($rgb);
                $this->Rect(0, 0, $w, $h, 'F');
            }
        }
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
}
