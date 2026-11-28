<?php

namespace Skyweb24\DaData\Core\Service\Api;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\Web\Json;
class ResponseFactory
{
    /**
     * @throws ArgumentException;
     */
    public static function build(string $json) : DtoResponse
    {
        $object = Json::decode($json);
        return new DtoResponse($object['success'], $object['result'], $object['code'] ?? 200, $object['message']);
    }
}
