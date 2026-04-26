<?php
/**
 * PDF-Katalog CSS Stylesheet
 *
 * Admin-Stylesheet für die BX PDF-Katalog-Administrationsoberfläche.
 * Diese Datei wird automatisch über das modified Auto-Loading-System geladen
 * und stellt Styling für die Konfigurationsseite, Tab-Navigation, Bildvorschau
 * und PDF-Dateiliste bereit.
 *
 * @package    modified
 * @subpackage admin/includes/extra/css
 * @category   PDF Catalog
 * @author     BX Development Team
 * @copyright  Copyright (c) 2025, BX Development
 * @license    GNU General Public License v2.0
 * @link       https://www.modified-shop.org
 * @version    1.0.1
 * @since      2025-10-20
 *
 * @loadorder  500 (Standard für extra/css/)
 * @hook       auto-loading via modified framework
 * @condition  MODULE_SYSTEM_PDF_CATALOG_STATUS == 'True' && basename($_SERVER['PHP_SELF']) == 'pdf_catalog.php'
 *
 * @dependencies
 * - Font Awesome 7.0.1 (CDN): Icons für Benutzeroberfläche
 * - Fancybox 6.0 (CDN): Lightbox für Bildvorschau
 * - Fancybox UMD Script (CDN): JavaScript-Funktionalität
 *
 * @features
 * - Tab-Navigation Styling (aktiv/inaktiv States)
 * - Thumbnail-Vorschau für Hintergrundbilder
 * - PDF-Dateiliste mit Hover-Effekten
 * - Modal-Fenster für PT/MM-Rechner
 * - Responsive Grid-Layout für Konfiguration
 * - Delete-Button Checkboxen mit Icons
 * - Fancybox Lightbox für Vollbildansicht
 * - SumoSelect Dropdown-Styling
 * - Color-Picker Integration
 * - Form-Validierungs-Styling
 *
 * @css_classes
 * - .thumb: Container für Bild-Thumbnails mit Hover-Effekt
 * - .thumb .overlay: Gradient-Overlay mit Dateiname + Delete
 * - .delete-btn: Label-Wrapper für Delete-Checkboxen
 * - .tabs .tab-nav: Horizontale Tab-Navigation
 * - .tabs .tab-content: Tab-Content-Container
 * - .modal: Modal-Dialog für PT/MM-Rechner
 * - .modal-content: Modal-Inhalt mit Animation
 * - .close: Modal-Schließen-Button (×)
 * - .color-box-wrapper: Grid-Layout für Farbauswahl
 * - .bg-image-grid: Grid für Hintergrundbild-Upload
 * - .config-row: Konfigurations-Zeile mit Label + Input
 *
 * @external_resources
 * - Font Awesome 7.0.1: https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css
 * - Fancybox CSS: https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css
 * - Fancybox JS: https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js
 *
 * @browser_support
 * - Chrome/Edge: 90+
 * - Firefox: 88+
 * - Safari: 14+
 * - CSS Grid, Flexbox, Custom Properties, Transitions
 *
 * @changelog
 * - 2025-10-20: Initial release (v1.0.0)
 *               - Tab-Navigation Styling
 *               - Thumbnail-Grid für Bilder
 *               - Modal-Fenster Styling
 *               - Delete-Button mit Checkboxen
 * - 2025-11-28: DocBlock hinzugefügt (v1.0.1) (benax)
 *               - Standard-Dokumentation erstellt
 *               - CSS-Klassen dokumentiert
 *               - External Resources dokumentiert
 *
 * --------------------------------------------------------------
 * $Id: admin/includes/extra/css/pdf_catalog.php 16360 2025-11-28 10:15:00Z benax $
 * modified eCommerce Shopsoftware
 * http://www.modified-shop.org
 *
 * Copyright (c) 2009 - 2013 [www.modified-shop.org]
 * --------------------------------------------------------------
 * Released under the GNU General Public License
 */

defined('_VALID_XTC') or die('Direct Access to this location is not allowed.');

  if (defined('MODULE_SYSTEM_PDF_CATALOG_STATUS') && MODULE_SYSTEM_PDF_CATALOG_STATUS == 'True' && basename($_SERVER['PHP_SELF']) == 'pdf_catalog.php') {
?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css">
  <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js"></script>
  <style>
    /* PDF Catalog Admin Styles */
    .SumoSelect.format,
    .SumoSelect.main_font_type,
    .SumoSelect.header_font_type,
    .SumoSelect.footer_font_type {
        display: block;
    }

    .SumoSelect.customer_group_id > p.SlectBox,
    .SumoSelect.language_id > p.SlectBox,
    .SumoSelect.categories_id > p.SlectBox {
      margin-top: -26px;
    }

    .thumb {
      display: inline-block;
      position: relative;
      width: 100px;
      height: 140px;
      margin: 8px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      overflow: hidden;
      vertical-align: top;
      transition: transform .12s ease, box-shadow .12s ease;
      border: 1px solid #e6e6e6;
    }

    .thumb:hover {
      transform: translateY(-4px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }

    /* Fancybox-Link füllt den Container */
    .thumb a {
      display: block;
      width: 100%;
      height: 100%;
      text-decoration: none;
      color: inherit;
    }

    .thumb a img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    /* Overlay für Dateiname + Delete */
    .thumb .overlay {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      padding: 6px 8px;
      background-image: linear-gradient(to bottom, rgba(0,0,0,0), rgba(0,0,0,0.35));
      color: #fff;
      font-size: 12px;

      display: flex;
      flex-direction: column;   /* Datei-Name und Checkbox untereinander */
      align-items: center;      /* horizontal zentriert */
      justify-content: flex-end;/* unten ausgerichtet */
      text-align: center;
      gap: 6px;                 /* kleiner Abstand zwischen Filename & Checkbox */
    }

    /* Label als Wrapper für Checkbox */
    label.delete-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
    }

    /* Verstecke native Checkbox */
    label.delete-btn input[type="checkbox"] {
      position: absolute;
      left: -9999px;
    }

    /* Sichtbarer Button-Style */
    label.delete-btn .label-text {
      background:rgba(110, 156, 37, 0.5);
      padding: 4px 8px;
      border-radius: 16px;
      transition: background .12s ease;
      color: #ffffff;
      font-size: 12px;
    }

    /* Hover-Effekt */
    label.delete-btn:hover .label-text {
      background: rgba(110, 156, 37, 1);
    }

    /* Wenn Checkbox aktiviert */
    label.delete-btn input[type="checkbox"]:checked + .label-text {
      background: rgba(255,80,80,0.95);
      color: #fff;
    }

    .tabs .tab-nav {
      list-style: none; 
      padding: 0;
      display: flex;
      gap: 6px;
      margin:0;
    }
    .tabs .tab-nav li a {
      padding: 6px 10px;
      background: #f1f1f1;
      border: 1px solid #ccc;
      border-bottom: none;
      display: inline-block;
      border-radius: 4px 4px 0 0;
      text-decoration: none;
      color: #222;
    }
    .tabs .tab-nav li a.active {
      background: #AF417E;
      color: #fff;
      font-weight: bold;
    }
    .tabs .tab-content {
      border-top: 1px solid #ccc;
    }
    .tabs .tab-content > div {
      display: none;
      padding: 5px;
      border: 1px solid #ccc;
      background: #fff;
      border-top: none;
    }
    .tabs .tab-content > div.active {
      display: block;
    }

    .boxRight .contentTable {
      border: 1px solid #ccc;
    }
    .tableBoxCenter tr {
      border-left: 1px solid #aaa;
      border-right: 1px solid #aaa;
    }
    .inputBtnSection {
      white-space: nowrap;
    }
    #font_conversion .contentTable {
      margin-bottom: 5px;
    }
    a.file_list {
      font-weight: bold;
      color: #ffffffff !important;
      background-color: #6e9c25ff !important;
    }
    a.file_list:hover {
      font-weight: bold;
      color: #ffffff !important;
      background-color: #AF417E !important;
    }
    a.file_list.active {
      font-weight: bold;
      color: #ffffff !important;
      background-color: #AF417E !important;
    }
    
    .fixed_messageStack {
      display: none;
    }

    label.inline-block {
      display: inline-block;
      margin: 5px 0 2px 0;
      font-weight: bold;
    }
    label.inline-block span {
      font-weight: normal;
    }

    .cfg_select_option > label {
      min-width: 60px;
      text-align: center;
    }

    tr.dataTableRow:nth-child(2n+1) {
      background: none repeat scroll 0 0 rgba(175, 65, 126, 0.1);
    }


    /* Modal-Styling */
    #pdfModal {
      display: none; 
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.5);
    }
    #pdfModal .modal-content {
      padding: 0; 
      border: 1px solid #aaa; 
      background-color: #fff; 
      font-family: Arial, sans-serif; 
      font-size: 14px; 
      margin: auto; 
      box-shadow: 0 2px 5px rgba(0,0,0,0.25);
      width: 400px; 
      margin-top: 10%;
      border-radius: 8px;
      overflow: hidden;
    }
    #pdfModal .modal-content h3 {
      margin: 0;
      padding: 8px 15px;
      background-color: #AF417E;
      color: white;
      font-size: 16px;
      font-weight: bold;
    }

    #pdfModal .modal-content > div {
      padding: 15px;
    }

    #pdfModal .modal-content > div > div {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
    }
    #pdfModal .modal-content > div > div > label,
    #pdfModal .modal-content > div > div > span {
      width: 120px; 
      flex-shrink: 0; 
      margin-right: 10px; 
      font-weight: bold;
    }
    #pdfModal .modal-content > div > div > input {
      flex-grow: 1; 
      padding: 6px; 
      border: 1px solid #aaa;
    }
    #pdfModal #result_output {
      color: #AF417E; 
      flex-grow: 1; 
      padding: 6px; 
      border: 1px solid #aaa; 
      text-align: center;
      background-color: #f9f9f9;
    }
    #pdfModal .close {
      color: white;
      float: right;
      font-size: 20px;
      font-weight: bold;
      cursor: pointer;
    }
    #pdfModal .close:hover,
    #pdfModal .close:focus {
      color: black;
      text-decoration: none;
      cursor: pointer;
    }

    .fixed_messageStack {
      /* 1. Aus dem Dokumentenfluss nehmen */
      position: fixed; 
      /* 2. Oben zentrieren */
      top: 88px; 
      left: 50%;
      transform: translateX(-50%); /* Zentriert den Container horizontal */
      /* 3. Über allen anderen Elementen anzeigen */
      z-index: 1000; 
      /* 4. Aussehen und Breite festlegen */
      width: 80%; /* Beispiel: Volle Breite */
      /* max-width: 800px; Optional: Maximale Breite für bessere Lesbarkeit */
      padding: 10px 0;
      text-align: center;    
      /* Wichtig: Standardmäßig ausgeblendet */
      display: none;
    }
    
    .error_message,
    .warning_message,
    .info_message,
    .success_message {
      margin-bottom: 2px;
      display: inline-block;
      width: 100%;
    }

    input.is-invalid {
      background-color: red;
      color: white;
    }

    div.composer_warn {
      background-color:#F2DEDE;
      border:solid #DCA7A7 1px;
      color:#A94442;
      font-family: Verdana,Arial,sans-serif;
      font-size: 10px;
      padding: 4px;
      vertical-align: middle;
    }

    div.composer_ok {
      background-color:#DFF0D8;
      border:solid #D0E9C6 1px;
      color:#3C763D;
      font-family: Verdana,Arial,sans-serif;
      font-size: 10px;
      padding: 4px;
      vertical-align: middle;
    }

    div.composer_ok ul,
    div.composer_warn ul {
      margin: 0;
      padding: 0;
      text-align: left;
    }

    div.composer_ok ul,
    div.composer_warn ul li {
      margin-left: 20px;
    }

    .fancybox__container {
      --fancybox-color: #dbdbdb;
      --fancybox-backdrop-bg: rgba(256, 256, 256, 0.85);
    }
  </style>
  <?php } ?>