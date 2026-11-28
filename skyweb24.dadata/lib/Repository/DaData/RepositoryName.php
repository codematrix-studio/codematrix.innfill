<?php

namespace Skyweb24\DaData\Repository\DaData;

use Skyweb24\DaData\DTO\DtoDaDataError;
use Skyweb24\DaData\DTO\DtoDaDataNameClean;
use Skyweb24\DaData\DTO\DtoDaDataNameSuggest;
use Skyweb24\DaData\Service\ServiceDaDataResponse;

class RepositoryName extends RepositoryAbstract
{
    /**
     * API: подсказки по ФИО
     * @param array $params
     * @return array[DtoDaDataNameSuggest] | DtoDaDataError
     */
    public function suggest(array $params): array|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/fio";
        $response = $this->post($url, $params);
        if ($response['code'] === 200) {
            foreach ($response['data']['suggestions'] as $suggestion) {
                $result[] = new DtoDaDataNameSuggest(
                    $suggestion['value'],
                    $suggestion['unrestricted_value'],
                    $suggestion['data']['surname'],
                    $suggestion['data']['name'],
                    $suggestion['data']['patronymic'],
                    $suggestion['data']['gender'],
                    $suggestion['data']['qc'],
                );
            }
            return $result ?? [];
        } else {
            return (new ServiceDaDataResponse())->processError($response['code']);
        }
    }

    /**
     * API: стандартизация ФИО
     * @param array $params
     * @return array[DtoDadataNameClean] | DtoDaDataError
     */
    //API: стандартизация ФИО
    public function clean(array $params): array|DtoDaDataError
    {
        $url = "https://cleaner.dadata.ru/api/v1/clean/name";
        $response = $this->post($url, [$params['query']]);
        if ($response['code'] === 200) {
            $result[] = new DtoDaDataNameClean(
                $response['data'][0]['source'],
                $response['data'][0]['result'],
                $response['data'][0]['result_genitive'],
                $response['data'][0]['result_dative'],
                $response['data'][0]['result_ablative'],
                $response['data'][0]['surname'],
                $response['data'][0]['name'],
                $response['data'][0]['patronymic'],
                $response['data'][0]['gender'],
                $response['data'][0]['qc'],
            );
            return $result ?? [];
        } else {
            return (new ServiceDaDataResponse())->processError($response['code']);
        }
    }
}