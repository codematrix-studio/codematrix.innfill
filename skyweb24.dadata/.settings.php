<?php
if (\Bitrix\Main\Loader::IncludeModule('skyweb24.dadata')) {
    return [
        'controllers' => [
            'value' => [
                'namespaces' => [
                    '\\Skyweb24\\DaData\\Controller' => 'api',
                ],
            ],
            'readonly' => true,
        ],
        'services' => [
            'value' => [
                \Skyweb24\DaData\Core\Service\Api\Client::class => [
                    "className"         => \Skyweb24\DaData\Core\Service\Api\Client::class,
                    "constructorParams" => static function () {

                        $httpClient = new Bitrix\Main\Web\HttpClient();
                        $httpClient->setHeader('Content-Type', "application/json");
                        $httpClient->setTimeout(120);

                        return [
                            $httpClient,
                            (new \Bitrix\Main\License)->getKey(),
                            "skyweb24.dadata",
                            $_SERVER['SERVER_NAME']
                        ];
                    },
                ],
            ]
        ]
    ];
}
return [];