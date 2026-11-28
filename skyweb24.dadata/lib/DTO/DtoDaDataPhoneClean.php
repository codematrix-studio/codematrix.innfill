<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

class DtoDaDataPhoneClean implements InterfaceDtoDaData
{
    public function __construct(
        public string|null $source = null,
        public string|null $type = null,
        public string|null $phone = null,
        public string|null $countryCode = null,
        public string|null $cityCode = null,
        public string|null $number = null,
        public string|null $extension = null,
        public string|null $provider = null,
        public string|null $country = null,
        public string|null $region = null,
        public string|null $city = null,
        public string|null $timezone = null,
        public string|null $qcConflict = null,
        public string|null $qc = null,
    )
    {
    }

    public function getParams(): array
    {
        return [];
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/clean/phone/";
    }

    public function getFields(): array
    {
        return [
            'source' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_source'),
            'type' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_type'),
            'phone' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_phone'),
            'countryCode' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_countryCode'),
            'cityCode' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_cityCode'),
            'number' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_number'),
            'extension' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_extension'),
            'provider' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_provider'),
            'country' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_country'),
            'region' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_region'),
            'city' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_city'),
            'timezone' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_timezone'),
            'qc_conflict' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_qc_conflict'),
            'qc' => Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_qc')
        ];
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_PRICE');
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_PHONE_CLEAN_DESCRIPTION');
    }

}