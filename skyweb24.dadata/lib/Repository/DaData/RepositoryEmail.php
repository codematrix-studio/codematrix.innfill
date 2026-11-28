<?php

namespace Skyweb24\DaData\Repository\DaData;

use Skyweb24\DaData\DTO\DtoDaDataEmailClean;
use Skyweb24\DaData\DTO\DtoDaDataEmailSuggest;
use Skyweb24\DaData\DTO\DtoDaDataError;
use Skyweb24\DaData\Service\ServiceDaDataResponse;

class RepositoryEmail extends RepositoryAbstract
{
    /**
     * API: подсказки по email
     * @param array $params
     * @return array[DtoDaDataEmailSuggest] | DtoDaDataError
     */
    public function suggest(array $params): array|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/email";
        $response = $this->post($url, $params);

        if($response['code'] === 200) {
            foreach($response['data']['suggestions'] as $suggestion) {
                $result[] = new DtoDaDataEmailSuggest(
                    $suggestion['value'],
                    $suggestion['unrestricted_value'],
                    $suggestion['data']['local'],
                    $suggestion['data']['domain'],
                );
            }
            return $result ?? [];
        }
        else return (new ServiceDaDataResponse())->processError($response['code']);
    }

    /**
     * API: стандартизация email
     * @param array $params
     * @return array[DtoDaDataEmailClean] | DtoDaDataError
     */
    public function clean(array $params): array|DtoDaDataError
    {
        $url = "https://cleaner.dadata.ru/api/v1/clean/email";
        $response = $this->post($url, [$params['query']]);

        if($response['code'] === 200) {
            $result[] = new DtoDaDataEmailClean(
                $response['data'][0]['source'],
                $response['data'][0]['email'],
                $response['data'][0]['local'],
                $response['data'][0]['domain'],
                $response['data'][0]['type'],
                $response['data'][0]['qc'],
            );
            return $result ?? [];
        }
        else return (new ServiceDaDataResponse())->processError($response['code']);
    }
}