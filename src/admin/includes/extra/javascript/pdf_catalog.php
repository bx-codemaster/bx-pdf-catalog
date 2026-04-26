<?php
/**
 * PDF-Katalog JavaScript-Handler
 *
 * JavaScript-Funktionen für die BX PDF-Katalog-Administrationsoberfläche.
 * Diese Datei wird automatisch über das modified Auto-Loading-System geladen
 * und stellt clientseitige Funktionalität für die Konfigurationsseite bereit.
 *
 * @package    modified
 * @subpackage admin/includes/extra/javascript
 * @category   PDF Catalog
 * @author     benax
 * @copyright  Copyright (c) 2025, BX-Coding
 * @license    GNU General Public License v3.0
 * @link       https://www.modified-shop.org
 * @version    1.0.2
 * @since      2025-10-20
 *
 * @loadorder  500 (Standard für extra/javascript/)
 * @hook       auto-loading via modified framework
 * @condition  MODULE_SYSTEM_PDF_CATALOG_STATUS == 'True' && basename($_SERVER['PHP_SELF']) == 'pdf_catalog.php'
 *
 * @features
 * - Tab-Navigation mit LocalStorage-Persistierung (1 Stunde)
 * - Punkt <-> Millimeter Rechner für Schriftgrößen (nur Config-Seite)
 * - Modal-Fenster für Schriftgrößen-Rechner (nur Font-Upload-Seite)
 * - PDF-Datei-Löschfunktion mit Bestätigung
 * - Fancybox-Integration für Bildvorschau
 * - Auto-Submit für Konfigurations-Buttons
 * - Null-Prüfungen für optionale Elemente (verhindert Console-Errors)
 *
 * @javascript_functions
 * - activateTab(tabId): Aktiviert einen bestimmten Tab
 * - ptToMm(pt): Konvertiert Punkt in Millimeter (Faktor: 0.3528)
 * - mmToPt(mm): Konvertiert Millimeter in Punkt (Faktor: 2.8346)
 * - deletePdf(filename): Zeigt Bestätigungsdialog und löscht PDF
 *
 * @dependencies
 * - jQuery (für Fancybox)
 * - Fancybox 3.x (für Bildvorschau)
 * - LocalStorage API (für Tab-Persistierung)
 * - DOM API (querySelector, addEventListener)
 *
 * @storage
 * - localStorage['pdfCatalogActiveTab']: Speichert aktiven Tab + Timestamp (1h TTL)
 *
 * @example
 * // Tab wechseln
 * activateTab('#tab-design');
 * 
 * // Schriftgröße konvertieren
 * const mm = ptToMm(12); // 12pt → 4.23mm
 * const pt = mmToPt(5);  // 5mm → 14.17pt
 * 
 * // PDF löschen (mit Bestätigung)
 * deletePdf('catalog_2025_11.pdf');
 *
 * @changelog
 * - 2025-10-20: Initial release (v1.0.0)
 *               - Tab-Navigation mit LocalStorage
 *               - PT/MM-Rechner implementiert
 *               - Modal-Fenster für Rechner
 *               - PDF-Löschfunktion
 * - 2025-11-27: Documentation update (v1.0.1) (benax)
 *               - Standard DocBlock hinzugefügt
 *               - JavaScript-Funktionen dokumentiert
 *               - Feature-Übersicht ergänzt
 * - 2025-11-28: Bug fixes (v1.0.2) (benax)
 *               - Null-Prüfungen für PT/MM-Rechner Elemente (inputPt, inputMm, resultOutput)
 *               - Null-Prüfungen für Modal-Elemente (modal, btn, span)
 *               - Verhindert "addEventListener on null" Console-Errors
 *               - Code nur ausführen wenn Elemente auf der Seite existieren
 *
 * @bugfixes
 * - Uncaught TypeError: can't access property "addEventListener", inputPt is null
 * - Uncaught TypeError: can't access property "addEventListener", btn is null
 *
 * @todo ESLint-Konformität herstellen
 * @todo TypeScript-Definitionen hinzufügen
 * @todo Unit-Tests für Konvertierungsfunktionen
 * @todo Error-Handling für LocalStorage-Fehler
 * @todo Accessibility (ARIA-Labels) für Modals
 *
 * --------------------------------------------------------------
 * $Id: admin/includes/extra/javascript/pdf_catalog.php 16360 2025-11-28 09:40:00Z benax $
 * modified eCommerce Shopsoftware
 * http://www.modified-shop.org
 *
 * Copyright (c) 2009 - 2013 [www.modified-shop.org]
 * --------------------------------------------------------------
 * Released under the GNU General Public License
 * --------------------------------------------------------------
 */

defined('_VALID_XTC') or die('Direct Access to this location is not allowed.');

 if (defined('MODULE_SYSTEM_PDF_CATALOG_STATUS') && MODULE_SYSTEM_PDF_CATALOG_STATUS == 'True' && basename($_SERVER['PHP_SELF']) == 'pdf_catalog.php') {
?>
<script>
"use strict";
document.addEventListener('DOMContentLoaded', function () {
  const tabs = document.querySelectorAll('.tabs .tab-nav a');
  const contents = document.querySelectorAll('.tabs .tab-content > div');

  const STORAGE_KEY = 'pdfCatalogActiveTab';
  const EXPIRATION_MS = 1000 * 60 * 60; // 1 Stunde

  // Funktion zum Aktivieren eines Tabs
  function activateTab(tabId) {
    // Navigation
    tabs.forEach(t => t.classList.remove('active'));
    const activeTab = document.querySelector(`.tabs .tab-nav a[href="${tabId}"]`);
    if (activeTab) activeTab.classList.add('active');

    // Inhalte
    contents.forEach(c => c.classList.remove('active'));
    const target = document.querySelector(tabId);
    if (target) target.classList.add('active');
  }

  // Klick-Handler
  tabs.forEach(tab => {
    tab.addEventListener('click', function (e) {
      e.preventDefault();
      const tabId = this.getAttribute('href');
      activateTab(tabId);

      // Tab + Timestamp speichern
      const data = {
        tabId: tabId,
        timestamp: Date.now()
      };
      localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
    });
  });

  // Letzten Tab beim Laden wiederherstellen (nur wenn noch gültig)
  const urlParams = new URLSearchParams(window.location.search);
  const tabParam = urlParams.get('tab');
  
  if (tabParam) {
    // URL-Parameter hat Priorität
    activateTab('#tab-' + tabParam);
  } else {
    // Sonst: LocalStorage prüfen
    const stored = localStorage.getItem(STORAGE_KEY);
    if (stored) {
      try {
        const data = JSON.parse(stored);
        if (Date.now() - data.timestamp < EXPIRATION_MS) {
          // noch gültig
          activateTab(data.tabId);
        } else {
          // abgelaufen -> löschen und ersten Tab aktivieren
          localStorage.removeItem(STORAGE_KEY);
          if (tabs.length > 0) {
            activateTab(tabs[0].getAttribute('href'));
          }
        }
      } catch (e) {
        // abgelaufen -> löschen und ersten Tab aktivieren
        localStorage.removeItem(STORAGE_KEY);
        if (tabs.length > 0) {
          activateTab(tabs[0].getAttribute('href'));
        }
      }
    } else if (tabs.length > 0) {
      // falls JSON ungültig -> reset
      activateTab(tabs[0].getAttribute('href'));
    }
  }


// PT <-> mm Rechner (nur auf Config-Seite verfügbar)
    const inputPt = document.getElementById('input_pt');
    const inputMm = document.getElementById('input_mm');
    const resultOutput = document.getElementById('result_output');

    // Nur ausführen, wenn die Elemente existieren (Config-Seite)
    if (inputPt && inputMm && resultOutput) {
        // Konstanten
        const FACTOR_PT_TO_MM = 0.3528;
        const FACTOR_MM_TO_PT = 2.8346;

        /**
         * Rechnet Punkt in Millimeter um
         * @param {number} pt - Wert in Punkt
         */
        function ptToMm(pt) {
            if (isNaN(pt) || pt === 0) return 0;
            return pt * FACTOR_PT_TO_MM;
        }

        /**
         * Rechnet Millimeter in Punkt um
         * @param {number} mm - Wert in Millimeter
         */
        function mmToPt(mm) {
            if (isNaN(mm) || mm === 0) return 0;
            return mm * FACTOR_MM_TO_PT;
        }

        // Event-Handler für die Eingabe in Pt-Feld
        inputPt.addEventListener('input', function() {
        const ptValue = parseFloat(this.value);
        if (!isNaN(ptValue)) {
            const mmValue = ptToMm(ptValue);
            // Das andere Feld aktualisieren
            inputMm.value = mmValue.toFixed(2);
            // Ergebnisbereich aktualisieren
            resultOutput.textContent = `${ptValue.toFixed(2)} pt / ${mmValue.toFixed(2)} mm`;
        } else {
            // Bei leerem Feld alles zurücksetzen
            inputMm.value = '';
            resultOutput.textContent = '0.00 pt / 0.00 mm';
        }
    });

    // Event-Handler für die Eingabe in Mm-Feld
    inputMm.addEventListener('input', function() {
        const mmValue = parseFloat(this.value);
        if (!isNaN(mmValue)) {
            const ptValue = mmToPt(mmValue);
            // Das andere Feld aktualisieren
            inputPt.value = ptValue.toFixed(2);
            // Ergebnisbereich aktualisieren
            resultOutput.textContent = `${ptValue.toFixed(2)} pt / ${mmValue.toFixed(2)} mm`;
        } else {
            // Bei leerem Feld alles zurücksetzen
            inputPt.value = '';
            resultOutput.textContent = '0.00 pt / 0.00 mm';
        }
    });
    } // Ende der PT <-> mm Rechner Initialisierung

    // Modal-Element (nur auf Font-Upload-Seite verfügbar)
    const modal = document.getElementById("pdfModal");
    const btn   = document.getElementById("openModalBtn");
    const span  = document.getElementsByClassName("close")[0];

    // Nur ausführen, wenn Modal-Elemente existieren
    if (modal && btn && span) {
        // 2. Event-Listener für den Button zum Öffnen hinzufügen
        btn.addEventListener("click", function(event) {
          event.preventDefault();
          modal.style.display = "block";
        });

        // 3. Event-Listener für den Schließen-Button (X) hinzufügen
        span.addEventListener("click", function(event) {
          event.preventDefault();
          modal.style.display = "none";
        });

        // 4. Schließen, wenn der Benutzer außerhalb des Modals klickt
        window.addEventListener("click", function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        });
    } // Ende der Modal-Initialisierung

    /*
    * Alternativ könntest du im CSS eine Klasse 'show-modal' definieren
    * und diese Klasse im JavaScript hinzufügen/entfernen (empfohlen für bessere Wartbarkeit):
    * 
    * Beispiel:
    * Im CSS:
    *  .modal.show { display: block; }
    * Im JS:
    *  btn.onclick = function() { modal.classList.add("show"); }
    *  span.onclick = function() { modal.classList.remove("show"); }
    *  window.onclick = function(event) { if (event.target == modal) { modal.classList.remove("show"); } }
    */

    /*
    * Formular-Validierung für Bild-Uploads
    * Ziel: Sicherstellen, dass nur gültige Bilddateien hochgeladen werden können.
    */
    const form = document.getElementById('configForm');
    
    const allowedImageTypes = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'
    ];

    // **INIT-Funktion**: Sucht alle File-Inputs und initialisiert sie
    function initFileInputs() {
        // Wählt ALLE File-Inputs, die wir validieren wollen
        const fileInputs = document.querySelectorAll('.fileInput:not(.excludeValidation)');

        fileInputs.forEach(fileInput => {
            // Füge den Event-Listener für jede Datei-Auswahl hinzu
            fileInput.addEventListener('change', function() {
                handleFileInputChange(this);
            });
            
            // Führe die Initialisierung sofort aus, falls das Feld schon Daten enthält
            handleFileInputChange(fileInput);
        });
    }

    // **HAUPT-Funktion**: Behandelt Änderungen im File-Input
    function handleFileInputChange(fileInput) {
        // 1. Die Basis-ID extrahieren: "product" aus "product_bgimage"
        // Wir gehen davon aus, dass die ID-Struktur IMMER "xxx_bgimage" ist
        const fileId = fileInput.id;
        const prefix = fileId.replace('_bgimage', ''); 
        
        // 2. Das zugehörige Textfeld finden (finput_xxx_bgimage)
        const visibleInput = document.getElementById(`finput_${prefix}_bgimage`);

        // Prüfe, ob das zugehörige Textfeld existiert
        if (!visibleInput) {
            console.error(`Fehler: Zugehöriges Textfeld 'finput_${prefix}_bgimage' nicht gefunden.`);
            return;
        }

        let isFileValid = true;

        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            
            // a) Dateinamen im Textfeld anzeigen
            visibleInput.value = file.name;

            // b) Validierung durchführen
            if (!allowedImageTypes.includes(file.type)) {
                isFileValid = false;
            }
        } else {
            // Wenn keine Datei ausgewählt ist, zeige den Platzhalter und behandle als gültig
            visibleInput.value = visibleInput.placeholder;
            isFileValid = true; // Oder false, je nachdem ob das Feld optional ist
        }

        // 3. Klassen zuweisen/entfernen
        if (isFileValid) {
            visibleInput.classList.remove('is-invalid');
        } else {
            visibleInput.classList.add('is-invalid');
            // Stelle sicher, dass die unsichtbare Klasse entfernt wird, falls sie fälschlicherweise gesetzt wurde
            fileInput.classList.remove('is-invalid'); 
        }
    }
    
    // **Validierung beim Formular-Submit**
    if (form) {
      form.addEventListener('submit', function(event) {
        // Wählt ALLE File-Inputs erneut, um den letzten Zustand zu prüfen
        const fileInputs = document.querySelectorAll('.fileInput:not(.excludeValidation)');
        let formIsValid = true;
        
        fileInputs.forEach(input => {
            // Führen Sie die Validierung für JEDES Feld aus, um den Zustand zu aktualisieren
            handleFileInputChange(input); 

            const fileId = input.id;
            const prefix = fileId.replace('_bgimage', '');
            const visibleInput = document.getElementById(`finput_${prefix}_bgimage`);

            if (visibleInput && visibleInput.classList.contains('is-invalid')) {
                formIsValid = false;
            }
        });

        if (!formIsValid) {
              event.preventDefault();
              alert('Bitte korrigieren Sie die ungültigen Bilddateien, bevor Sie das Formular absenden.');
        }
      });
    }

    // Starte die Initialisierung, wenn die Seite geladen ist
    initFileInputs(); 
});

$(document).ready(function() {
  $(".fixed_messageStack").slideDown("slow", function() {
    setTimeout(function() { $(".fixed_messageStack").slideUp("slow"); }, 10000); 
  });

  // Fancybox initialisieren
  Fancybox.bind("[data-fancybox]", {
    // Your custom options
  });

  // Globale Zustandsvariablen, die außerhalb der Schleifen definiert werden
  let elementsChangedCount = 0;
  let allElementsUnchanged = true; // Setzen wir am Ende der Funktion auf true/false

  const specificClassesToMonitor = [
      'customer_group_id', 
      'language_id', 
      'currencies_code', 
      'category_id'
  ];
  
  // Speichert den ursprünglichen Wert jedes Feldes und seinen aktuellen Status
  const fieldStatuses = {};

  // --- INITIALISIERUNG DER ZUSTÄNDE ---
  
  $('.SumoSelect').each(function() {
      
      const $sumoSelectDiv = $(this);
      let specificClass = null;
      
      // Finde die spezifische Klasse
      for (const monitorClass of specificClassesToMonitor) {
          if ($sumoSelectDiv.hasClass(monitorClass)) {
              specificClass = monitorClass;
              break; 
          }
      }

      if (!specificClass) {
            return true; // Überspringen
      }

      const $customDropdown = $sumoSelectDiv.find('.options'); 
      const $originalSelect = $('select[name="'+ specificClass+'"]');
      
      if ($originalSelect.length === 0) {
            return true; 
      }

      const originalSelectedValue = $originalSelect.find('option:selected').val();
      
      // Initialisiere den Status für dieses Feld
      fieldStatuses[specificClass] = {
          originalValue: originalSelectedValue,
          isChanged: false // Startet immer mit 'false'
      };

      // --- CLICK-HANDLER FÜR ÄNDERUNGEN ---
      $customDropdown.find('li').on('click', function() {
          
          // 1. Neuer Wert aus dem geklickten <li>
          const newlySelectedValue = $(this).data('val').toString(); 
          
          // 2. Zustand des Feldes aktualisieren
          const isFieldNowChanged = newlySelectedValue !== fieldStatuses[specificClass].originalValue;

          // 3. Überprüfen, ob sich der Änderungs-Status dieses Feldes geändert hat (von geändert zu unverändert oder umgekehrt)
          if (isFieldNowChanged !== fieldStatuses[specificClass].isChanged) {
              
              fieldStatuses[specificClass].isChanged = isFieldNowChanged;

              // 4. Den globalen Zähler und Status neu bewerten
              updateGlobalStatus();
          }

          // Optional: SumoSelect-Markierung
          $customDropdown.find('li').removeClass('selected');
          $(this).addClass('selected');
      });
  });

  // --- HILFSFUNKTION ZUR NEUBEWERTUNG DES GLOBALEN ZUSTANDS ---

  function updateGlobalStatus() {
    // Zähler zurücksetzen
    let count = 0;
    
    // Alle gespeicherten Felder prüfen
    for (const key in fieldStatuses) {
      if (fieldStatuses[key].isChanged) {
          count++;
      }
    }
    
    // --- HILFSFUNKTION ZUR NEUBEWERTUNG DES GLOBALEN ZUSTANDS ---
    elementsChangedCount = count;
    // Wenn der Zähler > 0 ist, ist allElementsUnchanged false
    allElementsUnchanged = (count === 0);

    // --- AUSGABE DES ERGEBNISSES ---
    //console.log("-----------------------------------------");
    //console.log(`Anzahl geänderter Elemente: ${elementsChangedCount}`);
    //console.log(`Status allElementsUnchanged: ${allElementsUnchanged}`); 
    //console.log("-----------------------------------------");
    
    // Die IDs der Buttons zur besseren Lesbarkeit
    const $generateButton = $("button#pdf_generate");     // Sichtbar, wenn UNVERÄNDERT (allElementsUnchanged: true)
    const $saveButton     = $("button#pdf_save_config");  // Sichtbar, wenn GEÄNDERT (allElementsUnchanged: false)

    if (allElementsUnchanged === true) {
      // Die IDs der Buttons zur besseren Lesbarkeit
      
      // Prüfe nur, ob der ZUSTAND geändert werden muss, um unnötige Animationen zu vermeiden
      if ($generateButton.is(':hidden')) { 
        // ZIEL: generateButton SICHTBAR, saveButton UNSICHTBAR
        // Prüfe nur, ob der ZUSTAND geändert werden muss, um unnötige Animationen zu vermeiden
        $saveButton.fadeOut(400, function() {
          $generateButton.fadeIn(400);
        });
      }        
    } else { // allElementsUnchanged === false
      // ZIEL: saveButton SICHTBAR, generateButton UNSICHTBAR
      
      // Prüfe nur, ob der ZUSTAND geändert werden muss
      if ($saveButton.is(':hidden')) { 
        // ZIEL: saveButton SICHTBAR, generateButton UNSICHTBAR
        // Prüfe nur, ob der ZUSTAND geändert werden muss
        $generateButton.fadeOut(400, function() {
          $saveButton.fadeIn(400);
        });
      }
    }
  }    
  // Initialen Status setzen und anzeigen (sollte 0 und true sein)
  updateGlobalStatus();
});

function deletePdf(filename) {
  // 1. Bestätigungsaufforderung
  if (!confirm('Sicher, dass Sie die Datei "' + filename + '" löschen wollen?')) {
      return; // Abbruch durch Benutzer
  }
  // 2. Den Dateinamen in das versteckte Feld eintragen
  document.getElementById('delete-file-input').value = filename;
  // 3. Das Formular abschicken (per POST)
  document.getElementById('delete-form').submit();
}
</script>
<?php
 }
?>