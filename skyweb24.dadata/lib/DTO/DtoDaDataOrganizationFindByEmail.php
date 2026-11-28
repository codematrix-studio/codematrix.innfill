<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

/** @source https://dadata.ru/api/find-company/by-email/#response */
class DtoDaDataOrganizationFindByEmail implements InterfaceDtoDaData
{
    public function __construct(
        public string|null $value = null,
        public string|null $unrestrictedValue = null,

        public string|null $emailSource = null,
        public string|null $emailType = null,
        public string|null $emailLocal = null,
        public string|null $emailDomain = null,

        public string|null $companyDomain = null,
        public string|null $companyName = null,
        public string|null $companyInn = null,
        public string|null $companyOgrn = null,
        public string|null $companyOkved = null,
        public string|null $companyOkvedName = null,
        public string|null $companyEmployeeCount = null,
        public string|null $companyIncome = null,
        public string|null $companyCity = null,
        public string|null $companyTimezone = null,
    )
    {
    }

    public function getParams(): array
    {
        return [];
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/find-company/by-email/";
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_DESCRIPTION');
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_unrestrictedValue'),

            'emailSource' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_emailSource'),
            'emailType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_emailType'),
            'emailLocal' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_emailLocal'),
            'emailDomain' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_emailDomain'),

            'companyDomain' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_companyDomain'),
            'companyName' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_companyName'),
            'companyInn' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_companyInn'),
            'companyOgrn' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_companyOgrn'),
            'companyOkved' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_companyOkved'),
            'companyOkvedName' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_companyOkvedName'),
            'companyEmployeeCount' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_companyEmployeeCount'),
            'companyIncome' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_companyIncome'),
            'companyCity' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_companyCity'),
            'companyTimezone' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_companyTimezone'),
        ];
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYEMAIL_PRICE');
    }
}