<?php
namespace Ox8ru\DadataInn;

use Bitrix\Main\Context;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Web\Uri;
use Ox8ru\DadataInn\Internals\SettingsTable;

class EventHandlers
{
    public static function onBeforeProlog()
    {
        if (!defined('SITE_ID')) {
            return;
        }

        $siteId = SITE_ID;

        $settings = SettingsTable::getRow([
            'filter' => [
                '=SITE_ID' => $siteId,
                '=ACTIVE'  => 'Y',
            ],
        ]);

        if (!$settings) {
            return;
        }

        $request = Context::getCurrent()->getRequest();
        $uri     = new Uri($request->getRequestUri());
        $path    = rtrim($uri->getPath(), '/') . '/';

        $orderPath = $settings['ORDER_PATH'] ?: '/order/';
        $orderPath = rtrim($orderPath, '/') . '/';

        if (strpos($path, $orderPath) !== 0) {
            return;
        }

        $asset = Asset::getInstance();
 if ($settings['JQUERY'] == "Y") {
$asset->addJs('https://code.jquery.com/jquery-3.6.4.min.js');
 }
        $asset->addCss('https://cdn.jsdelivr.net/npm/suggestions-jquery@21.12.0/dist/css/suggestions.min.css');
        $asset->addJs('https://cdn.jsdelivr.net/npm/suggestions-jquery@21.12.0/dist/js/jquery.suggestions.min.js');

        $asset->addJs('/bitrix/js/ox8ru.dadatainn/dadata_inn.js');

        $config = [
            'API_TOKEN'      => $settings['API_TOKEN'],
            'INN_PROP_ID'    => (int)$settings['INN_PROP_ID'],
            'NAME_PROP_ID'   => (int)$settings['NAME_PROP_ID'],
            'ADDRESS_PROP_ID'=> (int)$settings['ADDRESS_PROP_ID'],
            'KPP_PROP_ID'    => (int)$settings['KPP_PROP_ID'],
        ];

        $jsonConfig = \CUtil::PhpToJSObject($config);
        $asset->addString('<script>window.OX8RU_DADATA_INN_CONFIG = ' . $jsonConfig . ';</script>', true);
    }
}
