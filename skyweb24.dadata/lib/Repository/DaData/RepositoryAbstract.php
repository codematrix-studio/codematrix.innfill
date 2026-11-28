<?php

namespace Skyweb24\DaData\Repository\DaData;

use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;

class RepositoryAbstract
{
    private string $token;
    private string $secret;
    private HttpClient|null $handle;

    public function __construct($token, $secret)
    {
        $this->token = $token;
        $this->secret = $secret;
    }

    public function init(): void
    {
        $this->handle = new HttpClient();
        $this->handle->setHeader("Content-Type", 'application/json');
        $this->handle->setHeader("Accept", 'application/json');
        $this->handle->setHeader("Authorization", 'Token '.$this->token);
        $this->handle->setHeader("X-Secret", $this->secret);
        $this->handle->setTimeout(3);
        $this->handle->setStreamTimeout(3);
    }

    public function close(): void
    {
        $this->handle = null;
    }

    protected final function get($url): array
    {
        $this->handle->get($url);
        return [
            'code' => $this->handle->getStatus(),
            'data' => Json::decode($this->handle->getResult()),
            'error' => $this->handle->getError()
        ];
    }

    protected final function post($url, $fields): array
    {
        $this->handle->post($url, Json::encode($fields));
        return [
            'code' => $this->handle->getStatus(),
            'data' => Json::decode($this->handle->getResult()),
            'error' => $this->handle->getError()
        ];
    }
}