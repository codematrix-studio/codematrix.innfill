<?php

namespace Skyweb24\DaData\Aggregator;

use Skyweb24\DaData\DTO\DtoDaDataAddressClean;
use Skyweb24\DaData\DTO\DtoDaDataAddressFind;
use Skyweb24\DaData\DTO\DtoDaDataAddressSuggest;
use Skyweb24\DaData\DTO\DtoDaDataBankFind;
use Skyweb24\DaData\DTO\DtoDaDataBankSuggest;
use Skyweb24\DaData\DTO\DtoDaDataEmailClean;
use Skyweb24\DaData\DTO\DtoDaDataEmailSuggest;
use Skyweb24\DaData\DTO\DtoDaDataNameClean;
use Skyweb24\DaData\DTO\DtoDaDataNameSuggest;
use Skyweb24\DaData\DTO\DtoDaDataOrganizationFindAffiliated;
use Skyweb24\DaData\DTO\DtoDaDataOrganizationFindByEmail;
use Skyweb24\DaData\DTO\DtoDaDataOrganizationFindById;
use Skyweb24\DaData\DTO\DtoDaDataOrganizationSuggest;
use Skyweb24\DaData\DTO\DtoDaDataPhoneClean;

class AggregatorDaDataActionsByGroup {
    public function handle(): array
    {
        $groups = [
            'address' => [
                DtoDaDataAddressClean::class,
                DtoDaDataAddressFind::class,
                DtoDaDataAddressSuggest::class
            ],
            'bank' => [
                DtoDaDataBankFind::class,
                DtoDaDataBankSuggest::class
            ],
            'name' => [
                DtoDaDataNameClean::class,
                DtoDaDataNameSuggest::class
            ],
            'organization' => [
                DtoDaDataOrganizationFindById::class,
                DtoDaDataOrganizationSuggest::class,
                DtoDaDataOrganizationFindAffiliated::class,
                DtoDaDataOrganizationFindByEmail::class
            ],
            'phone' => [
                DtoDaDataPhoneClean::class
            ],
            'email' => [
                DtoDaDataEmailClean::class,
                DtoDaDataEmailSuggest::class
            ]
        ];

        foreach($groups as $classes) {
            foreach($classes as $className) {
                $class = new $className;
                $keyParts = explode('DtoDaData', $className);
                $keyParts = preg_split('/(?=[A-Z])/',$keyParts[1]);
                $key = strtolower($keyParts[1]).":".strtolower($keyParts[2]);
                for($i = 3; $i < count($keyParts); $i++) {
                    $key .= $keyParts[$i];
                }
                $result[$key] = [
                    'price' => $class->getPrice(),
                    'documentation' => $class->getDocumentation(),
                    'description' => $class->getDescription()
                ];
            }
        }

        return $result ?? [];
    }
}