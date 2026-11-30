<?php

declare(strict_types=1);

require_once __DIR__ . '/../lib/InnValidator.php';
require_once __DIR__ . '/../lib/DadataResponse.php';
require_once __DIR__ . '/../lib/MappingResolver.php';

use CodeMatrix\InnFill\InnValidator;
use CodeMatrix\InnFill\DadataResponse;
use CodeMatrix\InnFill\MappingResolver;

$tests = [
    'valid legal entity INN' => ['7707083893', true],
    'valid individual entrepreneur INN' => ['500100732259', true],
    'invalid legal entity checksum' => ['7707083894', false],
    'invalid entrepreneur checksum' => ['500100732250', false],
    'too short' => ['770708389', false],
    'too long' => ['77070838931', false],
    'unsupported length' => ['12345678901', false],
    'non-numeric value' => ['abcdefghij', false],
    'letters mixed with valid INN are rejected' => ['abc7707083893xyz', false],
    'punctuation mixed with valid INN is rejected' => ['7707-083893', false],
    'leading whitespace is rejected' => [' 7707083893', false],
    'trailing whitespace is rejected' => ['7707083893 ', false],
    'empty value' => ['', false],
];

$languageFiles = [
    'Russian EventHandler translations' => __DIR__ . '/../lang/ru/lib/EventHandler.php',
    'English EventHandler translations' => __DIR__ . '/../lang/en/lib/EventHandler.php',
    'Russian Settings translations' => __DIR__ . '/../lang/ru/lib/Settings.php',
    'English Settings translations' => __DIR__ . '/../lang/en/lib/Settings.php',
    'Russian Dadata controller translations' => __DIR__ . '/../lang/ru/lib/Controller/Dadata.php',
    'English Dadata controller translations' => __DIR__ . '/../lang/en/lib/Controller/Dadata.php',
];

$failed = 0;
foreach ($languageFiles as $name => $path) {
    if (!is_file($path)) {
        fwrite(STDERR, sprintf("FAIL: %s language file is missing: %s\n", $name, $path));
        $failed++;
        continue;
    }

    fwrite(STDOUT, sprintf("PASS: %s\n", $name));
}

foreach ($tests as $name => [$inn, $expected]) {
    $actual = InnValidator::isValid($inn);
    if ($actual !== $expected) {
        fwrite(STDERR, sprintf("FAIL: %s (expected %s, got %s)\n", $name, var_export($expected, true), var_export($actual, true)));
        $failed++;
        continue;
    }

    fwrite(STDOUT, sprintf("PASS: %s\n", $name));
}

if ($failed > 0) {
    exit(1);
}


$responseTests = [
    'find by INN: valid organization' => [
        DadataResponse::normalizeByInn(['suggestions' => [[
            'value' => 'ООО Ромашка',
            'data' => ['inn' => '7707083893', 'kpp' => '770701001', 'ogrn' => '1027700132195',
                'address' => ['unrestricted_value' => 'Москва']],
        ]]]),
        ['status' => 'ok', 'data' => ['name' => 'ООО Ромашка', 'inn' => '7707083893',
            'kpp' => '770701001', 'ogrn' => '1027700132195', 'address' => 'Москва']],
    ],
    'find by INN: multiple organizations require explicit selection' => [
        DadataResponse::normalizeByInn(['suggestions' => [
            ['value' => 'ПАО Сбербанк', 'data' => [
                'inn' => '7707083893', 'kpp' => '7707083893', 'ogrn' => '1027700132195',
                'address' => ['unrestricted_value' => 'Москва, головной офис'],
            ]],
            ['value' => 'Сбербанк, дополнительный офис', 'data' => [
                'inn' => '7707083893', 'kpp' => '770743002', 'ogrn' => '1027700132195',
                'address' => ['unrestricted_value' => 'Москва, дополнительный офис'],
            ]],
        ]]),
        ['status' => 'multiple', 'suggestions' => [
            ['name' => 'ПАО Сбербанк', 'inn' => '7707083893', 'kpp' => '7707083893',
                'ogrn' => '1027700132195', 'address' => 'Москва, головной офис'],
            ['name' => 'Сбербанк, дополнительный офис', 'inn' => '7707083893', 'kpp' => '770743002',
                'ogrn' => '1027700132195', 'address' => 'Москва, дополнительный офис'],
        ]],
    ],
    'find by INN and KPP: exact branch is selected' => [
        DadataResponse::normalizeByInn(['suggestions' => [
            ['value' => 'ПАО Сбербанк', 'data' => [
                'inn' => '7707083893', 'kpp' => '7707083893', 'ogrn' => '1027700132195',
                'address' => ['unrestricted_value' => 'Москва, головной офис'],
            ]],
            ['value' => 'Сбербанк, дополнительный офис', 'data' => [
                'inn' => '7707083893', 'kpp' => '540602001', 'ogrn' => '1027700132195',
                'address' => ['unrestricted_value' => 'Новосибирск'],
            ]],
        ]], '540602001'),
        ['status' => 'ok', 'data' => ['name' => 'Сбербанк, дополнительный офис', 'inn' => '7707083893',
            'kpp' => '540602001', 'ogrn' => '1027700132195', 'address' => 'Новосибирск']],
    ],
    'find by INN and KPP: mismatched KPP is not returned' => [
        DadataResponse::normalizeByInn(['suggestions' => [[
            'value' => 'ПАО Сбербанк',
            'data' => ['inn' => '7707083893', 'kpp' => '7707083893'],
        ]]], '540602001'),
        ['status' => 'not_found'],
    ],
    'find by INN: no results' => [
        DadataResponse::normalizeByInn(['suggestions' => []]),
        ['status' => 'not_found'],
    ],
    'find by INN: malformed root' => [
        DadataResponse::normalizeByInn(null),
        ['status' => 'error', 'code' => 'INVALID_RESPONSE'],
    ],
    'find by INN: malformed company' => [
        DadataResponse::normalizeByInn(['suggestions' => [['value' => 'ООО Ромашка']]]),
        ['status' => 'error', 'code' => 'INVALID_RESPONSE'],
    ],
    'find by INN: optional values are empty when absent' => [
        DadataResponse::normalizeByInn(['suggestions' => [['value' => 'ИП Иванов', 'data' => []]]]),
        ['status' => 'ok', 'data' => ['name' => 'ИП Иванов', 'inn' => '', 'kpp' => '', 'ogrn' => '', 'address' => '']],
    ],
    'suggestions: valid and malformed entries' => [
        DadataResponse::normalizeSuggestions(['suggestions' => [
            ['value' => 'ООО Ромашка', 'data' => ['inn' => '7707083893',
                'address' => ['unrestricted_value' => 'Москва']]],
            ['value' => 'Некорректная запись'],
            ['value' => '', 'data' => []],
        ]]),
        ['status' => 'ok', 'suggestions' => [[
            'name' => 'ООО Ромашка', 'inn' => '7707083893', 'kpp' => '', 'ogrn' => '', 'address' => 'Москва',
        ]]],
    ],
    'suggestions: empty result' => [
        DadataResponse::normalizeSuggestions(['suggestions' => []]),
        ['status' => 'ok', 'suggestions' => []],
    ],
    'suggestions: malformed root' => [
        DadataResponse::normalizeSuggestions(['suggestions' => 'invalid']),
        ['status' => 'error', 'code' => 'INVALID_RESPONSE'],
    ],
    'suggestions: non-scalar fields are ignored' => [
        DadataResponse::normalizeSuggestions(['suggestions' => [[
            'value' => 'ООО Ромашка',
            'data' => ['inn' => ['unexpected'], 'address' => ['unrestricted_value' => new stdClass()]],
        ]]]),
        ['status' => 'ok', 'suggestions' => [[
            'name' => 'ООО Ромашка', 'inn' => '', 'kpp' => '', 'ogrn' => '', 'address' => '',
        ]]],
    ],
];


$mappingTests = [
    'mapping: supported fields are stable string keys' => [
        MappingResolver::FIELDS,
        ['inn', 'name', 'kpp', 'ogrn', 'address'],
    ],
    'mapping: normalize valid IDs and ignore empty values' => [
        MappingResolver::normalizeInput(['inn' => '12', 'name' => '', 'kpp' => 0]),
        ['inn' => 12],
    ],
    'mapping: reject duplicate property IDs' => [
        static function (): void {
            MappingResolver::normalizeInput(['inn' => '12', 'kpp' => 12]);
        },
        InvalidArgumentException::class,
    ],
    'mapping: reject invalid property ID' => [
        static function (): void {
            MappingResolver::normalizeInput(['inn' => '0x12']);
        },
        InvalidArgumentException::class,
    ],
    'mapping: reject boolean property ID' => [
        static function (): void {
            MappingResolver::normalizeInput(['inn' => true]);
        },
        InvalidArgumentException::class,
    ],
    'mapping: suggest by exact code' => [
        MappingResolver::suggest([
            ['ID' => 10, 'NAME' => 'Реквизит 1', 'CODE' => 'INN'],
            ['ID' => 11, 'NAME' => 'Реквизит 2', 'CODE' => 'KPP'],
        ]),
        ['inn' => 10, 'kpp' => 11],
    ],
    'mapping: fall back to normalized Russian name' => [
        MappingResolver::suggest([
            ['ID' => 20, 'NAME' => 'ЮРИДИЧЁСКИЙ   АДРЕС', 'CODE' => ''],
        ]),
        ['address' => 20],
    ],
    'mapping: ambiguous name is not suggested' => [
        MappingResolver::suggest([
            ['ID' => 30, 'NAME' => 'ИНН', 'CODE' => ''],
            ['ID' => 31, 'NAME' => 'ИНН', 'CODE' => ''],
        ]),
        [],
    ],
    'mapping: one property is not reused for multiple fields' => [
        MappingResolver::suggest([
            ['ID' => 40, 'NAME' => 'ИНН', 'CODE' => ''],
        ]),
        ['inn' => 40],
    ],
];

foreach ($mappingTests as $name => [$actual, $expected]) {
    if (is_callable($actual)) {
        try {
            $actual();
            $actual = null;
        } catch (Throwable $exception) {
            $actual = get_class($exception);
        }
    }

    if ($actual !== $expected) {
        fwrite(STDERR, sprintf("FAIL: %s (expected %s, got %s)\n", $name, var_export($expected, true), var_export($actual, true)));
        $failed++;
        continue;
    }

    fwrite(STDOUT, sprintf("PASS: %s\n", $name));
}

$httpErrorTests = [
    'HTTP 401' => [401, 'API_KEY_REJECTED'],
    'HTTP 403' => [403, 'API_KEY_REJECTED'],
    'HTTP 429' => [429, 'API_RATE_LIMIT'],
    'HTTP 500' => [500, 'SERVICE_UNAVAILABLE'],
    'HTTP 503' => [503, 'SERVICE_UNAVAILABLE'],
    'HTTP 400' => [400, 'HTTP_ERROR'],
];

foreach ($httpErrorTests as $name => [$status, $expected]) {
    $actual = DadataResponse::getHttpErrorCode($status);
    if ($actual !== $expected) {
        fwrite(STDERR, sprintf("FAIL: %s (expected %s, got %s)\n", $name, $expected, $actual));
        $failed++;
        continue;
    }

    fwrite(STDOUT, sprintf("PASS: %s\n", $name));
}

foreach ($responseTests as $name => [$actual, $expected]) {
    if ($actual !== $expected) {
        fwrite(STDERR, sprintf("FAIL: %s (expected %s, got %s)\n", $name, var_export($expected, true), var_export($actual, true)));
        $failed++;
        continue;
    }

    fwrite(STDOUT, sprintf("PASS: %s\n", $name));
}

if ($failed > 0) {
    exit(1);
}

fwrite(STDOUT, sprintf("All %d tests passed.\n", count($languageFiles) + count($tests) + count($responseTests) + count($httpErrorTests) + count($mappingTests)));
