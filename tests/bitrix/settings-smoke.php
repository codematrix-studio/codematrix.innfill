<?php

declare(strict_types=1);

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use CodeMatrix\InnFill\MappingResolver;
use CodeMatrix\InnFill\Settings;

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Этот сценарий предназначен только для CLI.\n");
    exit(1);
}

$documentRoot = realpath($argv[1] ?? '');
$siteId = (string) ($argv[2] ?? '');
$personTypeId = filter_var($argv[3] ?? null, FILTER_VALIDATE_INT);

if (
    $documentRoot === false
    || !is_file($documentRoot . '/bitrix/modules/main/include/prolog_before.php')
    || $siteId === ''
    || $personTypeId === false
    || $personTypeId < 1
) {
    fwrite(
        STDERR,
        "Использование: php tests/bitrix/settings-smoke.php <DOCUMENT_ROOT> <SITE_ID> <PERSON_TYPE_ID>\n"
    );
    exit(2);
}

$_SERVER['DOCUMENT_ROOT'] = $documentRoot;
require $documentRoot . '/bitrix/modules/main/include/prolog_before.php';

$failures = 0;

/**
 * Выводит результат одной проверки и учитывает ошибки.
 */
$check = static function (string $name, bool $passed, string $details = '') use (&$failures): void {
    $status = $passed ? 'PASS' : 'FAIL';
    fwrite(
        $passed ? STDOUT : STDERR,
        sprintf("[%s] %s%s\n", $status, $name, $details !== '' ? ': ' . $details : '')
    );

    if (!$passed) {
        $failures++;
    }
};

try {
    $check('Модуль Sale доступен', Loader::includeModule('sale'));
    $check('Модуль INNFILL доступен', Loader::includeModule('codematrix.innfill'));

    if ($failures > 0) {
        exit(1);
    }

    $sites = Settings::getSites();
    $siteIds = array_column($sites, 'LID');
    $check('Сайт существует и активен', in_array($siteId, $siteIds, true), $siteId);

    $personTypes = Settings::getPersonTypes($siteId);
    $personTypeIds = array_column($personTypes, 'ID');
    $check(
        'Тип плательщика назначен сайту',
        in_array($personTypeId, $personTypeIds, true),
        (string) $personTypeId
    );

    if ($failures > 0) {
        exit(1);
    }

    $properties = Settings::getOrderProperties($personTypeId);
    $propertyIds = array_map('intval', array_column($properties, 'ID'));
    $check(
        'Sale API возвращает свойства выбранного типа',
        $properties !== [],
        sprintf('найдено: %d', count($properties))
    );
    $check(
        'ID свойств уникальны',
        count($propertyIds) === count(array_unique($propertyIds))
    );

    $adminMapping = Settings::getMappingForAdmin($siteId, $personTypeId);
    $publicMapping = Settings::getMapping($siteId, $personTypeId);

    // Проверяем исходное значение опции, а не только результат Settings:
    // getMappingForAdmin() намеренно отбрасывает устаревшие и некорректные ID.
    $storedValue = Option::getRealValue(
        Settings::MODULE_ID,
        'mapping_' . $personTypeId,
        $siteId
    );
    $storedMappingIsValid = true;

    if ($storedValue !== null) {
        try {
            if (!is_string($storedValue)) {
                $storedMappingIsValid = false;
            } else {
                $decodedMapping = json_decode($storedValue, true, 512, JSON_THROW_ON_ERROR);
                if (!is_array($decodedMapping)) {
                    $storedMappingIsValid = false;
                } else {
                    $normalizedStoredMapping = MappingResolver::normalizeInput($decodedMapping);
                    $unknownFields = array_diff(
                        array_keys($decodedMapping),
                        array_keys(Settings::MAPPING_FIELDS)
                    );

                    $storedMappingIsValid = $unknownFields === []
                        && count($normalizedStoredMapping) === count($decodedMapping);

                    foreach ($normalizedStoredMapping as $propertyId) {
                        $storedMappingIsValid = $storedMappingIsValid
                            && in_array($propertyId, $propertyIds, true);
                    }

                    $storedMappingIsValid = $storedMappingIsValid
                        && $normalizedStoredMapping === $adminMapping;
                }
            }
        } catch (Throwable $exception) {
            $storedMappingIsValid = false;
        }
    }

    $check(
        'Исходное сохранённое сопоставление корректно',
        $storedMappingIsValid,
        $storedValue === null ? 'настройка ещё не сохранена' : ''
    );

    foreach ([
        'Сопоставление административной формы' => $adminMapping,
        'Итоговое сопоставление публичной части' => $publicMapping,
    ] as $name => $mapping) {
        $valid = count($mapping) === count(array_unique($mapping));
        foreach ($mapping as $propertyId) {
            $valid = $valid && in_array((int) $propertyId, $propertyIds, true);
        }

        $check($name . ' содержит только свойства выбранного типа', $valid);
    }

    try {
        Settings::saveMapping($siteId, $personTypeId, ['inn' => (string) PHP_INT_MAX]);
        $check('Сохранение несуществующего ID отклоняется', false);
    } catch (InvalidArgumentException $exception) {
        $check('Сохранение несуществующего ID отклоняется', true);
    }

    $invalidPersonTypeId = max($personTypeIds) + 1000000;
    try {
        Settings::saveMapping($siteId, $invalidPersonTypeId, []);
        $check('Сохранение для чужого типа плательщика отклоняется', false);
    } catch (InvalidArgumentException $exception) {
        $check('Сохранение для чужого типа плательщика отклоняется', true);
    }
} catch (Throwable $exception) {
    fwrite(STDERR, '[ERROR] ' . get_class($exception) . ': ' . $exception->getMessage() . "\n");
    exit(1);
}

if ($failures > 0) {
    fwrite(STDERR, sprintf("Проверка завершилась с ошибками: %d.\n", $failures));
    exit(1);
}

fwrite(STDOUT, "Проверка интеграции с Bitrix Sale API завершена. Настройки не изменялись.\n");
