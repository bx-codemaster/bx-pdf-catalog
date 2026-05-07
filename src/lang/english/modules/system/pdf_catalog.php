<?php
/**
 * PDF Catalog System Module Language File (English)
 *
 * English language constants for the BX PDF Catalog system module.
 * Contains module description, configuration texts and MessageStack feedback
 * for the Deep Uninstall functionality.
 *
 * @package    modified
 * @subpackage lang/english/modules/system
 * @category   Language File
 * @author     BX Development Team
 * @copyright  Copyright (c) 2025, BX Development
 * @license    GNU General Public License v2.0
 * @link       https://www.modified-shop.org
 * @version    1.0.2
 * @since      2025-09-13
 *
 * @constants
 * - MODULE_SYSTEM_PDF_CATALOG_TITLE: Module name
 * - MODULE_SYSTEM_PDF_CATALOG_DESCRIPTION: HTML description with Deep Uninstall button
 * - MODULE_SYSTEM_PDF_CATALOG_STATUS_TITLE/DESC: Enable/disable module
 * - MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER_TITLE/DESC: Sort order in admin
 * - MODULE_SYSTEM_PDF_CATALOG_DEBUG_TITLE/DESC: Debug mode
 * - MODULE_SYSTEM_PDF_CATALOG_CONFIG_ID_TITLE/DESC: Configuration group ID
 * - MODULE_SYSTEM_PDF_CATALOG_FILES_DELETED: MessageStack success (files deleted)
 * - MODULE_SYSTEM_PDF_CATALOG_DIRS_DELETED: MessageStack success (directories deleted)
 * - MODULE_SYSTEM_PDF_CATALOG_FILES_FAILED: MessageStack error (deletion failed)
 * - MODULE_SYSTEM_PDF_CATALOG_SUCCESSFULLY_REMOVED: MessageStack success (completely removed)
 * - MODULE_SYSTEM_PDF_CATALOG_BACKUP_CREATED: MessageStack info (backup created)
 * - MODULE_SYSTEM_PDF_CATALOG_REMOVAL_INCOMPLETE: MessageStack warning (partially removed)
 *
 * @changelog
 * - 2025-09-13: Initial release (v1.0.0)
 * - 2025-11-28: Deep Uninstall feature added (v1.0.2)
 *               - Warning notice with yellow box
 *               - Deep Uninstall button with confirmLink()
 *               - MessageStack constants for custom() method
 */

/* -----------------------------------------------------------------------------------------
   $Id: pdf_catalog.php 2025-09-13 $

   Language file English — PDF Catalog Module
   ---------------------------------------------------------------------------------------*/

define('MODULE_SYSTEM_PDF_CATALOG_TITLE', 'BX PDF Catalog');

$description = '
<details class="bxac-card">
  <summary class="bxac-summary" style="list-style: none;">
    <span class="bxac-arrow">▸</span>
    <span class="bxac-title">' . xtc_image(DIR_WS_ICONS.'heading/bx_pdf_catalog.png', 'BX PDF Catalog', '', '', 'style="max-height: 32px; vertical-align: middle; margin-right: 8px;"') . 'BX PDF Catalog</span>
  </summary>
  <div class="bxac-body">
    <h3 style="margin-top: 0;">Generates PDF product catalogues with TCPDF</h3>
    <p>Configuration and catalog generation are available in the admin menu under<br><b>Tools → BX PDF Catalog</b>.</p>
    <div style="background-color:#fff3cd; border:1px solid #ffc107; border-radius:4px; padding:12px; margin:10px 0;">
      <h4>⚠️ Complete Uninstallation (Deep Uninstall)</h4>
      <p style="color:#856404; font-size:12px;"><u>All</u> module files will be permanently deleted:</p>
      <ul style="color:#856404; font-size:12px;">
        <li>💣 Admin files</li>
        <li>💣 Language files</li>
        <li>💣 Templates</li>
        <li>💣 Generated PDFs</li>
        <li>💣 TCPDF library</li>
        <li>💣 PDF.js Viewer</li>
      </ul>
      <p style="color:#856404; font-size:12px;">A backup of the generated files will be automatically created under <code>backups/pdf_catalog_[Date]/</code>.</p>
    </div>';

if(!defined('MODULE_SYSTEM_PDF_CATALOG_STATUS') || MODULE_SYSTEM_PDF_CATALOG_STATUS == 'False') {
  $description .= '<p><a class="button btnbox but_red" style="width: auto; text-align:center;" onclick="return confirmLink(\'Permanently delete all module files?\', \'\' ,this);" href="'.xtc_href_link(FILENAME_MODULE_EXPORT, 'set=system&module=pdf_catalog&action=custom').'">🗑️ Complete Uninstallation (Deep Uninstall)</a></p>';
}
$description .= '</div></details>';

define('MODULE_SYSTEM_PDF_CATALOG_DESCRIPTION', $description);
define('MODULE_SYSTEM_PDF_CATALOG_STATUS_TITLE', 'Enable module');
define('MODULE_SYSTEM_PDF_CATALOG_STATUS_DESC', 'Do you want to enable the module?');

define('MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER_TITLE', 'Sort order');
define('MODULE_SYSTEM_PDF_CATALOG_SORT_ORDER_DESC', 'Display order in the admin.');

define('MODULE_SYSTEM_PDF_CATALOG_DEBUG_TITLE', 'Debug');
define('MODULE_SYSTEM_PDF_CATALOG_DEBUG_DESC', 'Enable Debug.');

define('MODULE_SYSTEM_PDF_CATALOG_CONFIG_ID_TITLE', 'Configuration Id');
define('MODULE_SYSTEM_PDF_CATALOG_CONFIG_ID_DESC', 'Automatically generated configuration Id');

// MessageStack Feedback (for custom() method)
define('MODULE_SYSTEM_PDF_CATALOG_FILES_DELETED', 'Files successfully deleted');
define('MODULE_SYSTEM_PDF_CATALOG_DIRS_DELETED', 'Directories deleted:');
define('MODULE_SYSTEM_PDF_CATALOG_FILES_FAILED', 'Failed to delete:');
define('MODULE_SYSTEM_PDF_CATALOG_SUCCESSFULLY_REMOVED', 'BX PDF Catalog completely removed.');
define('MODULE_SYSTEM_PDF_CATALOG_BACKUP_CREATED', 'Backup created at:');
define('MODULE_SYSTEM_PDF_CATALOG_REMOVAL_INCOMPLETE', 'Uninstallation incomplete. Some files could not be deleted.');
