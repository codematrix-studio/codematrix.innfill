<?php

use Bitrix\Main\Loader;
use Wbs24\Dadataapi\Curl;
use Wbs24\Dadataapi\JsonResponse;
use Wbs24\Dadataapi\Lang;
use Wbs24\Dadataapi\LookupEndpoint;
use Wbs24\Dadataapi\SessionRateLimiter;

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

if (!Loader::includeModule('wbs24.dadataapi')) {
    $result = ['status' => 503, 'data' => ['error' => 'Module is unavailable']];
} else {
    $endpoint = new LookupEndpoint(new Curl(), new Lang(), new SessionRateLimiter());
    $result = $endpoint->handleInn(
        $_SERVER['REQUEST_METHOD'] ?? '',
        $_POST,
        check_bitrix_sessid()
    );
}

JsonResponse::send($result);

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_after.php');
