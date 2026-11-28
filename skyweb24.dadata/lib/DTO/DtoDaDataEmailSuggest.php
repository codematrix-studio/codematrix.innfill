<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

/** @source https://dadata.ru/api/suggest/email/#response */
class DtoDaDataEmailSuggest implements InterfaceDtoDaData
{
    public function __construct(
        public string|null $value = null,
        public string|null $unrestrictedValue = null,
        public string|null $local = null,
        public string|null $domain = null
    )
    {
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/suggest/email/";
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_EMAIL_SUGGEST_PRICE');
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_EMAIL_SUGGEST_DESCRIPTION');
    }

    public function getParams(): array
    {
        return [
            ['id' => 'count', 'type' => 'number', 'max' => 20, 'required' => false, 'label' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_SUGGEST_PARAM_COUNT')],
        ];
    }

    public function getFields(): array
    {
        return [
            'value' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_SUGGEST_value'),
            'unrestrictedValue' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_SUGGEST_unrestrictedValue'),
            'local' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_SUGGEST_local'),
            'domain' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_SUGGEST_domain')
        ];
    }
}