<?php
use Bitrix\Main\Loader;

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    die('Forbidden');
}

$moduleId = basename(dirname(__DIR__, 1));

define('NOT_CHECK_PERMISSIONS', true);
define('NO_AGENT_CHECK', true);
$GLOBALS['DBType'] = 'mysql';
$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../../..');
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/' . $moduleId . '/vendor/autoload.php');

Loader::includeModule($moduleId);

require_once('BitrixTestCase.php');
