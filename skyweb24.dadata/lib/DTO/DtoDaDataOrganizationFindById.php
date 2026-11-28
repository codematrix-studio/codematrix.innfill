<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

/** @source https://dadata.ru/api/suggest/email/#response */
class DtoDaDataOrganizationFindById implements InterfaceDtoDaData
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
            ['id' => 'count', 'type' => 'number', 'required' => false, 'max' => 300, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_PARAM_COUNT')],
//            ['id' => 'kpp', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_PARAM_KPP')],
            ['id' => 'branch_type', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_PARAM_BRANCH_TYPE')],
            ['id' => 'organization_type', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_PARAM_ORGANIZATION_TYPE')],
            ['id' => 'status', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_PARAM_STATUS')],
        ];
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/find-party/";
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_DESCRIPTION');
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_unrestrictedValue'),
            'inn' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_inn'),
            'kpp' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_kpp'),
            'orgn' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_orgn'),
            'orgnDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_orgnDate'),
            'hid' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_hid'),
            'type' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_type'),

            'nameFullWithOpf' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_nameFullWithOpf'),
            'nameShortWithOpf' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_nameShortWithOpf'),
            'nameFull' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_nameFull'),
            'nameShort' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_nameShort'),

            'fioSurname' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_fioSurname'),
            'fioName' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_fioName'),
            'fioPatronymic' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_fioPatronymic'),

            'okato' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_okato'),
            'oktmo' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_oktmo'),
            'okpo' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_okpo'),
            'okogu' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_okogu'),
            'okfs' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_okfs'),
            'okved' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_okved'),
            'okvedType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_okvedType'),

            'opfCode' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_opfCode'),
            'opfFull' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_opfFull'),
            'opfShort' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_opfShort'),
            'opfType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_opfType'),

            'managementName' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_managementName'),
            'managementPost' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_managementPost'),

            'branchCount' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_branchCount'),
            'branchType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_branchType'),

            'addressValue' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_addressValue'),
            'addressUnrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_addressUnrestrictedValue'),

            'stateActualityDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_stateActualityDate'),
            'stateRegistrationDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_stateRegistrationDate'),
            'stateLiquidationDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_stateLiquidationDate'),
            'stateStatus' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_stateStatus'),
            'stateCode' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_stateCode'),

            'employeeCount' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_employeeCount'),
            'financeTaxSystem' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_financeTaxSystem'),

            'authorities' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authorities'),
            'authoritiesFtsRegistrationType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesFtsRegistrationType'),
            'authoritiesFtsRegistrationCode' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesFtsRegistrationCode'),
            'authoritiesFtsRegistrationName' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesFtsRegistrationName'),
            'authoritiesFtsRegistrationAddress' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesFtsRegistrationAddress'),
            'authoritiesFtsReportType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesFtsReportType'),
            'authoritiesFtsReportCode' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesFtsReportCode'),
            'authoritiesFtsReportName' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesFtsReportName'),
            'authoritiesFtsReportAddress' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesFtsReportAddress'),
            'authoritiesPfType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesPfType'),
            'authoritiesPfCode' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesPfCode'),
            'authoritiesPfName' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesPfName'),
            'authoritiesPfAddress' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesPfAddress'),
            'authoritiesSifType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesSifType'),
            'authoritiesSifCode' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesSifCode'),
            'authoritiesSifName' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesSifName'),
            'authoritiesSifAddress' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_authoritiesSifAddress'),

            'citizenshipCodeNumeric' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_citizenshipCodeNumeric'),
            'citizenshipCodeAlpha3' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_citizenshipCodeAlpha3'),
            'citizenshipNameFull' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_citizenshipNameFull'),
            'citizenshipNameShort' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_citizenshipNameShort')
        ];
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDBYID_PRICE');
    }
}