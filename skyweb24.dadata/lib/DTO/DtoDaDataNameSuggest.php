<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

/** @source https://dadata.ru/api/suggest/name/#response */
class DtoDaDataNameSuggest implements InterfaceDtoDaData
{
    public function __construct(
        public string|null $value = null,
        public string|null $unrestrictedValue = null,
        public string|null $surname = null,
        public string|null $name = null,
        public string|null $patronymic = null,
        /** @var $gender = ['MALE','FEMALE','UNKNOWN'] */
        public string|null $gender = null,
        /** @var $qc = [0,1] */
        public int|null    $qc = null,
    )
    {
    }

    public function getParams(): array
    {
        return [
            ['id' => 'count', 'type' => 'number', 'max' => 20, 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_PARAM_COUNT')],
            ['id' => 'gender', 'type' => 'string', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_PARAM_GENDER')],
            ['id' => 'parts', 'type' => 'array', 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_PARAM_PARTS')],
        ];
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_DESCRIPTION');
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/suggest/name/";
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_PRICE');
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_unrestrictedValue'),
            'surname' => Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_surname'),
            'name' => Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_name'),
            'patronymic' => Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_patronymic'),
            'gender' => Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_gender'),
            'qc' => Loc::getMessage('SKYWEB24_DADATA_NAME_SUGGEST_qc')
        ];
    }
}