<?php

namespace Skyweb24\DaData\Repository\DaData;

use Skyweb24\DaData\DTO\DtoDaDataBankFind;
use Skyweb24\DaData\DTO\DtoDaDataBankSuggest;
use Skyweb24\DaData\DTO\DtoDaDataError;
use Skyweb24\DaData\Service\ServiceDaDataResponse;

class RepositoryBank extends RepositoryAbstract
{
    /**
     * API: банк по БИК, SWIFT, ИНН или регистрационному номеру
     * @param array $params
     * @return array[DtoDaDataBankFind] | DtoDaDataError
     */
    public function find(array $params): array|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/bank";
        $response = $this->post($url, $params);
        if ($response['code'] === 200) {
            foreach ($response['data']['suggestions'] as $suggestion) {
                $result[] = new DtoDaDataBankFind(
                    $suggestion['value'],
                    $suggestion['unrestrictedValue'],
                    $suggestion['data']['bic'],
                    $suggestion['data']['swift'],
                    $suggestion['data']['inn'],
                    $suggestion['data']['kpp'],
                    $suggestion['data']['registration_number'],
                    $suggestion['data']['correspondent_account'],
                    $suggestion['data']['treasury_accounts'],

                    $suggestion['data']['name']['payment'],
                    $suggestion['data']['name']['short'],

                    $suggestion['data']['payment_city'],

                    $suggestion['data']['opf']['type'],

                    $suggestion['data']['cbr']['name']['payment'],
                    $suggestion['data']['cbr']['bic'],
                    $suggestion['data']['cbr']['address'],

                    $suggestion['data']['address'],

                    $suggestion['data']['state']['status'],
                    $suggestion['data']['state']['actuality_date'],
                    $suggestion['data']['state']['registration_date'],
                    $suggestion['data']['state']['liquidation_date']
                );
            }
            return $result ?? [];
        } else return (new ServiceDaDataResponse())->processError($response['code']);
    }

    /**
     * API: подсказки по банкам
     * @param array $params
     * @return array[DtoDaDataBankFind] | DtoDaDataError
     */
    public function suggest(array $params): array|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/bank";
        $response = $this->post($url, $params);
        if ($response['code'] === 200) {
            foreach ($response['data']['suggestions'] as $suggestion) {
                $result[] = new DtoDaDataBankSuggest(
                    $suggestion['value'],
                    $suggestion['unrestrictedValue'],
                    $suggestion['data']['bic'],
                    $suggestion['data']['swift'],
                    $suggestion['data']['inn'],
                    $suggestion['data']['kpp'],
                    $suggestion['data']['registration_number'],
                    $suggestion['data']['correspondent_account'],
                    $suggestion['data']['treasury_accounts'],

                    $suggestion['data']['name']['payment'],
                    $suggestion['data']['name']['short'],

                    $suggestion['data']['payment_city'],

                    $suggestion['data']['opf']['type'],

                    $suggestion['data']['cbr']['name']['payment'],
                    $suggestion['data']['cbr']['bic'],
                    $suggestion['data']['cbr']['address'],

                    $suggestion['data']['address'],

                    $suggestion['data']['state']['status'],
                    $suggestion['data']['state']['actuality_date'],
                    $suggestion['data']['state']['registration_date'],
                    $suggestion['data']['state']['liquidation_date']
                );
            }
            return $result ?? [];
        } else return (new ServiceDaDataResponse())->processError($response['code']);
    }
}