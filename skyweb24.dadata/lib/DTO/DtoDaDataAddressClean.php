<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

class DtoDaDataAddressClean implements InterfaceDtoDaData
{
    /** @source https://dadata.ru/api/clean/address/#response */
    public function __construct(
        public string|null $source = null,
        public string|null $result = null,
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

        public string|null $cityFiasId = null,
        public string|null $cityKladrId = null,
        public string|null $cityWithType = null,
        public string|null $cityType = null,
        public string|null $cityTypeFull = null,
        public string|null $city = null,
        public string|null $cityArea = null,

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
        public string|null $steadCadnum = null,
        public string|null $steadType = null,
        public string|null $steadTypeFull = null,
        public string|null $stead = null,

        public string|null $houseFiasId = null,
        public string|null $houseKladrId = null,
        public string|null $houseCadnum = null,
        public string|null $houseType = null,
        public string|null $houseTypeFull = null,
        public string|null $house = null,

        public string|null $blockType = null,
        public string|null $blockTypeFull = null,
        public string|null $block = null,

        public string|null $entrance = null,
        public string|null $floor = null,

        public string|null $flatFiasId = null,
        public string|null $flatCadnum = null,
        public string|null $flatType = null,
        public string|null $flatTypeFull = null,
        public string|null $flat = null,
        public string|null $flatArea = null,

        public string|null $squareMeterPrice = null,
        public string|null $flatPrice = null,
        public string|null $postalBox = null,

        public string|null $fiasId = null,
        public string|null $fiasLevel = null,
        public string|null $fiasActualityState = null,
        public string|null $kladrId = null,
        public string|null $capitalMarker = null,
        public string|null $okato = null,
        public string|null $oktmo = null,
        public string|null $taxOffice = null,
        public string|null $taxOfficeLegal = null,

        public string|null $timezone = null,
        public string|null $geoLat = null,
        public string|null $geoLon = null,

        public string|null $beltwayHit = null,
        public string|null $beltwayDistance = null,

        public string|null $qcGeo = null,
        public string|null $qcComplete = null,
        public string|null $qcHouse = null,
        public string|null $qc = null,

        public string|null $unparsedParts = null,
        public array|null $metro = null,
    )
    {
    }

    public function getParams(): array
    {
        return [];
    }

    public function getFields(): array
    {
        return [
            'source' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_source'),
            'result' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_result'),
            'postalCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_postalCode'),
            'country' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_country'),
            'countryIsoCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_countryIsoCode'),
            'federalDistrict' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_federalDistrict'),

            'regionFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_regionFiasId'),
            'regionKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_regionKladrId'),
            'regionIsoCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_regionIsoCode'),
            'regionWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_regionWithType'),
            'regionType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_regionType'),
            'regionTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_regionTypeFull'),
            'region' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_region'),

            'areaFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_areaFiasId'),
            'areaKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_areaKladrId'),
            'areaWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_areaWithType'),
            'areaType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_areaType'),
            'areaTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_areaTypeFull'),
            'area' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_area'),

            'cityFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityFiasId'),
            'cityKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityKladrId'),
            'cityWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityWithType'),
            'cityType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityType'),
            'cityTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityTypeFull'),
            'city' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_city'),
            'cityArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityArea'),

            'cityDistrictFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityDistrictFiasId'),
            'cityDistrictWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityDistrictWithType'),
            'cityDistrictType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityDistrictType'),
            'cityDistrictTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityDistrictTypeFull'),
            'cityDistrict' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_cityDistrict'),

            'settlementFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_settlementFiasId'),
            'settlementKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_settlementKladrId'),
            'settlementWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_settlementWithType'),
            'settlementType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_settlementType'),
            'settlementTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_settlementTypeFull'),
            'settlement' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_settlement'),

            'streetFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_streetFiasId'),
            'streetKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_streetKladrId'),
            'streetWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_streetWithType'),
            'streetType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_streetType'),
            'streetTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_streetTypeFull'),
            'street' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_street'),

            'steadFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_steadFiasId'),
            'steadKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_steadKladrId'),
            'steadCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_steadCadnum'),
            'steadType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_steadType'),
            'steadTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_steadTypeFull'),
            'stead' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_stead'),

            'houseFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_houseFiasId'),
            'houseKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_houseKladrId'),
            'houseCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_houseCadnum'),
            'houseType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_houseType'),
            'houseTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_houseTypeFull'),
            'house' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_house'),

            'blockType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_blockType'),
            'blockTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_blockTypeFull'),
            'block' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_block'),

            'entrance' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_entrance'),
            'floor' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_floor'),

            'flatFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_flatFiasId'),
            'flatCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_flatCadnum'),
            'flatType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_flatType'),
            'flatTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_flatTypeFull'),
            'flat' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_flat'),
            'flatArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_flatArea'),

            'squareMeterPrice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_squareMeterPrice'),
            'flatPrice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_flatPrice'),
            'postalBox' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_postalBox'),

            'fiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_fiasId'),
            'fiasLevel' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_fiasLevel'),
            'fiasActualityState' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_fiasActualityState'),
            'kladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_kladrId'),
            'capitalMarker' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_capitalMarker'),
            'okato' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_okato'),
            'oktmo' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_oktmo'),

            'taxOffice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_taxOffice'),
            'taxOfficeLegal' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_taxOfficeLegal'),

            'timezone' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_timezone'),
            'geoLat' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_geoLat'),
            'geoLon' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_geoLon'),

            'beltwayHit' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_beltwayHit'),
            'beltwayDistance' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_beltwayDistance'),

            'qcGeo' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_qcGeo'),
            'qcComplete' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_qcComplete'),
            'qcHouse' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_qcHouse'),
            'qc' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_qc'),

            'unusedParts' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_unusedParts'),
            'metro' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_metro'),
        ];
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/clean/address/";
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_DESCRIPTION');
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ADDRESS_CLEAN_PRICE');
    }
}