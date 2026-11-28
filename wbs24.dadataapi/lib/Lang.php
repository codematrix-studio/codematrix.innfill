<?php
namespace Wbs24\Dadataapi; 

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

class Lang 
{
    public function getLangPhrases() 
    {
        Loc::loadMessages(__FILE__);
        $suffix = strtoupper(basename(dirname(__DIR__, 1)));

        $langPhrases = [
            'INN' => Loc::getMessage($suffix.".INN"),
            'BIC' => Loc::getMessage($suffix.".BIC"),
            'POSTAL_ADRESS' => Loc::getMessage($suffix.".POSTAL_ADRESS"),
            'COINCIDES_WITH_LEGAL' => Loc::getMessage($suffix.".COINCIDES_WITH_LEGAL"),
            'COMPANY_NAME' => Loc::getMessage($suffix.".COMPANY_NAME"),
            'LEGAL_ADDRESS' => Loc::getMessage($suffix.".LEGAL_ADDRESS"),
            'FACTUAL_ADDRESS' => Loc::getMessage($suffix.".FACTUAL_ADDRESS"),
            'OKPO' => Loc::getMessage($suffix.".OKPO"),
            'OGRN_OGRNIP' => Loc::getMessage($suffix.".OGRN_OGRNIP"),
            'OKVED' => Loc::getMessage($suffix.".OKVED"),
            'GENERAL_DIRECTOR_FULL_NAME' => Loc::getMessage($suffix.".GENERAL_DIRECTOR_FULL_NAME"),
            'KPP' => Loc::getMessage($suffix.".KPP"),
            'BANK' => Loc::getMessage($suffix.".BANK"),
            'CORRESPONDENT_ACCOUNT' => Loc::getMessage($suffix.".CORRESPONDENT_ACCOUNT"),
            'UNDEFINED' => Loc::getMessage($suffix.".UNDEFINED"),
        ];

        return $langPhrases;
    }
}