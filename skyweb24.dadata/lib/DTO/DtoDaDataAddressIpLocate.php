<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

class DtoDaDataAddressIpLocate implements InterfaceDtoDaData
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
        return [];
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_unrestrictedValue'),
            'postalCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_postalCode'),
            'country' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_country'),
            'countryIsoCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_countryIsoCode'),
            'federalDistrict' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_federalDistrict'),

            'regionFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_regionFiasId'),
            'regionKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_regionKladrId'),
            'regionIsoCode' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_regionIsoCode'),
            'regionWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_regionWithType'),
            'regionType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_regionType'),
            'regionTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_regionTypeFull'),
            'region' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_region'),

            'areaFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_areaFiasId'),
            'areaKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_areaKladrId'),
            'areaWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_areaWithType'),
            'areaType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_areaType'),
            'areaTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_areaTypeFull'),
            'area' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_area'),

            'subAreaFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_subAreaFiasId'),
            'subAreaKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_subAreaKladrId'),
            'subAreaWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_subAreaWithType'),
            'subAreaType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_subAreaType'),
            'subAreaTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_subAreaTypeFull'),
            'subArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_subArea'),

            'cityFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityFiasId'),
            'cityKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityKladrId'),
            'cityWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityWithType'),
            'cityType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityType'),
            'cityTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityTypeFull'),
            'city' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_city'),

            'cityDistrictFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityDistrictFiasId'),
            'cityDistrictWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityDistrictWithType'),
            'cityDistrictType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityDistrictType'),
            'cityDistrictTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityDistrictTypeFull'),
            'cityDistrict' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityDistrict'),

            'settlementFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_settlementFiasId'),
            'settlementKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_settlementKladrId'),
            'settlementWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_settlementWithType'),
            'settlementType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_settlementType'),
            'settlementTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_settlementTypeFull'),
            'settlement' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_settlement'),

            'streetFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_streetFiasId'),
            'streetKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_streetKladrId'),
            'streetWithType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_streetKladrId'),
            'streetType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_streetType'),
            'streetTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_streetTypeFull'),
            'street' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_street'),

            'steadFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_steadFiasId'),
            'steadKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_steadKladrId'),
            'steadType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_steadType'),
            'steadTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_steadTypeFull'),
            'stead' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_stead'),

            'houseFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_houseFiasId'),
            'houseKladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_houseKladrId'),
            'houseType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_houseType'),
            'houseTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_houseTypeFull'),
            'house' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_house'),

            'blockType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_blockType'),
            'blockTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_blockTypeFull'),
            'block' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_block'),

            'flatFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_flatFiasId'),
            'flatType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_flatType'),
            'flatTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_flatTypeFull'),
            'flat' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_flat'),

            'roomFiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_roomFiasId'),
            'roomType' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_roomType'),
            'roomTypeFull' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_roomTypeFull'),
            'room' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_room'),

            'postalBox' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_postalBox'),
            'fiasId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_fiasId'),
            'fiasLevel' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_fiasLevel'),
            'kladrId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_kladrId'),
            'geonameId' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_geonameId'),
            'capitalMarker' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_capitalMarker'),
            'okato' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_okato'),
            'oktmo' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_oktmo'),
            'taxOffice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_taxOffice'),
            'taxOfficeLegal' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_taxOfficeLegal'),
            'taxHistoryValues' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_taxHistoryValues'),

            'geoLat' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_geoLat'),
            'geoLon' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_geoLon'),
            'qcGeo' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_qcGeo'),
            'fiasActualityState' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_fiasActualityState'),
            'cityArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_cityArea'),

            'beltwayHit' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_beltwayHit'),
            'beltwayDistance' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_beltwayDistance'),

            'steadCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_steadCadnum'),
            'houseCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_houseCadnum'),
            'flatCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_flatCadnum'),
            'roomCadnum' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_roomCadnum'),
            'flatArea' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_flatArea'),
            'squareMeterPrice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_squareMeterPrice'),
            'flatPrice' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_flatPrice'),
            'timezone' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_timezone'),
            'metro' => Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_metro')
        ];
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_DESCRIPTION');
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/iplocate/";
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ADDRESS_IPLOCATE_PRICE');
    }
}