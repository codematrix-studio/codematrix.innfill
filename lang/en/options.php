<?php

declare(strict_types=1);

$MESS['CODEMATRIX_INNFILL_TAB_SETTINGS_TITLE'] = 'DaData company details autofill settings';
$MESS['CODEMATRIX_INNFILL_OPT_ENABLED'] = 'Enable autofill for the selected site';
$MESS['CODEMATRIX_INNFILL_OPT_API_KEY'] = 'DaData API key';
$MESS['CODEMATRIX_INNFILL_API_KEY_SAVED'] = 'The key is saved. Leave this field empty to keep it unchanged';
$MESS['CODEMATRIX_INNFILL_API_KEY_EMPTY'] = 'Enter your DaData API key';
$MESS['CODEMATRIX_INNFILL_API_KEY_HINT'] = 'Select a site above, paste the API key into this field, enable autofill, and save the settings. The key is stored separately for each site. Leaving this field empty keeps the saved key unchanged.';
$MESS['CODEMATRIX_INNFILL_CLEAR_API_KEY'] = 'Remove the key for this site (do not use the shared key)';
$MESS['CODEMATRIX_INNFILL_DADATA_HINT'] = 'To get a key, <a href="https://dadata.ru/" target="_blank" rel="noopener noreferrer">create a DaData account</a> and confirm your email address. DaData then generates an API key automatically. Copy the API key from your <a href="https://dadata.ru/profile/" target="_blank" rel="noopener noreferrer">DaData account</a>. Do not use the Secret key. See the <a href="https://support.dadata.ru/knowledge-bases/4/articles/2155-kak-poluchit-api-klyuch" target="_blank" rel="noopener noreferrer">official instructions for getting an API key</a>.';
$MESS['CODEMATRIX_INNFILL_SETTINGS_INTRO'] = 'Settings are configured separately for each site and payer type. Company details are mapped using order property IDs.';
$MESS['CODEMATRIX_INNFILL_SITE_SETTINGS'] = 'Site selection';
$MESS['CODEMATRIX_INNFILL_API_SETTINGS'] = 'Autofill settings';
$MESS['CODEMATRIX_INNFILL_ORDER_SETTINGS'] = 'Order settings';
$MESS['CODEMATRIX_INNFILL_MAPPING_SETTINGS'] = 'Map company details to order fields';
$MESS['CODEMATRIX_INNFILL_SITE'] = 'Site';
$MESS['CODEMATRIX_INNFILL_PERSON_TYPE'] = 'Payer type';
$MESS['CODEMATRIX_INNFILL_PROPERTY_NOT_SELECTED'] = 'Not selected';
$MESS['CODEMATRIX_INNFILL_SAVE_MAPPING'] = 'Save mapping';
$MESS['CODEMATRIX_INNFILL_SITE_SAVED'] = 'Site settings have been saved.';
$MESS['CODEMATRIX_INNFILL_MAPPING_SAVED'] = 'Order property mapping has been saved.';
$MESS['CODEMATRIX_INNFILL_ERROR'] = 'Failed to save settings';
$MESS['CODEMATRIX_INNFILL_NO_SITES'] = 'There are no active sites in the system.';
$MESS['CODEMATRIX_INNFILL_NO_PERSON_TYPES'] = 'No active payer types are configured for the selected site.';
$MESS['CODEMATRIX_INNFILL_MODULE_NOT_INSTALLED'] = 'The module is not installed.';
$MESS['CODEMATRIX_INNFILL_SALE_MODULE_REQUIRED'] = 'The Sale module must be installed to configure and use this module.';

$MESS['CODEMATRIX_INNFILL_SETTINGS_CLASS_NOT_FOUND'] = 'The module settings class could not be loaded. Make sure the file lib/Settings.php exists.';
$MESS['CODEMATRIX_INNFILL_SITE_UNAVAILABLE'] = 'The selected site is unavailable. Refresh the page and try again.';
$MESS['CODEMATRIX_INNFILL_PERSON_TYPE_UNAVAILABLE'] = 'The selected payer type is not available for this site. Refresh the page and try again.';
$MESS['CODEMATRIX_INNFILL_ORDER_PATHS'] = 'Checkout page paths';
$MESS['CODEMATRIX_INNFILL_ORDER_PATHS_HINT'] = 'Enter one path per line, for example /personal/order/make and /order. Each path must start with /. Query parameters, wildcards, and fragments are not supported. An empty list disables script loading on checkout pages.';
$MESS['CODEMATRIX_INNFILL_MAPPING_HINT'] = 'Set the mapping manually if you want to control how company details are populated. If a field is not configured, the module will try to find a matching property automatically in the public checkout form.';

$MESS['CODEMATRIX_INNFILL_FIELD_INN'] = 'Taxpayer identification number (INN)';
$MESS['CODEMATRIX_INNFILL_FIELD_NAME'] = 'Company name';
$MESS['CODEMATRIX_INNFILL_FIELD_KPP'] = 'Tax registration reason code (KPP)';
$MESS['CODEMATRIX_INNFILL_FIELD_OGRN'] = 'Primary state registration number (OGRN)';
$MESS['CODEMATRIX_INNFILL_FIELD_ADDRESS'] = 'Registered legal address';
