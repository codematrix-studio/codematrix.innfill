<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

/** @source https://dadata.ru/api/find-affiliated/#response */
class DtoDaDataOrganizationFindAffiliated implements InterfaceDtoDaData
{
    public function __construct(
        public string|null $value = null,
        public string|null $unrestrictedValue = null,
        public string|null $inn = null,
        public string|null $kpp = null,
        public string|null $orgn = null,
        public string|null $hid = null,
        public string|null $type = null,

        public string|null $okato = null,
        public string|null $oktmo = null,
        public string|null $okpo = null,
        public string|null $okogu = null,
        public string|null $okfs = null,
        public string|null $okved = null,
        public string|null $okvedType = null,

        public string|null $branchCount = null,
        public string|null $branchType = null,

        public string|null $addressValue = null,

        public string|null $stateActualityDate = null,
        public string|null $stateRegistrationDate = null,
        public string|null $stateLiquidationDate = null,
        public string|null $stateStatus = null,
        public string|null $stateCode = null,

        public bool|null $invalid = null
    )
    {
    }

    public function getParams(): array
    {
        return [
            ['id' => 'count', 'type' => 'number', 'required' => false, 'max' => 300, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_PARAM_COUNT')],
//            ['id' => 'kpp', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_PARAM_KPP')],
            ['id' => 'scope', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_PARAM_SCOPE')]
        ];
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/find-affiliated/";
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_DESCRIPTION');
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_unrestrictedValue'),
            'inn' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_inn'),
            'kpp' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_kpp'),
            'orgn' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_orgn'),
            'hid' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_hid'),
            'type' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_type'),

            'okato' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_okato'),
            'oktmo' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_oktmo'),
            'okpo' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_okpo'),
            'okogu' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_okogu'),
            'okfs' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_okfs'),
            'okved' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_okved'),
            'okvedType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_okvedType'),

            'branchCount' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_branchCount'),
            'branchType' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_branchType'),

            'addressValue' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_addressValue'),

            'stateActualityDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_stateActualityDate'),
            'stateRegistrationDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_stateRegistrationDate'),
            'stateLiquidationDate' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_stateLiquidationDate'),
            'stateStatus' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_stateStatus'),
            'stateCode' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_stateCode'),

            'invalid' => Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_invalid')
        ];
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_ORGANIZATION_FINDAFFILIATED_PRICE');
    }
}