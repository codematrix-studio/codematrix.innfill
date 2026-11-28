<?php

namespace Core\Service\Api;

use Bitrix\Main\Web\HttpClient;
use Exception;

class Client
{
    const HTTP_API_SERVER = "https://service.api.bus.skyweb24.ru/api";

    protected $httpClient;
    protected $bitrixLicenseKey;
    protected $moduleCode;
    protected $domain;

    public function __construct(HttpClient $httpClient, string $bitrixLicenseKey, string $moduleCode, string $domain) {
        $this->httpClient = $httpClient;
        $this->bitrixLicenseKey = $bitrixLicenseKey;
        $this->moduleCode = $moduleCode;
        $this->domain = $domain;
    }


    /**
     * @throws Exception
     */
    public function install(): bool
    {
        $json = $this->httpClient->post(self::HTTP_API_SERVER . "/client/install/", \Bitrix\Main\Web\Json::encode([
            "key" => $this->bitrixLicenseKey,
            "module_code" => $this->moduleCode,
            "site" => $this->domain
        ]));

        return $this->checkResponseStatus(ResponseFactory::build($json))->status;
    }


    /**
     * @throws Exception
     */
    public function checkResponseStatus(DtoResponse $dtoResponse): DtoResponse
    {
        if(!$dtoResponse->status) {
            throw new Exception($dtoResponse->message);
        }

        return $dtoResponse;
    }

}