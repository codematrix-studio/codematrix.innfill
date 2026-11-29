<?php

declare(strict_types=1);

namespace CodeMatrix\InnFill;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\SiteTable;
use Bitrix\Sale\Internals\OrderPropsTable;
use Bitrix\Sale\Internals\PersonTypeSiteTable;
use Bitrix\Sale\Internals\PersonTypeTable;
use InvalidArgumentException;

Loc::loadMessages(__FILE__);

/**
 * Управляет настройками автозаполнения по сайтам и типам плательщиков.
 */
final class Settings
{
    public const MODULE_ID = 'codematrix.innfill';

    /** @var array<int, string> Поддерживаемые текстовые типы свойств заказа. */
    private const SUPPORTED_PROPERTY_TYPES = ['STRING', 'TEXT', 'TEXTAREA'];

    /** @var array<int, string> Ключи полей DaData, доступные для сопоставления. */
    public const MAPPING_FIELDS = MappingResolver::FIELDS;

    /**
     * Возвращает настройки сайта с поддержкой старых глобальных параметров.
     *
     * @return array{enabled: bool, api_key: string, has_site_api_key: bool}
     */
    public static function getSiteSettings(string $siteId): array
    {
        self::assertSiteExists($siteId);

        $enabled = Option::getRealValue(self::MODULE_ID, 'enabled', $siteId);
        $apiKey = Option::getRealValue(self::MODULE_ID, 'dadata_api_key', $siteId);

        return [
            'enabled' => ($enabled ?? Option::get(self::MODULE_ID, 'enabled', 'Y')) === 'Y',
            'api_key' => (string) ($apiKey ?? Option::get(self::MODULE_ID, 'dadata_api_key', '')),
            'has_site_api_key' => $apiKey !== null,
        ];
    }

    /**
     * Сохраняет настройки сайта. Пустой ключ не затирает существующий.
     */
    public static function saveSiteSettings(
        string $siteId,
        bool $enabled,
        string $apiKey = '',
        bool $clearApiKey = false
    ): void {
        self::assertSiteExists($siteId);

        Option::set(self::MODULE_ID, 'enabled', $enabled ? 'Y' : 'N', $siteId);

        if ($clearApiKey) {
            // Пустое сайт-значение намеренно перекрывает старый глобальный ключ.
            Option::set(self::MODULE_ID, 'dadata_api_key', '', $siteId);
        } elseif (trim($apiKey) !== '') {
            Option::set(self::MODULE_ID, 'dadata_api_key', trim($apiKey), $siteId);
        }
    }

    /**
     * Возвращает API-ключ с учётом сайта и обратной совместимости.
     */
    public static function getApiKey(string $siteId): string
    {
        return self::getSiteSettings($siteId)['api_key'];
    }

    /**
     * Возвращает сопоставление реквизитов для типа плательщика.
     *
     * @return array<string, int>
     */
    public static function getMapping(string $siteId, int $personTypeId): array
    {
        return self::getMappingInternal($siteId, $personTypeId, true);
    }

    /**
     * Возвращает сохранённое сопоставление с необязательным автоподбором незаполненных полей.
     *
     * @return array<string, int>
     */
    private static function getMappingInternal(
        string $siteId,
        int $personTypeId,
        bool $includeSuggestions
    ): array {
        if (!self::isPersonTypeAvailableOnSite($siteId, $personTypeId)) {
            return [];
        }

        $value = Option::getRealValue(
            self::MODULE_ID,
            self::getMappingOptionName($personTypeId),
            $siteId
        );

        // Если настройки ещё не сохранялись, публичная часть использует автоподбор.
        if ($value === null) {
            return $includeSuggestions ? MappingResolver::suggest(self::getOrderProperties($personTypeId)) : [];
        }

        $mapping = [];
        if (is_string($value) && $value !== '') {
            try {
                $decoded = json_decode($value, true, 512, JSON_THROW_ON_ERROR);
                $mapping = is_array($decoded) ? $decoded : [];
            } catch (\JsonException $exception) {
                $mapping = [];
            }
        }

        // Сначала подбираем незаполненные поля автоматически, затем применяем
        // сохранённые значения администратора. Ручные назначения всегда главнее.
        $suggested = $includeSuggestions ? MappingResolver::suggest(self::getOrderProperties($personTypeId)) : [];
        $configuredIds = [];
        foreach (self::MAPPING_FIELDS as $field => $label) {
            $configuredId = filter_var($mapping[$field] ?? null, FILTER_VALIDATE_INT);
            if ($configuredId !== false && $configuredId > 0) {
                $configuredIds[] = $configuredId;
            }
        }

        $result = [];
        foreach ($suggested as $field => $propertyId) {
            if (!in_array($propertyId, $configuredIds, true)) {
                $result[$field] = $propertyId;
            }
        }

        foreach (self::MAPPING_FIELDS as $field => $label) {
            $propertyId = filter_var($mapping[$field] ?? null, FILTER_VALIDATE_INT);
            if ($propertyId !== false && $propertyId > 0) {
                $result[$field] = $propertyId;
            }
        }

        if ($result === []) {
            return [];
        }

        // Повторное использование одного свойства делает сопоставление неоднозначным.
        if (count($result) !== count(array_unique($result))) {
            return [];
        }

        // Не используем устаревшие ID, если свойство удалили, отключили
        // или перенесли на другой тип плательщика.
        $properties = OrderPropsTable::getList([
            'select' => ['ID'],
            'filter' => [
                '@ID' => array_values($result),
                '=PERSON_TYPE_ID' => $personTypeId,
                '=ACTIVE' => 'Y',
                '@TYPE' => self::SUPPORTED_PROPERTY_TYPES,
                '=MULTIPLE' => 'N',
            ],
        ])->fetchAll();

        $validIds = array_fill_keys(
            array_map('intval', array_column($properties, 'ID')),
            true
        );

        foreach ($result as $field => $propertyId) {
            if (!isset($validIds[$propertyId])) {
                unset($result[$field]);
            }
        }

        return $result;
    }

    /**
     * Возвращает только сохранённое сопоставление для административной формы.
     *
     * Автоматические предложения используются исключительно в публичной части,
     * когда для сайта и типа плательщика ещё не сохранены настройки.
     *
     * @return array<string, int>
     */
    public static function getMappingForAdmin(string $siteId, int $personTypeId): array
    {
        if (!self::isPersonTypeAvailableOnSite($siteId, $personTypeId)) {
            return [];
        }

        $storedMapping = Option::getRealValue(
            self::MODULE_ID,
            self::getMappingOptionName($personTypeId),
            $siteId
        );

        if ($storedMapping === null) {
            return [];
        }

        return self::getMappingInternal($siteId, $personTypeId, false);
    }

    /**
     * Проверяет и сохраняет сопоставление свойств заказа.
     *
     * @param array<string, mixed> $mapping
     */
    public static function saveMapping(string $siteId, int $personTypeId, array $mapping): void
    {
        self::assertSiteExists($siteId);

        if (!self::isPersonTypeAvailableOnSite($siteId, $personTypeId)) {
            throw new InvalidArgumentException((string) Loc::getMessage('CODEMATRIX_INNFILL_SETTINGS_PERSON_TYPE_SITE_MISMATCH'));
        }

        try {
            $normalized = MappingResolver::normalizeInput($mapping);
        } catch (InvalidArgumentException $exception) {
            $errorCode = $exception->getMessage();

            if (str_starts_with($errorCode, 'INVALID_PROPERTY_ID:')) {
                $field = substr($errorCode, strlen('INVALID_PROPERTY_ID:'));
                $fieldLabel = Loc::getMessage('CODEMATRIX_INNFILL_FIELD_' . strtoupper($field));
                $message = str_replace('#FIELD#', (string) $fieldLabel, (string) Loc::getMessage('CODEMATRIX_INNFILL_SETTINGS_INVALID_PROPERTY_ID'));
                throw new InvalidArgumentException($message, 0, $exception);
            }

            if ($errorCode === 'DUPLICATE_PROPERTY_ID') {
                throw new InvalidArgumentException((string) Loc::getMessage('CODEMATRIX_INNFILL_SETTINGS_DUPLICATE_PROPERTY'), 0, $exception);
            }

            throw $exception;
        }
        $propertyIds = array_values($normalized);

        if ($propertyIds !== []) {
            $properties = OrderPropsTable::getList([
                'select' => ['ID'],
                'filter' => [
                    '@ID' => $propertyIds,
                    '=PERSON_TYPE_ID' => $personTypeId,
                    '=ACTIVE' => 'Y',
                    '@TYPE' => self::SUPPORTED_PROPERTY_TYPES,
                    '=MULTIPLE' => 'N',
                ],
            ])->fetchAll();

            $validIds = array_map('intval', array_column($properties, 'ID'));
            sort($validIds);
            $expectedIds = $propertyIds;
            sort($expectedIds);

            if ($validIds !== $expectedIds) {
                throw new InvalidArgumentException(
                    (string) Loc::getMessage('CODEMATRIX_INNFILL_SETTINGS_INVALID_PROPERTY')
                );
            }
        }

        Option::set(
            self::MODULE_ID,
            self::getMappingOptionName($personTypeId),
            json_encode($normalized, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            $siteId
        );
    }

    /**
     * Возвращает разрешённые пути страниц оформления заказа.
     *
     * Для старых установок без отдельной настройки сохраняются стандартные пути.
     *
     * @return array<int, string>
     */
    public static function getOrderPaths(string $siteId): array
    {
        self::assertSiteExists($siteId);

        $value = Option::getRealValue(self::MODULE_ID, 'order_paths', $siteId);
        if ($value === null) {
            return ['/personal/order/make', '/order'];
        }

        if (!is_string($value) || trim($value) === '') {
            return [];
        }

        $paths = preg_split('/\\R/u', $value) ?: [];

        return array_values(array_unique(array_filter(array_map(
            static fn (string $path): string => self::normalizeOrderPath(trim($path)),
            $paths
        ))));
    }

    /**
     * Сохраняет список разрешённых путей страниц оформления заказа.
     *
     * @throws InvalidArgumentException Если путь не является абсолютным URL-путём.
     */
    public static function saveOrderPaths(string $siteId, string $paths): void
    {
        self::assertSiteExists($siteId);

        $normalized = [];
        foreach (preg_split('/\\R/u', $paths) ?: [] as $path) {
            $path = trim($path);
            if ($path === '') {
                continue;
            }

            if (
                $path[0] !== '/'
                || parse_url($path, PHP_URL_PATH) !== $path
                || str_contains($path, '?')
                || str_contains($path, '#')
                || str_contains($path, '*')
            ) {
                throw new InvalidArgumentException(
                    (string) Loc::getMessage('CODEMATRIX_INNFILL_SETTINGS_INVALID_ORDER_PATH')
                );
            }

            $normalizedPath = self::normalizeOrderPath($path);
            if ($normalizedPath !== '') {
                $normalized[] = $normalizedPath;
            }
        }

        Option::set(
            self::MODULE_ID,
            'order_paths',
            implode("\n", array_values(array_unique($normalized))),
            $siteId
        );
    }

    /**
     * Нормализует путь оформления заказа для сравнения.
     */
    private static function normalizeOrderPath(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        $path = preg_replace('~/index\\.php$~i', '', $path) ?? $path;
        $path = rtrim($path, '/');

        return $path === '' ? '/' : $path;
    }

    /**
     * Возвращает активные сайты системы.
     *
     * @return array<int, array{LID: string, NAME: string}>
     */
    public static function getSites(): array
    {
        return SiteTable::getList([
            'select' => ['LID', 'NAME'],
            'filter' => ['=ACTIVE' => 'Y'],
            'order' => ['SORT' => 'ASC', 'LID' => 'ASC'],
        ])->fetchAll();
    }

    /**
     * Возвращает активные типы плательщиков, назначенные сайту.
     *
     * @return array<int, array{ID: int, NAME: string}>
     */
    public static function getPersonTypes(string $siteId): array
    {
        self::assertSaleModule();

        $relations = PersonTypeSiteTable::getList([
            'select' => ['PERSON_TYPE_ID'],
            'filter' => ['=SITE_ID' => $siteId],
        ])->fetchAll();

        $ids = array_values(array_unique(array_map(
            'intval',
            array_column($relations, 'PERSON_TYPE_ID')
        )));

        if ($ids === []) {
            return [];
        }

        $types = PersonTypeTable::getList([
            'select' => ['ID', 'NAME'],
            'filter' => [
                '@ID' => $ids,
                '=ACTIVE' => 'Y',
            ],
            'order' => ['SORT' => 'ASC', 'ID' => 'ASC'],
        ])->fetchAll();

        return array_map(
            static fn (array $type): array => [
                'ID' => (int) $type['ID'],
                'NAME' => (string) $type['NAME'],
            ],
            $types
        );
    }

    /**
     * Возвращает активные свойства заказа выбранного типа плательщика.
     *
     * @return array<int, array{ID: int, NAME: string, CODE: string, TYPE: string}>
     */
    public static function getOrderProperties(int $personTypeId): array
    {
        self::assertSaleModule();

        $properties = OrderPropsTable::getList([
            'select' => ['ID', 'NAME', 'CODE', 'TYPE'],
            'filter' => [
                '=PERSON_TYPE_ID' => $personTypeId,
                '=ACTIVE' => 'Y',
                '@TYPE' => self::SUPPORTED_PROPERTY_TYPES,
                '=MULTIPLE' => 'N',
            ],
            'order' => ['SORT' => 'ASC', 'ID' => 'ASC'],
        ])->fetchAll();

        return array_map(
            static fn (array $property): array => [
                'ID' => (int) $property['ID'],
                'NAME' => (string) $property['NAME'],
                'CODE' => (string) $property['CODE'],
                'TYPE' => (string) $property['TYPE'],
            ],
            $properties
        );
    }

    /**
     * Проверяет принадлежность типа плательщика сайту.
     */
    public static function isPersonTypeAvailableOnSite(string $siteId, int $personTypeId): bool
    {
        self::assertSiteExists($siteId);
        self::assertSaleModule();

        return PersonTypeSiteTable::getList([
            'select' => ['PERSON_TYPE_ID'],
            'filter' => [
                '=SITE_ID' => $siteId,
                '=PERSON_TYPE_ID' => $personTypeId,
            ],
            'limit' => 1,
        ])->fetch() !== false;
    }

    /**
     * Проверяет существование сайта.
     */
    private static function assertSiteExists(string $siteId): void
    {
        if ($siteId === '' || SiteTable::getById($siteId)->fetch() === false) {
            throw new InvalidArgumentException((string) Loc::getMessage('CODEMATRIX_INNFILL_SETTINGS_UNKNOWN_SITE'));
        }
    }

    /**
     * Проверяет доступность модуля интернет-магазина.
     */
    private static function assertSaleModule(): void
    {
        if (!Loader::includeModule('sale')) {
            throw new InvalidArgumentException((string) Loc::getMessage('CODEMATRIX_INNFILL_SETTINGS_SALE_REQUIRED'));
        }
    }

    /**
     * Формирует имя опции сопоставления типа плательщика.
     */
    private static function getMappingOptionName(int $personTypeId): string
    {
        return 'mapping_' . $personTypeId;
    }
}
