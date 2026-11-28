<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

class DtoDaDataAddressFind implements InterfaceDtoDaData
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
            ['id' => 'count', 'type' => 'number', 'max' => 20, 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_PARAM_AMOUNT')],
            ['id' => 'language', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_PARAM_LANGUAGE')],
        ];
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_unrestrictedValue'),
            'postalCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_postalCode'),
            'country' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_country'),
            'countryIsoCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_countryIsoCode'),
            'federalDistrict' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_federalDistrict'),

            'regionFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_regionFiasId'),
            'regionKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_regionKladrId'),
            'regionIsoCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_regionIsoCode'),
            'regionWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_regionWithType'),
            'regionType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_regionType'),
            'regionTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_regionTypeFull'),
            'region' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_region'),

            'areaFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_areaFiasId'),
            'areaKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_areaKladrId'),
            'areaWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_areaWithType'),
            'areaType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_areaType'),
            'areaTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_areaTypeFull'),
            'area' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_area'),

            'subAreaFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_subAreaFiasId'),
            'subAreaKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_subAreaKladrId'),
            'subAreaWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_subAreaWithType'),
            'subAreaType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_subAreaType'),
            'subAreaTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_subAreaTypeFull'),
            'subArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_subArea'),

            'cityFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityFiasId'),
            'cityKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityKladrId'),
            'cityWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityWithType'),
            'cityType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityType'),
            'cityTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityTypeFull'),
            'city' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_city'),

            'cityDistrictFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityDistrictFiasId'),
            'cityDistrictWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityDistrictWithType'),
            'cityDistrictType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityDistrictType'),
            'cityDistrictTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityDistrictTypeFull'),
            'cityDistrict' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityDistrict'),

            'settlementFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_settlementFiasId'),
            'settlementKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_settlementKladrId'),
            'settlementWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_settlementWithType'),
            'settlementType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_settlementType'),
            'settlementTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_settlementTypeFull'),
            'settlement' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_settlement'),

            'streetFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_streetFiasId'),
            'streetKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_streetKladrId'),
            'streetWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_streetKladrId'),
            'streetType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_streetType'),
            'streetTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_streetTypeFull'),
            'street' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_street'),

            'steadFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_steadFiasId'),
            'steadKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_steadKladrId'),
            'steadType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_steadType'),
            'steadTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_steadTypeFull'),
            'stead' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_stead'),

            'houseFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_houseFiasId'),
            'houseKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_houseKladrId'),
            'houseType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_houseType'),
            'houseTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_houseTypeFull'),
            'house' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_house'),

            'blockType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_blockType'),
            'blockTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_blockTypeFull'),
            'block' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_block'),

            'flatFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_flatFiasId'),
            'flatType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_flatType'),
            'flatTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_flatTypeFull'),
            'flat' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_flat'),

            'roomFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_roomFiasId'),
            'roomType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_roomType'),
            'roomTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_roomTypeFull'),
            'room' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_room'),

            'postalBox' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_postalBox'),
            'fiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_fiasId'),
            'fiasLevel' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_fiasLevel'),
            'kladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_kladrId'),
            'geonameId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_geonameId'),
            'capitalMarker' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_capitalMarker'),
            'okato' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_okato'),
            'oktmo' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_oktmo'),
            'taxOffice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_taxOffice'),
            'taxOfficeLegal' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_taxOfficeLegal'),
            'taxHistoryValues' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_taxHistoryValues'),

            'geoLat' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_geoLat'),
            'geoLon' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_geoLon'),
            'qcGeo' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_qcGeo'),
            'fiasActualityState' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_fiasActualityState'),
            'cityArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_cityArea'),

            'beltwayHit' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_beltwayHit'),
            'beltwayDistance' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_beltwayDistance'),

            'steadCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_steadCadnum'),
            'houseCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_houseCadnum'),
            'flatCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_flatCadnum'),
            'roomCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_roomCadnum'),
            'flatArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_flatArea'),
            'squareMeterPrice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_squareMeterPrice'),
            'flatPrice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_flatPrice'),
            'timezone' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_timezone'),
            'metro' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_FIND_metro')
        ];
    }

    public function getDescription(): string
    {
        return Loc::getMessage("SKYWEB24_DADATA_ADDRESS_FIND_DESCRIPTION");
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/find-address/";
    }

    public function getPrice(): string
    {
        return Loc::getMessage("SKYWEB24_DADATA_ADDRESS_FIND_PRICE");
    }
}