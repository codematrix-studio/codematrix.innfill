<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

/** @source https://dadata.ru/api/suggest/email/#response */
class DtoDaDataOrganizationFind implements InterfaceDtoDaData
{
    public function __construct(
        public string|null $value = null,
        public string|null $unrestrictedValue = null,
        public string|null $inn = null,
        public string|null $kpp = null,
        public string|null $orgn = null,
        public string|null $orgnDate = null,
        public string|null $hid = null,
        public string|null $type = null,

        public string|null $nameFullWithOpf = null,
        public string|null $nameShortWithOpf = null,
        public string|null $nameFull = null,
        public string|null $nameShort = null,

        public string|null $fioSurname = null,
        public string|null $fioName = null,
        public string|null $fioPatronymic = null,

        public string|null $okato = null,
        public string|null $oktmo = null,
        public string|null $okpo = null,
        public string|null $okogu = null,
        public string|null $okfs = null,
        public string|null $okved = null,
        public string|null $okvedType = null,

        public string|null $opfCode = null,
        public string|null $opfFull = null,
        public string|null $opfShort = null,
        public string|null $opfType = null,

        public string|null $managementName = null,
        public string|null $managementPost = null,

        public string|null $branchCount = null,
        public string|null $branchType = null,

        public string|null $addressValue = null,
        public string|null $addressUnrestrictedValue = null,

        public string|null $stateActualityDate = null,
        public string|null $stateRegistrationDate = null,
        public string|null $stateLiquidationDate = null,
        public string|null $stateStatus = null,
        public string|null $stateCode = null,

        public string|null $employeeCount = null,
        public string|null $financeTaxSystem = null,

        public string|null $authoritiesFtsRegistrationType = null,
        public string|null $authoritiesFtsRegistrationCode = null,
        public string|null $authoritiesFtsRegistrationName = null,
        public string|null $authoritiesFtsRegistrationAddress = null,
        public string|null $authoritiesFtsReportType = null,
        public string|null $authoritiesFtsReportCode = null,
        public string|null $authoritiesFtsReportName = null,
        public string|null $authoritiesFtsReportAddress = null,
        public string|null $authoritiesPfType = null,
        public string|null $authoritiesPfCode = null,
        public string|null $authoritiesPfName = null,
        public string|null $authoritiesPfAddress = null,
        public string|null $authoritiesSifType = null,
        public string|null $authoritiesSifCode = null,
        public string|null $authoritiesSifName = null,
        public string|null $authoritiesSifAddress = null,

        public string|null $citizenshipCodeNumeric = null,
        public string|null $citizenshipCodeAlpha3 = null,
        public string|null $citizenshipNameFull = null,
        public string|null $citizenshipNameShort = null
    )
    {
    }

    public function getParams(): array
    {
        return [
            ['id' => 'count', 'type' => 'number', 'required' => false, 'max' => 300, 'label' => Loc::getMessage('PARAM_COUNT')],
//            ['id' => 'kpp', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('PARAM_KPP')],
            ['id' => 'branch_type', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('PARAM_BRANCH_TYPE')],
            ['id' => 'organization_type', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('PARAM_ORGANIZATION_TYPE')],
            ['id' => 'status', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('PARAM_STATUS')],
        ];
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/find-party/";
    }

    public function getDescription(): string
    {
        return Loc::getMessage('DESCRIPTION');
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('value'),
            'unrestrictedValue' => Loc::getMessage('unrestrictedValue'),
            'inn' => Loc::getMessage('inn'),
            'kpp' => Loc::getMessage('kpp'),
            'orgn' => Loc::getMessage('orgn'),
            'orgnDate' => Loc::getMessage('orgnDate'),
            'hid' => Loc::getMessage('hid'),
            'type' => Loc::getMessage('type'),

            'nameFullWithOpf' => Loc::getMessage('nameFullWithOpf'),
            'nameShortWithOpf' => Loc::getMessage('nameShortWithOpf'),
            'nameFull' => Loc::getMessage('nameFull'),
            'nameShort' => Loc::getMessage('nameShort'),

            'fioSurname' => Loc::getMessage('fioSurname'),
            'fioName' => Loc::getMessage('fioName'),
            'fioPatronymic' => Loc::getMessage('fioPatronymic'),

            'okato' => Loc::getMessage('okato'),
            'oktmo' => Loc::getMessage('oktmo'),
            'okpo' => Loc::getMessage('okpo'),
            'okogu' => Loc::getMessage('okogu'),
            'okfs' => Loc::getMessage('okfs'),
            'okved' => Loc::getMessage('okved'),
            'okvedType' => Loc::getMessage('okvedType'),

            'opfCode' => Loc::getMessage('opfCode'),
            'opfFull' => Loc::getMessage('opfFull'),
            'opfShort' => Loc::getMessage('opfShort'),
            'opfType' => Loc::getMessage('opfType'),

            'managementName' => Loc::getMessage('managementName'),
            'managementPost' => Loc::getMessage('managementPost'),

            'branchCount' => Loc::getMessage('branchCount'),
            'branchType' => Loc::getMessage('branchType'),

            'addressValue' => Loc::getMessage('addressValue'),
            'addressUnrestrictedValue' => Loc::getMessage('addressUnrestrictedValue'),

            'stateActualityDate' => Loc::getMessage('stateActualityDate'),
            'stateRegistrationDate' => Loc::getMessage('stateRegistrationDate'),
            'stateLiquidationDate' => Loc::getMessage('stateLiquidationDate'),
            'stateStatus' => Loc::getMessage('stateStatus'),
            'stateCode' => Loc::getMessage('stateCode'),

            'employeeCount' => Loc::getMessage('employeeCount'),
            'financeTaxSystem' => Loc::getMessage('financeTaxSystem'),

            'authorities' => Loc::getMessage('authorities'),
            'authoritiesFtsRegistrationType' => Loc::getMessage('authoritiesFtsRegistrationType'),
            'authoritiesFtsRegistrationCode' => Loc::getMessage('authoritiesFtsRegistrationCode'),
            'authoritiesFtsRegistrationName' => Loc::getMessage('authoritiesFtsRegistrationName'),
            'authoritiesFtsRegistrationAddress' => Loc::getMessage('authoritiesFtsRegistrationAddress'),
            'authoritiesFtsReportType' => Loc::getMessage('authoritiesFtsReportType'),
            'authoritiesFtsReportCode' => Loc::getMessage('authoritiesFtsReportCode'),
            'authoritiesFtsReportName' => Loc::getMessage('authoritiesFtsReportName'),
            'authoritiesFtsReportAddress' => Loc::getMessage('authoritiesFtsReportAddress'),
            'authoritiesPfType' => Loc::getMessage('authoritiesPfType'),
            'authoritiesPfCode' => Loc::getMessage('authoritiesPfCode'),
            'authoritiesPfName' => Loc::getMessage('authoritiesPfName'),
            'authoritiesPfAddress' => Loc::getMessage('authoritiesPfAddress'),
            'authoritiesSifType' => Loc::getMessage('authoritiesSifType'),
            'authoritiesSifCode' => Loc::getMessage('authoritiesSifCode'),
            'authoritiesSifName' => Loc::getMessage('authoritiesSifName'),
            'authoritiesSifAddress' => Loc::getMessage('authoritiesSifAddress'),

            'citizenshipCodeNumeric' => Loc::getMessage('citizenshipCodeNumeric'),
            'citizenshipCodeAlpha3' => Loc::getMessage('citizenshipCodeAlpha3'),
            'citizenshipNameFull' => Loc::getMessage('citizenshipNameFull'),
            'citizenshipNameShort' => Loc::getMessage('citizenshipNameShort')
        ];
    }

    public function getPrice(): string
    {
        return Loc::getMessage('PRICE');
    }
}