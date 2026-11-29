<?php

declare(strict_types=1);

namespace CodeMatrix\InnFill;

use InvalidArgumentException;

/**
 * Чистая логика нормализации и автоматического подбора сопоставления свойств.
 *
 * Класс не обращается к Bitrix и подходит для автономного тестирования.
 */
final class MappingResolver
{
    /** @var array<string, string> */
    public const FIELDS = [
        'inn' => 'ИНН',
        'name' => 'Название организации',
        'kpp' => 'КПП',
        'ogrn' => 'ОГРН',
        'address' => 'Юридический адрес',
    ];

    /** @var array<string, array{codes: array<int, string>, names: array<int, string>}> */
    private const ALIASES = [
        'inn' => [
            'codes' => ['INN'],
            'names' => ['ИНН'],
        ],
        'name' => [
            'codes' => ['COMPANY', 'COMPANY_NAME', 'ORGANIZATION', 'ORGANIZATION_NAME'],
            'names' => ['Название организации', 'Наименование организации', 'Компания', 'Организация'],
        ],
        'kpp' => [
            'codes' => ['KPP'],
            'names' => ['КПП'],
        ],
        'ogrn' => [
            'codes' => ['OGRN'],
            'names' => ['ОГРН'],
        ],
        'address' => [
            'codes' => ['ADDRESS_LEGAL', 'LEGAL_ADDRESS'],
            'names' => ['Юридический адрес', 'Адрес организации', 'Адрес юридический'],
        ],
    ];

    /**
     * Нормализует значения полей, полученные из административной формы.
     *
     * @param array<string, mixed> $mapping
     *
     * @return array<string, int>
     */
    public static function normalizeInput(array $mapping): array
    {
        $normalized = [];
        $propertyIds = [];

        foreach (self::FIELDS as $field => $label) {
            $rawId = $mapping[$field] ?? '';
            if ($rawId === '' || $rawId === null || $rawId === '0' || $rawId === 0) {
                continue;
            }

            if (!is_int($rawId) && !is_string($rawId)) {
                throw new InvalidArgumentException('Некорректный ID свойства для поля «' . $label . '».');
            }

            $propertyId = filter_var($rawId, FILTER_VALIDATE_INT);
            if ($propertyId === false || $propertyId < 1) {
                throw new InvalidArgumentException('Некорректный ID свойства для поля «' . $label . '».');
            }

            $normalized[$field] = $propertyId;
            $propertyIds[] = $propertyId;
        }

        if (count($propertyIds) !== count(array_unique($propertyIds))) {
            throw new InvalidArgumentException('Одно свойство заказа нельзя назначить нескольким полям DaData.');
        }

        return $normalized;
    }

    /**
     * Автоматически подбирает только однозначные совпадения.
     *
     * @param array<int, array{ID: int|string, NAME: string, CODE: string}> $properties
     *
     * @return array<string, int>
     */
    public static function suggest(array $properties): array
    {
        $suggested = [];
        $usedPropertyIds = [];

        foreach (self::ALIASES as $field => $fieldAliases) {
            $matches = [];

            foreach ($properties as $property) {
                $code = strtoupper(trim((string) $property['CODE']));
                if ($code !== '' && in_array($code, $fieldAliases['codes'], true)) {
                    $matches[(int) $property['ID']] = true;
                }
            }

            if ($matches === []) {
                foreach ($properties as $property) {
                    $name = self::normalizeName((string) $property['NAME']);
                    foreach ($fieldAliases['names'] as $alias) {
                        if ($name === self::normalizeName($alias)) {
                            $matches[(int) $property['ID']] = true;
                            break;
                        }
                    }
                }
            }

            $availableMatches = array_diff_key($matches, $usedPropertyIds);
            if (count($availableMatches) !== 1) {
                continue;
            }

            $propertyId = (int) array_key_first($availableMatches);
            $suggested[$field] = $propertyId;
            $usedPropertyIds[$propertyId] = true;
        }

        return $suggested;
    }

    /**
     * Нормализует название свойства для точного сравнения.
     */
    private static function normalizeName(string $name): string
    {
        $name = mb_strtolower(trim($name), 'UTF-8');
        $name = str_replace('ё', 'е', $name);

        return preg_replace('/[^a-zа-я0-9]+/u', '', $name) ?? '';
    }
}
