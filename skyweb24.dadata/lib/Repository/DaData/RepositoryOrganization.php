<?php

namespace Skyweb24\DaData\Repository\DaData;

use Skyweb24\DaData\DTO\DtoDaDataError;
use Skyweb24\DaData\DTO\DtoDaDataOrganizationFindAffiliated;
use Skyweb24\DaData\DTO\DtoDaDataOrganizationFindByEmail;
use Skyweb24\DaData\DTO\DtoDaDataOrganizationFindById;
use Skyweb24\DaData\DTO\DtoDaDataOrganizationSuggest;
use Skyweb24\DaData\Service\ServiceDaDataResponse;

class RepositoryOrganization extends RepositoryAbstract
{
    /*
     * API: организация по ИНН или ОГРН
     * @param array $params
     * @return array[DtoDaDataOrganizationFind] | DtoDaDataError
     */
    public function findById(array $params): array|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/party";
        $response = $this->post($url, $params);
        if ($response['code'] === 200) {
            foreach ($response['data']['suggestions'] as $suggestion) {
                $result[] = new DtoDaDataOrganizationFindById(
                    $suggestion['value'],
                    $suggestion['unrestricted_value'],
                    $suggestion['data']['inn'],
                    $suggestion['data']['kpp'],
                    $suggestion['data']['ogrn'],
                    $suggestion['data']['ogrn_date'],
                    $suggestion['data']['hid'],
                    $suggestion['data']['type'],

                    $suggestion['data']['name']['full_with_opf'],
                    $suggestion['data']['name']['short_with_opf'],
                    $suggestion['data']['name']['full'],
                    $suggestion['data']['name']['short'],

                    $suggestion['data']['fio']['surname'],
                    $suggestion['data']['fio']['name'],
                    $suggestion['data']['fio']['patronymic'],

                    $suggestion['data']['okato'],
                    $suggestion['data']['oktmo'],
                    $suggestion['data']['okpo'],
                    $suggestion['data']['okogu'],
                    $suggestion['data']['okfs'],
                    $suggestion['data']['okved'],
                    $suggestion['data']['okved_type'],

                    $suggestion['data']['opf']['code'],
                    $suggestion['data']['opf']['full'],
                    $suggestion['data']['opf']['short'],
                    $suggestion['data']['opf']['type'],

                    $suggestion['data']['management']['name'],
                    $suggestion['data']['management']['post'],

                    $suggestion['data']['branch_count'],
                    $suggestion['data']['branch_type'],

                    $suggestion['data']['address']['value'],
                    $suggestion['data']['address']['unrestricted_value'],

                    $suggestion['data']['state']['actuality_date'],
                    $suggestion['data']['state']['registration_date'],
                    $suggestion['data']['state']['liquidation_date'],
                    $suggestion['data']['state']['status'],
                    $suggestion['data']['state']['code'],

                    $suggestion['data']['employee_count'],
                    $suggestion['data']['finance']['tax_system'],

                    $suggestion['data']['authorities']['fts_registration']['type'],
                    $suggestion['data']['authorities']['fts_registration']['code'],
                    $suggestion['data']['authorities']['fts_registration']['name'],
                    $suggestion['data']['authorities']['fts_registration']['address'],
                    $suggestion['data']['authorities']['fts_report']['type'],
                    $suggestion['data']['authorities']['fts_report']['code'],
                    $suggestion['data']['authorities']['fts_report']['name'],
                    $suggestion['data']['authorities']['fts_report']['address'],
                    $suggestion['data']['authorities']['pf']['type'],
                    $suggestion['data']['authorities']['pf']['code'],
                    $suggestion['data']['authorities']['pf']['name'],
                    $suggestion['data']['authorities']['pf']['address'],
                    $suggestion['data']['authorities']['sif']['type'],
                    $suggestion['data']['authorities']['sif']['code'],
                    $suggestion['data']['authorities']['sif']['name'],
                    $suggestion['data']['authorities']['sif']['address'],

                    $suggestion['data']['citizenship']['code']['numeric'],
                    $suggestion['data']['citizenship']['code']['alpha_3'],
                    $suggestion['data']['citizenship']['code']['full'],
                    $suggestion['data']['citizenship']['code']['short']
                );
            }
            return $result ?? [];
        } else return (new ServiceDaDataResponse())->processError($response['code']);
    }

    /*
     * API: подсказки по организациям
     * @param array $params
     * @return array[DtoDaDataOrganizationSuggest]|DtoDaDataError
     */
    public function suggest(array $params): array|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/party";
        $response = $this->post($url, $params);

        if($response['code'] == 200) {
            foreach ($response['data']['suggestions'] as $suggestion) {
                $result[] = new DtoDaDataOrganizationSuggest(
                    $suggestion['value'],
                    $suggestion['unrestrictedValue'],
                    $suggestion['data']['inn'],
                    $suggestion['data']['kpp'],
                    $suggestion['data']['ogrn'],
                    $suggestion['data']['ogrn_date'],
                    $suggestion['data']['hid'],
                    $suggestion['data']['type'],
                    $suggestion['data']['name']['full_with_opf'],
                    $suggestion['data']['name']['short_with_opf'],
                    $suggestion['data']['name']['full'],
                    $suggestion['data']['name']['short'],
                    $suggestion['data']['fio']['surname'],
                    $suggestion['data']['fio']['name'],
                    $suggestion['data']['fio']['patronymic'],
                    $suggestion['data']['okato'],
                    $suggestion['data']['oktmo'],
                    $suggestion['data']['okpo'],
                    $suggestion['data']['okogu'],
                    $suggestion['data']['okfs'],
                    $suggestion['data']['okved'],
                    $suggestion['data']['okved_ype'],
                    $suggestion['data']['opf']['code'],
                    $suggestion['data']['opf']['full'],
                    $suggestion['data']['opf']['short'],
                    $suggestion['data']['opf']['type'],
                    $suggestion['data']['management']['name'],
                    $suggestion['data']['management']['post'],
                    $suggestion['data']['branch_count'],
                    $suggestion['data']['branch_type'],
                    $suggestion['data']['address']['value'],
                    $suggestion['data']['address']['unrestricted_value'],
                    $suggestion['data']['state']['actuality_date'],
                    $suggestion['data']['state']['registration_date'],
                    $suggestion['data']['state']['liquidation_date'],
                    $suggestion['data']['state']['status'],
                    $suggestion['data']['state']['code'],
                    $suggestion['data']['invalid']
                );
            }

            return $result ?? [];
        }
        else return (new ServiceDaDataResponse())->processError($response['code']);
    }

    /*
     * API: поиск аффилированных компаний
     * @param array $params
     * @return array[DtoDaDataOrganizationFindByEmail]|DtoDaDataError
     */
    //API: поиск аффилированных компаний
    public function findAffiliated(array $params): array|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/findAffiliated/party";
        $response = $this->post($url, $params);
        if($response['code'] == 200) {
            foreach ($response['data']['suggestions'] as $suggestion) {
                $result[] = new DtoDaDataOrganizationFindAffiliated(
                    $suggestion['value'],
                    $suggestion['unrestricted_value'],
                    $suggestion['data']['inn'],
                    $suggestion['data']['kpp'],
                    $suggestion['data']['ogrn'],
                    $suggestion['data']['hid'],
                    $suggestion['data']['type'],
                    $suggestion['data']['okato'],
                    $suggestion['data']['oktmo'],
                    $suggestion['data']['okpo'],
                    $suggestion['data']['okogu'],
                    $suggestion['data']['okfs'],
                    $suggestion['data']['okved'],
                    $suggestion['data']['okved_type'],
                    $suggestion['data']['branch_count'],
                    $suggestion['data']['branch_type'],
                    $suggestion['data']['address']['value'],
                    $suggestion['data']['state']['actuality_date'],
                    $suggestion['data']['state']['registration_date'],
                    $suggestion['data']['state']['liquidation_date'],
                    $suggestion['data']['state']['status'],
                    $suggestion['data']['state']['code'],
                    $suggestion['data']['invalid']
                );
            }

            return $result ?? [];
        }
        else return (new ServiceDaDataResponse())->processError($response['code']);
    }

    /*
     * API: компания по email
     * @param array $params
     * @return array[DtoDaDataOrganizationFindByEmail]|DtoDaDataError
     */
    public function findByEmail(array $params): array|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/findByEmail/company";
        $response = $this->post($url, $params);

        if($response['code'] == 200) {
            foreach ($response['data']['suggestions'] as $suggestion) {
                $result[] = new DtoDaDataOrganizationFindByEmail(
                    $suggestion['value'],
                    $suggestion['unrestricted_value'],
                    $suggestion['data']['email']['source'],
                    $suggestion['data']['email']['type'],
                    $suggestion['data']['email']['local'],
                    $suggestion['data']['email']['domain'],
                    $suggestion['data']['company']['domain'],
                    $suggestion['data']['company']['name'],
                    $suggestion['data']['company']['inn'],
                    $suggestion['data']['company']['ogrn'],
                    $suggestion['data']['company']['okved'],
                    $suggestion['data']['company']['okved_name'],
                    $suggestion['data']['company']['employee_count'],
                    $suggestion['data']['company']['income'],
                    $suggestion['data']['company']['city'],
                    $suggestion['data']['company']['timezone']
                );
            }

            return $result ?? [];
        }
        else return (new ServiceDaDataResponse())->processError($response['code']);
    }
}