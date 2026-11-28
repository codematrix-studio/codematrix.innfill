<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;
use Skyweb24\DaData\Interface\InterfaceDtoDaData;

class DtoDaDataEmailClean implements InterfaceDtoDaData
{
    public function __construct(
        public string|null $source = null,
        public string|null $email = null,
        public string|null $local = null,
        public string|null $domain = null,
        public string|null $type = null,
        public int|null $qc = null,
    )
    {
    }

    public function getParams(): array
    {
        return [];
    }

    public function getDocumentation(): string
    {
        return "https://dadata.ru/api/clean/email/";
    }

    public function getFields(): array
    {
        return [
            'source' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_CLEAN_source'),
            'email' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_CLEAN_email'),
            'local' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_CLEAN_local'),
            'domain' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_CLEAN_domain'),
            'type' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_CLEAN_type'),
            'qc' => Loc::getMessage('SKYWEB24_DADATA_EMAIL_CLEAN_qc')
        ];
    }

    public function getPrice(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_EMAIL_CLEAN_PRICE');
    }

    public function getDescription(): string
    {
        return Loc::getMessage('SKYWEB24_DADATA_EMAIL_CLEAN_DESCRIPTION');
    }

}