<?php

declare(strict_types=1);

require_once __DIR__ . '/../lib/InnValidator.php';
require_once __DIR__ . '/../lib/DadataResponse.php';

use CodeMatrix\InnFill\InnValidator;
use CodeMatrix\InnFill\DadataResponse;

$tests = [
    'valid legal entity INN' => ['7707083893', true],
    'valid individual entrepreneur INN' => ['500100732259', true],
    'invalid legal entity checksum' => ['7707083894', false],
    'invalid entrepreneur checksum' => ['500100732250', false],
    'too short' => ['770708389', false],
    'too long' => ['77070838931', false],
    'unsupported length' => ['12345678901', false],
    'non-numeric value' => ['abcdefghij', false],
    'empty value' => ['', false],
];

$failed = 0;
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
    'find by INN: no results' => [
        DadataResponse::normalizeByInn(['suggestions' => []]),
        ['status' => 'not_found'],
    ],
    'find by INN: malformed root' => [
        DadataResponse::normalizeByInn(null),
        ['status' => 'error', 'message' => 'DaData вернула некорректный ответ'],
    ],
    'find by INN: malformed company' => [
        DadataResponse::normalizeByInn(['suggestions' => [['value' => 'ООО Ромашка']]]),
        ['status' => 'error', 'message' => 'DaData вернула некорректный ответ'],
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
        ['status' => 'error', 'message' => 'DaData вернула некорректный ответ'],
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

fwrite(STDOUT, sprintf("All %d tests passed.\n", count($tests) + count($responseTests)));
