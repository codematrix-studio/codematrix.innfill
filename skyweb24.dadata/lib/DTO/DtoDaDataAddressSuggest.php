<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

class DtoDaDataAddressSuggest implements InterfaceDtoDaData
{
    /** @source https://dadata.ru/api/suggest/address/#response */
    public function __construct(
        public string|null $value = null,
        public string|null $unrestrictedValue = null,
        public string|null $postalCode = null,
        public string|null $country = null,
        public string|null $countryIsoCode = null,
        public string|null $federalDistrict = null,

        public string|null $regionFiasId = null,
        public string|null $regionKladrId = null,
        public string|null $regionIsoCode = null,
        public string|null $regionWithType = null,
        public string|null $regionType = null,
        public string|null $regionTypeFull = null,
        public string|null $region = null,

        public string|null $areaFiasId = null,
        public string|null $areaKladrId = null,
        public string|null $areaWithType = null,
        public string|null $areaType = null,
        public string|null $areaTypeFull = null,
        public string|null $area = null,

        public string|null $subAreaFiasId = null,
        public string|null $subAreaKladrId = null,
        public string|null $subAreaWithType = null,
        public string|null $subAreaType = null,
        public string|null $subAreaTypeFull = null,
        public string|null $subArea = null,

        public string|null $cityFiasId = null,
        public string|null $cityKladrId = null,
        public string|null $cityWithType = null,
        public string|null $cityType = null,
        public string|null $cityTypeFull = null,
        public string|null $city = null,

        public string|null $cityDistrictFiasId = null,
        public string|null $cityDistrictWithType = null,
        public string|null $cityDistrictType = null,
        public string|null $cityDistrictTypeFull = null,
        public string|null $cityDistrict = null,

        public string|null $settlementFiasId = null,
        public string|null $settlementKladrId = null,
        public string|null $settlementWithType = null,
        public string|null $settlementType = null,
        public string|null $settlementTypeFull = null,
        public string|null $settlement = null,

        public string|null $streetFiasId = null,
        public string|null $streetKladrId = null,
        public string|null $streetWithType = null,
        public string|null $streetType = null,
        public string|null $streetTypeFull = null,
        public string|null $street = null,

        public string|null $steadFiasId = null,
        public string|null $steadKladrId = null,
        public string|null $steadType = null,
        public string|null $steadTypeFull = null,
        public string|null $stead = null,

        public string|null $houseFiasId = null,
        public string|null $houseKladrId = null,
        public string|null $houseType = null,
        public string|null $houseTypeFull = null,
        public string|null $house = null,

        public string|null $blockType = null,
        public string|null $blockTypeFull = null,
        public string|null $block = null,

        public string|null $flatFiasId = null,
        public string|null $flatType = null,
        public string|null $flatTypeFull = null,
        public string|null $flat = null,

        public string|null $roomFiasId = null,
        public string|null $roomType = null,
        public string|null $roomTypeFull = null,
        public string|null $room = null,

        public string|null $postalBox = null,
        public string|null $fiasId = null,
        public string|null $fiasLevel = null,
        public string|null $kladrId = null,
        public string|null $geonameId = null,
        public string|null $capitalMarker = null,
        public string|null $okato = null,
        public string|null $oktmo = null,
        public string|null $taxOffice = null,
        public string|null $taxOfficeLegal = null,
        public array|null $historyValues = null,

        public string|null $geoLat = null,
        public string|null $geoLon = null,
        public string|null $qcGeo = null,
        public string|null $fiasActualityState = null,
        public string|null $cityArea = null,

        public string|null $beltwayHit = null,
        public string|null $beltwayDistance = null,

        public string|null $steadCadnum = null,
        public string|null $houseCadnum = null,
        public string|null $flatCadnum = null,
        public string|null $roomCadnum = null,
        public string|null $flatArea = null,
        public string|null $squareMeterPrice = null,
        public string|null $flatPrice = null,
        public string|null $timezone = null,
        public array|null $metro = null,
    )
    {
    }

    public function getParams(): array
    {
        return [
            ['id' => 'count', 'type' => 'number', 'max' => 20, 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_PARAM_COUNT')],
            ['id' => 'language', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_PARAM_LANGUAGE')],
            ['id' => 'division', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_PARAM_DIVISION')],
            ['id' => 'locations', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_PARAM_LOCATIONS')],
            ['id' => 'locations_geo', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_PARAM_LOCATIONS_GEO')],
            ['id' => 'locations_boost', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_PARAM_LOCATIONS_BOOST')],
            ['id' => 'from_bound', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_PARAM_FROM_BOUND')],
            ['id' => 'to_bound', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_PARAM_TO_BOUND')]
        ];
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_unrestrictedValue'),
            'postalCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_postalCode'),
            'country' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_country'),
            'countryIsoCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_countryIsoCode'),
            'federalDistrict' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_federalDistrict'),

            'regionFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_regionFiasId'),
            'regionKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_regionKladrId'),
            'regionIsoCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_regionIsoCode'),
            'regionWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_regionWithType'),
            'regionType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_regionType'),
            'regionTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_regionTypeFull'),
            'region' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_region'),

            'areaFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_areaFiasId'),
            'areaKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_areaKladrId'),
            'areaWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_areaWithType'),
            'areaType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_areaType'),
            'areaTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_areaTypeFull'),
            'area' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_area'),

            'subAreaFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_subAreaFiasId'),
            'subAreaKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_subAreaKladrId'),
            'subAreaWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_subAreaWithType'),
            'subAreaType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_subAreaType'),
            'subAreaTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_subAreaTypeFull'),
            'subArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_subArea'),

            'cityFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityFiasId'),
            'cityKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityKladrId'),
            'cityWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityWithType'),
            'cityType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityType'),
            'cityTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityTypeFull'),
            'city' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_city'),

            'cityDistrictFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityDistrictFiasId'),
            'cityDistrictWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityDistrictWithType'),
            'cityDistrictType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityDistrictType'),
            'cityDistrictTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityDistrictTypeFull'),
            'cityDistrict' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityDistrict'),

            'settlementFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_settlementFiasId'),
            'settlementKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_settlementKladrId'),
            'settlementWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_settlementWithType'),
            'settlementType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_settlementType'),
            'settlementTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_settlementTypeFull'),
            'settlement' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_settlement'),

            'streetFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_streetFiasId'),
            'streetKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_streetKladrId'),
            'streetWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_streetKladrId'),
            'streetType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_streetType'),
            'streetTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_streetTypeFull'),
            'street' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_street'),

            'steadFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_steadFiasId'),
            'steadKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_steadKladrId'),
            'steadType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_steadType'),
            'steadTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_steadTypeFull'),
            'stead' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_stead'),

            'houseFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_houseFiasId'),
            'houseKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_houseKladrId'),
            'houseType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_houseType'),
            'houseTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_houseTypeFull'),
            'house' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_house'),

            'blockType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_blockType'),
            'blockTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_blockTypeFull'),
            'block' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_block'),

            'flatFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_flatFiasId'),
            'flatType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_flatType'),
            'flatTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_flatTypeFull'),
            'flat' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_flat'),

            'roomFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_roomFiasId'),
            'roomType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_roomType'),
            'roomTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_roomTypeFull'),
            'room' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_room'),

            'postalBox' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_postalBox'),
            'fiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_fiasId'),
            'fiasLevel' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_fiasLevel'),
            'kladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_kladrId'),
            'geonameId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_geonameId'),
            'capitalMarker' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_capitalMarker'),
            'okato' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_okato'),
            'oktmo' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_oktmo'),
            'taxOffice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_taxOffice'),
            'taxOfficeLegal' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_taxOfficeLegal'),
            'taxHistoryValues' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_taxHistoryValues'),

            'geoLat' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_geoLat'),
            'geoLon' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_geoLon'),
            'qcGeo' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_qcGeo'),
            'fiasActualityState' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_fiasActualityState'),
            'cityArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_cityArea'),

            'beltwayHit' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_beltwayHit'),
            'beltwayDistance' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_beltwayDistance'),

            'steadCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_steadCadnum'),
            'houseCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_houseCadnum'),
            'flatCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_flatCadnum'),
            'roomCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_roomCadnum'),
            'flatArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_flatArea'),
            'squareMeterPrice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_squareMeterPrice'),
            'flatPrice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_flatPrice'),
            'timezone' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_timezone'),
            'metro' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_metro')
        ];
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/suggest/address/";
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_PRICE');
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ADDRESS_SUGGEST_DESCRIPTION');
    }
}