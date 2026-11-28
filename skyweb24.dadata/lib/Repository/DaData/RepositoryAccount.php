<?php

namespace Skyweb24\DaData\Repository\DaData;

use Skyweb24\DaData\DTO\DtoDaDataBalance;
use Skyweb24\DaData\DTO\DtoDaDataStats;

class RepositoryAccount extends RepositoryAbstract
{
    //API: статистика использования «Дадаты»
    public function getStats(): DtoDaDataStats|array
    {
        $url = "https://dadata.ru/api/v2/stat/daily";
        $response = $this->get($url);
        if($response['code'] === 200) {
            return new DtoDaDataStats(
                $response['data']['services']['clean'] ?? 0,
                $response['data']['remaining']['clean'] ?? 0,
                $response['data']['services']['company'] ?? 0,
                $response['data']['remaining']['company'] ?? 0,
                $response['data']['services']['company_similar'] ?? 0,
                $response['data']['remaining']['company_similar'] ?? 0,
                $response['data']['services']['merging'] ?? 0,
                $response['data']['remaining']['merging'] ?? 0,
                $response['data']['services']['suggestions'] ?? 0,
                $response['data']['remaining']['suggestions'] ?? 0,
            );
        }
        return [];
    }

    //API: баланс пользователя «Дадаты»
    public function getBalance(): DtoDaDataBalance|null
    {
        $url = "https://dadata.ru/api/v2/profile/balance";
        $response = $this->get($url);
        if($response['code'] === 200) {
            return new DtoDaDataBalance($response['data']['balance']);
        }
        return null;
    }
}