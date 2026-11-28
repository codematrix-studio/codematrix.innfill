<?php

namespace Skyweb24\DaData\Repository\DaData;

use Skyweb24\DaData\DTO\DtoDaDataAddressClean;
use Skyweb24\DaData\DTO\DtoDaDataAddressFind;
use Skyweb24\DaData\DTO\DtoDaDataAddressIpLocate;
use Skyweb24\DaData\DTO\DtoDaDataAddressSuggest;
use Skyweb24\DaData\DTO\DtoDaDataError;
use Skyweb24\DaData\Service\ServiceDaDataResponse;

class RepositoryAddress extends RepositoryAbstract
{
    /**
     * API: подсказки по адресам
     * @param array $params
     * @return array[DtoDaDataAddressSuggest] | DtoDaDataError
     */
    public function suggest(array $params): array|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/address";
        $response = $this->post($url, $params);

        if ($response['code'] === 200) {
            foreach ($response['data']['suggestions'] as $suggestion) {
                $result[] = new DtoDaDataAddressSuggest(
                    $suggestion['value'],
                    $suggestion['unrestricted_value'],
                    $suggestion['data']['postal_code'],
                    $suggestion['data']['country'],
                    $suggestion['data']['country_iso_code'],
                    $suggestion['data']['federal_district'],

                    $suggestion['data']['region_fias_id'],
                    $suggestion['data']['region_kladr_id'],
                    $suggestion['data']['region_iso_code'],
                    $suggestion['data']['region_with_type'],
                    $suggestion['data']['region_type'],
                    $suggestion['data']['region_type_full'],
                    $suggestion['data']['region'],

                    $suggestion['data']['area_fias_id'],
                    $suggestion['data']['area_kladr_id'],
                    $suggestion['data']['area_with_type'],
                    $suggestion['data']['area_type'],
                    $suggestion['data']['area_type_full'],
                    $suggestion['data']['area'],

                    $suggestion['data']['sub_area_fias_id'],
                    $suggestion['data']['sub_area_kladr_id'],
                    $suggestion['data']['sub_area_with_type'],
                    $suggestion['data']['sub_area_type'],
                    $suggestion['data']['sub_area_type_full'],
                    $suggestion['data']['sub_area'],

                    $suggestion['data']['city_fias_id'],
                    $suggestion['data']['city_kladr_id'],
                    $suggestion['data']['city_with_type'],
                    $suggestion['data']['city_type'],
                    $suggestion['data']['city_type_full'],
                    $suggestion['data']['city'],

                    $suggestion['data']['city_district_fias_id'],
                    $suggestion['data']['city_district_with_type'],
                    $suggestion['data']['city_district_type'],
                    $suggestion['data']['city_district_type_full'],
                    $suggestion['data']['city_district'],

                    $suggestion['data']['settlement_fias_id'],
                    $suggestion['data']['settlement_kladr_id'],
                    $suggestion['data']['settlement_with_type'],
                    $suggestion['data']['settlement_type'],
                    $suggestion['data']['settlement_type_full'],
                    $suggestion['data']['settlement'],

                    $suggestion['data']['street_fias_id'],
                    $suggestion['data']['street_kladr_id'],
                    $suggestion['data']['street_with_type'],
                    $suggestion['data']['street_type'],
                    $suggestion['data']['street_type_full'],
                    $suggestion['data']['street'],

                    $suggestion['data']['stead_fias_id'],
                    $suggestion['data']['stead_kladr_id'],
                    $suggestion['data']['stead_type'],
                    $suggestion['data']['stead_type_full'],
                    $suggestion['data']['stead'],

                    $suggestion['data']['house_fias_id'],
                    $suggestion['data']['house_kladr_id'],
                    $suggestion['data']['house_type'],
                    $suggestion['data']['house_type_full'],
                    $suggestion['data']['house'],

                    $suggestion['data']['block_type'],
                    $suggestion['data']['block_type_full'],
                    $suggestion['data']['block'],

                    $suggestion['data']['flat_fias_id'],
                    $suggestion['data']['flat_type'],
                    $suggestion['data']['flat_type_full'],
                    $suggestion['data']['flat'],

                    $suggestion['data']['room_fias_id'],
                    $suggestion['data']['room_type'],
                    $suggestion['data']['room_type_full'],
                    $suggestion['data']['room'],

                    $suggestion['data']['postal_box'],
                    $suggestion['data']['fias_id'],
                    $suggestion['data']['fias_level'],
                    $suggestion['data']['kladr_id'],
                    $suggestion['data']['geoname_id'],
                    $suggestion['data']['capital_marker'],
                    $suggestion['data']['okato'],
                    $suggestion['data']['oktmo'],
                    $suggestion['data']['tax_office'],
                    $suggestion['data']['tax_office_legal'],
                    $suggestion['data']['history_values'],

                    $suggestion['data']['geo_lat'],
                    $suggestion['data']['geo_lon'],
                    $suggestion['data']['qc_geo'],
                    $suggestion['data']['fias_actuality_state'],
                    $suggestion['data']['city_area'],

                    $suggestion['data']['beltway_hit'],
                    $suggestion['data']['beltway_distance'],

                    $suggestion['data']['stead_cadnum'],
                    $suggestion['data']['house_cadnum'],
                    $suggestion['data']['flat_cadnum'],
                    $suggestion['data']['room_cadnum'],
                    $suggestion['data']['flat_area'],
                    $suggestion['data']['square_meter_price'],
                    $suggestion['data']['flat_price'],
                    $suggestion['data']['timezone'],
                    $suggestion['data']['metro']
                );
            }
            return $result ?? [];
        } else return (new ServiceDaDataResponse())->processError($response['code']);
    }

    /**
     * API: город по IP-адресу
     * @param array $params
     * @return DtoDaDataAddressIpLocate | DtoDaDataError
     */
    public function ipLocate(array $params): DtoDaDataAddressIpLocate|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/iplocate/address";
        $response = $this->post($url, $params);

        if ($response['code'] === 200) {
            return new DtoDaDataAddressIpLocate(
                $response['data']['location']['value'],
                $response['data']['location']['unrestricted_value'],
                $response['data']['location']['data']['postal_code'],
                $response['data']['location']['data']['country'],
                $response['data']['location']['data']['country_iso_code'],
                $response['data']['location']['data']['federal_district'],

                $response['data']['location']['data']['region_fias_id'],
                $response['data']['location']['data']['region_kladr_id'],
                $response['data']['location']['data']['region_iso_code'],
                $response['data']['location']['data']['region_with_type'],
                $response['data']['location']['data']['region_type'],
                $response['data']['location']['data']['region_type_full'],
                $response['data']['location']['data']['region'],

                $response['data']['location']['data']['area_fias_id'],
                $response['data']['location']['data']['area_kladr_id'],
                $response['data']['location']['data']['area_with_type'],
                $response['data']['location']['data']['area_type'],
                $response['data']['location']['data']['area_type_full'],
                $response['data']['location']['data']['area'],

                $response['data']['location']['data']['sub_area_fias_id'],
                $response['data']['location']['data']['sub_area_kladr_id'],
                $response['data']['location']['data']['sub_area_with_type'],
                $response['data']['location']['data']['sub_area_type'],
                $response['data']['location']['data']['sub_area_type_full'],
                $response['data']['location']['data']['sub_area'],

                $response['data']['location']['data']['city_fias_id'],
                $response['data']['location']['data']['city_kladr_id'],
                $response['data']['location']['data']['city_with_type'],
                $response['data']['location']['data']['city_type'],
                $response['data']['location']['data']['city_type_full'],
                $response['data']['location']['data']['city'],

                $response['data']['location']['data']['city_district_fias_id'],
                $response['data']['location']['data']['city_district_with_type'],
                $response['data']['location']['data']['city_district_type'],
                $response['data']['location']['data']['city_district_type_full'],
                $response['data']['location']['data']['city_district'],

                $response['data']['location']['data']['settlement_fias_id'],
                $response['data']['location']['data']['settlement_kladr_id'],
                $response['data']['location']['data']['settlement_with_type'],
                $response['data']['location']['data']['settlement_type'],
                $response['data']['location']['data']['settlement_type_full'],
                $response['data']['location']['data']['settlement'],

                $response['data']['location']['data']['street_fias_id'],
                $response['data']['location']['data']['street_kladr_id'],
                $response['data']['location']['data']['street_with_type'],
                $response['data']['location']['data']['street_type'],
                $response['data']['location']['data']['street_type_full'],
                $response['data']['location']['data']['street'],

                $response['data']['location']['data']['stead_fias_id'],
                $response['data']['location']['data']['stead_kladr_id'],
                $response['data']['location']['data']['stead_type'],
                $response['data']['location']['data']['stead_type_full'],
                $response['data']['location']['data']['stead'],

                $response['data']['location']['data']['house_fias_id'],
                $response['data']['location']['data']['house_kladr_id'],
                $response['data']['location']['data']['house_type'],
                $response['data']['location']['data']['house_type_full'],
                $response['data']['location']['data']['house'],

                $response['data']['location']['data']['block_type'],
                $response['data']['location']['data']['block_type_full'],
                $response['data']['location']['data']['block'],

                $response['data']['location']['data']['flat_fias_id'],
                $response['data']['location']['data']['flat_type'],
                $response['data']['location']['data']['flat_type_full'],
                $response['data']['location']['data']['flat'],

                $response['data']['location']['data']['room_fias_id'],
                $response['data']['location']['data']['room_type'],
                $response['data']['location']['data']['room_type_full'],
                $response['data']['location']['data']['room'],

                $response['data']['location']['data']['postal_box'],
                $response['data']['location']['data']['fias_id'],
                $response['data']['location']['data']['fias_level'],
                $response['data']['location']['data']['kladr_id'],
                $response['data']['location']['data']['geoname_id'],
                $response['data']['location']['data']['capital_marker'],
                $response['data']['location']['data']['okato'],
                $response['data']['location']['data']['oktmo'],
                $response['data']['location']['data']['tax_office'],
                $response['data']['location']['data']['tax_office_legal'],
                $response['data']['location']['data']['history_values'],

                $response['data']['location']['data']['geo_lat'],
                $response['data']['location']['data']['geo_lon'],
                $response['data']['location']['data']['qc_geo'],
                $response['data']['location']['data']['fias_actuality_state'],
                $response['data']['location']['data']['city_area'],

                $response['data']['location']['data']['beltway_hit'],
                $response['data']['location']['data']['beltway_distance'],

                $response['data']['location']['data']['stead_cadnum'],
                $response['data']['location']['data']['house_cadnum'],
                $response['data']['location']['data']['flat_cadnum'],
                $response['data']['location']['data']['room_cadnum'],
                $response['data']['location']['data']['flat_area'],
                $response['data']['location']['data']['square_meter_price'],
                $response['data']['location']['data']['flat_price'],
                $response['data']['location']['data']['timezone'],
                $response['data']['location']['data']['metro']
            );
        } else return (new ServiceDaDataResponse())->processError($response['code']);
    }

    /**
     * API: адрес по коду ФИАС, ГАР, КЛАДР или кадастровому номеру
     * @param array $params
     * @return DtoDaDataError[DtoDaDataAddressClean] | DtoDaDataError
     */
    public function find(array $params): array|DtoDaDataError
    {
        $url = "http://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/address";
        $response = $this->post($url, $params);

        if ($response['code'] === 200) {
            foreach ($response['data']['suggestions'] as $suggestion) {
                $result[] = new DtoDaDataAddressFind(
                    $suggestion['value'],
                    $suggestion['unrestricted_value'],
                    $suggestion['data']['postal_code'],
                    $suggestion['data']['country'],
                    $suggestion['data']['country_iso_code'],
                    $suggestion['data']['federal_district'],

                    $suggestion['data']['region_fias_id'],
                    $suggestion['data']['region_kladr_id'],
                    $suggestion['data']['region_iso_code'],
                    $suggestion['data']['region_with_type'],
                    $suggestion['data']['region_type'],
                    $suggestion['data']['region_type_full'],
                    $suggestion['data']['region'],

                    $suggestion['data']['area_fias_id'],
                    $suggestion['data']['area_kladr_id'],
                    $suggestion['data']['area_with_type'],
                    $suggestion['data']['area_type'],
                    $suggestion['data']['area_type_full'],
                    $suggestion['data']['area'],

                    $suggestion['data']['sub_area_fias_id'],
                    $suggestion['data']['sub_area_kladr_id'],
                    $suggestion['data']['sub_area_with_type'],
                    $suggestion['data']['sub_area_type'],
                    $suggestion['data']['sub_area_type_full'],
                    $suggestion['data']['sub_area'],

                    $suggestion['data']['city_fias_id'],
                    $suggestion['data']['city_kladr_id'],
                    $suggestion['data']['city_with_type'],
                    $suggestion['data']['city_type'],
                    $suggestion['data']['city_type_full'],
                    $suggestion['data']['city'],

                    $suggestion['data']['city_district_fias_id'],
                    $suggestion['data']['city_district_with_type'],
                    $suggestion['data']['city_district_type'],
                    $suggestion['data']['city_district_type_full'],
                    $suggestion['data']['city_district'],

                    $suggestion['data']['settlement_fias_id'],
                    $suggestion['data']['settlement_kladr_id'],
                    $suggestion['data']['settlement_with_type'],
                    $suggestion['data']['settlement_type'],
                    $suggestion['data']['settlement_type_full'],
                    $suggestion['data']['settlement'],

                    $suggestion['data']['street_fias_id'],
                    $suggestion['data']['street_kladr_id'],
                    $suggestion['data']['street_with_type'],
                    $suggestion['data']['street_type'],
                    $suggestion['data']['street_type_full'],
                    $suggestion['data']['street'],

                    $suggestion['data']['stead_fias_id'],
                    $suggestion['data']['stead_kladr_id'],
                    $suggestion['data']['stead_type'],
                    $suggestion['data']['stead_type_full'],
                    $suggestion['data']['stead'],

                    $suggestion['data']['house_fias_id'],
                    $suggestion['data']['house_kladr_id'],
                    $suggestion['data']['house_type'],
                    $suggestion['data']['house_type_full'],
                    $suggestion['data']['house'],

                    $suggestion['data']['block_type'],
                    $suggestion['data']['block_type_full'],
                    $suggestion['data']['block'],

                    $suggestion['data']['flat_fias_id'],
                    $suggestion['data']['flat_type'],
                    $suggestion['data']['flat_type_full'],
                    $suggestion['data']['flat'],

                    $suggestion['data']['room_fias_id'],
                    $suggestion['data']['room_type'],
                    $suggestion['data']['room_type_full'],
                    $suggestion['data']['room'],

                    $suggestion['data']['postal_box'],
                    $suggestion['data']['fias_id'],
                    $suggestion['data']['fias_level'],
                    $suggestion['data']['kladr_id'],
                    $suggestion['data']['geoname_id'],
                    $suggestion['data']['capital_marker'],
                    $suggestion['data']['okato'],
                    $suggestion['data']['oktmo'],
                    $suggestion['data']['tax_office'],
                    $suggestion['data']['tax_office_legal'],
                    $suggestion['data']['history_values'],

                    $suggestion['data']['geo_lat'],
                    $suggestion['data']['geo_lon'],
                    $suggestion['data']['qc_geo'],
                    $suggestion['data']['fias_actuality_state'],
                    $suggestion['data']['city_area'],

                    $suggestion['data']['beltway_hit'],
                    $suggestion['data']['beltway_distance'],

                    $suggestion['data']['stead_cadnum'],
                    $suggestion['data']['house_cadnum'],
                    $suggestion['data']['flat_cadnum'],
                    $suggestion['data']['room_cadnum'],
                    $suggestion['data']['flat_area'],
                    $suggestion['data']['square_meter_price'],
                    $suggestion['data']['flat_price'],
                    $suggestion['data']['timezone'],
                    $suggestion['data']['metro']
                );
            }
            return $result ?? [];
        } else return (new ServiceDaDataResponse())->processError($response['code']);
    }

    /**
     * API: стандартизация адресов
     * @param array $params
     * @return array[DtoDaDataAddressClean] | DtoDaDataError
     */
    public function clean(array $params): array|DtoDaDataError
    {
        $url = "https://cleaner.dadata.ru/api/v1/clean/address";
        $response = $this->post($url, [$params['query']]);

        if ($response['code'] === 200) {
            $result[] = new DtoDaDataAddressClean(
                $response['data'][0]['source'],
                $response['data'][0]['result'],
                $response['data'][0]['postal_code'],
                $response['data'][0]['country'],
                $response['data'][0]['country_iso_code'],
                $response['data'][0]['federal_district'],

                $response['data'][0]['region_fias_id'],
                $response['data'][0]['region_kladr_id'],
                $response['data'][0]['region_iso_code'],
                $response['data'][0]['region_with_type'],
                $response['data'][0]['region_type'],
                $response['data'][0]['region_type_full'],
                $response['data'][0]['region'],

                $response['data'][0]['area_fias_id'],
                $response['data'][0]['area_kladr_id'],
                $response['data'][0]['area_with_type'],
                $response['data'][0]['area_type'],
                $response['data'][0]['area_type_full'],
                $response['data'][0]['area'],

                $response['data'][0]['city_fias_id'],
                $response['data'][0]['city_kladr_id'],
                $response['data'][0]['city_with_type'],
                $response['data'][0]['city_type'],
                $response['data'][0]['city_type_full'],
                $response['data'][0]['city'],
                $response['data'][0]['city_area'],

                $response['data'][0]['city_district_fias_id'],
                $response['data'][0]['city_district_with_type'],
                $response['data'][0]['city_district_type'],
                $response['data'][0]['city_district_type_full'],
                $response['data'][0]['city_district'],

                $response['data'][0]['settlement_fias_id'],
                $response['data'][0]['settlement_kladr_id'],
                $response['data'][0]['settlement_with_type'],
                $response['data'][0]['settlement_type'],
                $response['data'][0]['settlement_type_full'],
                $response['data'][0]['settlement'],

                $response['data'][0]['street_fias_id'],
                $response['data'][0]['street_kladr_id'],
                $response['data'][0]['street_with_type'],
                $response['data'][0]['street_type'],
                $response['data'][0]['street_type_full'],
                $response['data'][0]['street'],

                $response['data'][0]['stead_fias_id'],
                $response['data'][0]['stead_kladr_id'],
                $response['data'][0]['stead_cadnum'],
                $response['data'][0]['stead_type'],
                $response['data'][0]['stead_type_full'],
                $response['data'][0]['stead'],

                $response['data'][0]['house_fias_id'],
                $response['data'][0]['house_kladr_id'],
                $response['data'][0]['house_cadnum'],
                $response['data'][0]['house_type'],
                $response['data'][0]['house_type_full'],
                $response['data'][0]['house'],

                $response['data'][0]['block_type'],
                $response['data'][0]['block_type_full'],
                $response['data'][0]['block'],

                $response['data'][0]['entrance'],
                $response['data'][0]['floor'],

                $response['data'][0]['flat_fias_id'],
                $response['data'][0]['flat_cadnum'],
                $response['data'][0]['flat_type'],
                $response['data'][0]['flat_type_full'],
                $response['data'][0]['flat'],
                $response['data'][0]['flat_area'],

                $response['data'][0]['square_meter_price'],
                $response['data'][0]['flat_price'],
                $response['data'][0]['postal_box'],

                $response['data'][0]['fias_id'],
                $response['data'][0]['fias_level'],
                $response['data'][0]['fias_actuality_state'],
                $response['data'][0]['kladr_id'],
                $response['data'][0]['capital_marker'],
                $response['data'][0]['okato'],
                $response['data'][0]['oktmo'],
                $response['data'][0]['tax_office'],
                $response['data'][0]['tax_office_legal'],

                $response['data'][0]['timezone'],
                $response['data'][0]['geo_lat'],
                $response['data'][0]['geo_lon'],

                $response['data'][0]['beltway_hit'],
                $response['data'][0]['beltway_distance'],

                $response['data'][0]['qc_geo'],
                $response['data'][0]['qc_complete'],
                $response['data'][0]['qc_house'],
                $response['data'][0]['qc'],

                $response['data'][0]['unparsed_parts'],
                $response['data'][0]['metro'],
            );
            return $result ?? [];
        } else return (new ServiceDaDataResponse())->processError($response['code']);
    }
}