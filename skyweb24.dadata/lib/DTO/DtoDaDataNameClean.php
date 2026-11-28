<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

/** @source https://dadata.ru/api/suggest/name/#response */
class DtoDaDataNameClean implements InterfaceDtoDaData
{
    public function __construct(
        public string|null $source = null,
        public string|null $result = null,
        public string|null $resultGenitive = null,
        public string|null $resultDative = null,
        public string|null $resultAblative = null,
        public string|null $surname = null,
        public string|null $name = null,
        public string|null $patronymic = null,
        /** @var $gender = ['MALE','FEMALE','UNKNOWN'] */
        public string|null $gender = null,
        /** @var $qc = [0,1] */
        public int|null $qc = null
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
            'source' => Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_source'),
            'result' => Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_result'),
            'resultGenitive' => Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_resultGenitive'),
            'resultDative' => Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_resultDative'),
            'resultAblative' => Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_resultAblative'),
            'surname' => Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_surname'),
            'name' => Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_name'),
            'patronymic' => Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_patronymic'),
            'gender' => Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_gender'),
            'qc' => Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_qc'),
        ];
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_DESCRIPTION');
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/clean/name/";
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_NAME_CLEAN_PRICE');
    }
}