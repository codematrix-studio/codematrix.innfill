<?php

declare(strict_types=1);

namespace CodeMatrix\InnFill;

use Bitrix\Main\Loader;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Page\AssetLocation;
use Bitrix\Main\Context;

/**
 * Обработчики событий модуля.
 */
class EventHandler
{
    /**
     * Подключает скрипт и конфигурацию на поддерживаемых страницах заказа.
     */
    public static function onEpilog(): void
    {
        if (defined('ADMIN_SECTION') && ADMIN_SECTION === true) {
            return;
        }

        $siteId = defined('SITE_ID') ? (string) SITE_ID : '';
        if ($siteId === '') {
            return;
        }

        $request = Context::getCurrent()->getRequest();
        $page = '/' . ltrim($request->getRequestedPage(), '/');
        $path = rtrim((string) parse_url($page, PHP_URL_PATH), '/');

        // Учитываем стандартные и явно заданные администратором пути.
        $path = self::normalizePath($path);
        if (!in_array($path, Settings::getOrderPaths($siteId), true)) {
            return;
        }

        if (!Settings::getSiteSettings($siteId)['enabled']) {
            return;
        }

        if (!Loader::includeModule('sale')) {
            return;
        }

        $mappings = [];
        foreach (Settings::getPersonTypes($siteId) as $personType) {
            $mapping = Settings::getMapping($siteId, (int) $personType['ID']);
            $mappings[(string) $personType['ID']] = $mapping;
        }

        $hasConfiguredMapping = false;
        foreach ($mappings as $mapping) {
            if (isset($mapping['inn']) || isset($mapping['name'])) {
                $hasConfiguredMapping = true;
                break;
            }
        }

        if (!$hasConfiguredMapping) {
            return;
        }

        $asset = Asset::getInstance();
        $asset->addJs('/bitrix/js/codematrix/innfill/script.js');

        $configuration = json_encode(
            ['siteId' => $siteId, 'mappings' => $mappings],
            JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
        );

        $asset->addString(
            '<script>window.CodeMatrixInnFillConfig = ' . $configuration . ';</script>',
            true,
            AssetLocation::AFTER_CSS
        );
    }

    /**
     * Нормализует путь страницы, учитывая index.php и завершающий слеш.
     */
    private static function normalizePath(string $path): string
    {
        $path = preg_replace('~/index\\.php$~i', '', $path) ?? $path;
        $path = rtrim($path, '/');

        return $path === '' ? '/' : $path;
    }
}
