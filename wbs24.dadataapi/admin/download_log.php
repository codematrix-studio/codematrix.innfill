<?php

use Bitrix\Main\Loader;
use Wbs24\Dadataapi\SafeLogger\Downloader;
use Wbs24\Dadataapi\SafeLogger\Logger;

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_before.php');

global $APPLICATION, $USER;

if (!$USER->IsAdmin()) {
    $APPLICATION->AuthForm('Access denied');
}

if (!Loader::includeModule('wbs24.dadataapi')) {
    $APPLICATION->AuthForm('Module is unavailable');
}

$type = isset($_GET['type']) && is_string($_GET['type']) ? $_GET['type'] : 'exception';
$part = isset($_GET['part']) && is_string($_GET['part']) ? $_GET['part'] : 'current';
$downloader = new Downloader(new Logger('wbs24.dadataapi'));

if ($downloader->send($type, $part)) {
    die();
}

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_after.php');

echo 'Diagnostic log is unavailable.';

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/epilog_admin.php');
