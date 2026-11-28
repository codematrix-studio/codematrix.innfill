<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

class DtoDaDataBankSuggest implements InterfaceDtoDaData
{
    public function __construct(
        public string|null $value = null,
        public string|null $unrestrictedValue = null,
        public string|null $bic = null,
        public string|null $swift = null,
        public string|null $inn = null,
        public string|null $kpp = null,
        public string|null $registrationNumber = null,
        public string|null $correspondentAccount = null,
        public array|null  $treasuryAccounts = null,

        public string|null $namePayment = null,
        public string|null $nameShort = null,

        public string|null $paymentCity = null,

        public string|null $opfType = null,

        public string|null  $cbrNamePayment = null,
        public string|null $cbrBic = null,
        public array|null  $cbrAddress = null,

        public array|null  $address = null,

        public string|null $stateStatus = null,
        public string|null $actualityDate = null,
        public string|null $registrationDate = null,
        public string|null $liquidationDate = null
    )
    {
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_PRICE');
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/suggest/bank/";
    }

    public function getParams(): array
    {
        return [
            ['id' => 'count', 'type' => 'number', 'max' => 20, 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_PARAM_COUNT')],
            ['id' => 'status', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_PARAM_STATUS')],
            ['id' => 'bank_type', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_PARAM_BANK_TYPE')],
            ['id' => 'bank_locations', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_PARAM_BANK_LOCATIONS')],
            ['id' => 'bank_locations_boost', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_PARAM_BANK_LOCATIONS_BOOST')],
        ];
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_unrestrictedValue'),
            'bic' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_bic'),
            'swift' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_swift'),
            'inn' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_inn'),
            'kpp' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_kpp'),
            'registrationNumber' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_registrationNumber'),
            'correspondentAccount' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_correspondentAccount'),
            'treasuryAccounts' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_treasuryAccounts'),

            'namePayment' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_namePayment'),
            'nameShort' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_nameShort'),

            'paymentCity' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_paymentCity'),

            'opfType' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_opfType'),

            'cbrNamePayment' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_cbrNamePayment'),
            'cbrBic' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_cbrBic'),
            'cbrAddress' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_cbrAddress'),

            'address' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_address'),

            'stateStatus' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_stateStatus'),
            'actualityDate' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_actualityDate'),
            'registrationDate' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_registrationDate'),
            'liquidationDate' => Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_liquidationDate'),
        ];
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_BANK_SUGGEST_DESCRIPTION');
    }
}