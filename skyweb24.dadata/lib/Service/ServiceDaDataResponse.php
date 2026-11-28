<?php

namespace Skyweb24\DaData\Service;

use Skyweb24\DaData\DTO\DtoDaDataError;

class ServiceDaDataResponse {
    public function processError($httpResponseCode): DtoDaDataError
    {
        return new DtoDaDataError(
            $httpResponseCode,
            (new DtoDaDataError())->getDescription($httpResponseCode)
        );
    }
}