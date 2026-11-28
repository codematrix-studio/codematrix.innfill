<?php

namespace Skyweb24\DaData\DTO;

use Bitrix\Main\Localization\Loc;

class DtoDaDataError {
    public function __construct(
        public int|null $httpResponseCode = null,
        public string|null $description = null
    )
    {
    }

    public function getDescription($httpResponseCode)
    {
        switch($httpResponseCode) {
            case 200:
                return Loc::getMessage('e200');
            case 400:
                return Loc::getMessage('e400');
            case 401:
                return Loc::getMessage('e401');
            case 403:
                return Loc::getMessage('e403');
            case 405:
                return Loc::getMessage('e405');
            case 413:
                return Loc::getMessage('e413');
            case 429:
                return Loc::getMessage('e429');
        }
        if($httpResponseCode >= 500) {
            return Loc::getMessage('e500');
        }
        return "";
    }
}