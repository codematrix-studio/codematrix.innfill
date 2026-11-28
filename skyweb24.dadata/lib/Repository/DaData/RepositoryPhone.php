<?php

namespace Skyweb24\DaData\Repository\DaData;

use Skyweb24\DaData\DTO\DtoDaDataError;
use Skyweb24\DaData\DTO\DtoDaDataPhoneClean;
use Skyweb24\DaData\Service\ServiceDaDataResponse;

class RepositoryPhone extends RepositoryAbstract
{
    /*
     * API: стандартизация телефонов
     * @param array $params
     * @return array[DtoDaDataPhoneClean]|DtoDaDataError
     */
    public function clean(array $params): array|DtoDaDataError
    {
        $url = "https://cleaner.dadata.ru/api/v1/clean/phone";
        $response = $this->post($url, [$params['query']]);

        if($response['code'] == 200) {
            $result[] = new DtoDaDataPhoneClean(
                $response['data'][0]['source'],
                $response['data'][0]['type'],
                $response['data'][0]['phone'],
                $response['data'][0]['country_code'],
                $response['data'][0]['city_code'],
                $response['data'][0]['number'],
                $response['data'][0]['extension'],
                $response['data'][0]['provider'],
                $response['data'][0]['country'],
                $response['data'][0]['region'],
                $response['data'][0]['city'],
                $response['data'][0]['timezone'],
                $response['data'][0]['qc_conflict'],
                $response['data'][0]['qc'],
            );
            return $result ?? [];
        }
        else return (new ServiceDaDataResponse())->processError($response['code']);
    }
}