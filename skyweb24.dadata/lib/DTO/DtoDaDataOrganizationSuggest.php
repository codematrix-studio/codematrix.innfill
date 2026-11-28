<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

/** @source https://dadata.ru/api/suggest/email/#response */
class DtoDaDataOrganizationSuggest implements InterfaceDtoDaData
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

        public bool|null   $invalid = null
    )
    {
    }

    public function getParams(): array
    {
        return [
            ['id' => 'count', 'type' => 'number', 'required' => false, 'max' => 300, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_PARAM_COUNT')],
//            ['id' => 'kpp', 'type' => 'string', 'required' => false, 'label' => Loc::self::getMessage('PARAM_KPP')],
            ['id' => 'organization_type', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_PARAM_ORGANIZATION_TYPE')],
            ['id' => 'status', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_PARAM_STATUS')],
            ['id' => 'okved', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_PARAM_OKVED')],
            ['id' => 'locations', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_PARAM_LOCATIONS')],
            ['id' => 'locations_boost', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_PARAM_LOCATIONS_BOOST')],
        ];
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/suggest/party/";
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_DESCRIPTION');
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_unrestrictedValue'),
            'inn' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_inn'),
            'kpp' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_kpp'),
            'orgn' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_orgn'),
            'orgnDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_orgnDate'),
            'hid' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_hid'),
            'type' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_type'),

            'nameFullWithOpf' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_nameFullWithOpf'),
            'nameShortWithOpf' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_nameShortWithOpf'),
            'nameFull' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_nameFull'),
            'nameShort' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_nameShort'),

            'fioSurname' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_fioSurname'),
            'fioName' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_fioName'),
            'fioPatronymic' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_fioPatronymic'),

            'okato' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_okato'),
            'oktmo' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_oktmo'),
            'okpo' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_okpo'),
            'okogu' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_okogu'),
            'okfs' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_okfs'),
            'okved' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_okved'),
            'okvedType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_okvedType'),

            'opfCode' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_opfCode'),
            'opfFull' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_opfFull'),
            'opfShort' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_opfShort'),
            'opfType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_opfType'),

            'managementName' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_managementName'),
            'managementPost' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_managementPost'),

            'branchCount' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_branchCount'),
            'branchType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_branchType'),

            'addressValue' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_addressValue'),
            'addressUnrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_addressUnrestrictedValue'),

            'stateActualityDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_stateActualityDate'),
            'stateRegistrationDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_stateRegistrationDate'),
            'stateLiquidationDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_stateLiquidationDate'),
            'stateStatus' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_stateStatus'),
            'stateCode' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_stateCode'),

            'invalid' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_invalid')
        ];
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_SUGGEST_PRICE');
    }
}