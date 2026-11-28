<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

class DtoDaDataBankFind implements InterfaceDtoDaData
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

        public string|null $cbrNamePayment = null,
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

    public function getParams(): array
    {
        return [];
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_unrestrictedValue'),
            'bic' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_bic'),
            'swift' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_swift'),
            'inn' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_inn'),
            'kpp' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_kpp'),
            'registrationNumber' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_registrationNumber'),
            'correspondentAccount' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_correspondentAccount'),
            'treasuryAccounts' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_treasuryAccounts'),

            'namePayment' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_namePayment'),
            'nameShort' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_nameShort'),

            'paymentCity' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_paymentCity'),

            'opfType' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_opfType'),

            'cbrNamePayment' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_cbrNamePayment'),
            'cbrBic' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_cbrBic'),
            'cbrAddress' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_cbrAddress'),

            'address' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_address'),

            'stateStatus' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_stateStatus'),
            'actualityDate' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_actualityDate'),
            'registrationDate' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_registrationDate'),
            'liquidationDate' => Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_liquidationDate'),
        ];
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_PRICE');
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_BANK_FIND_DESCRIPTION');
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/find-bank/";
    }
}