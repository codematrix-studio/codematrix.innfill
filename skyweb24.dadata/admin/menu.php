<? require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_before.php");

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$module_id = 'skyweb24.dadata';

$aMenu = [
    "parent_menu" => "global_menu_services",
    "sort"        => 100,
    "url"         => "",
    "text"        => Loc::getMessage("skyweb24.dadata_MENU_MAIN"),
    "title"       => Loc::getMessage("skyweb24.dadata_MENU_MAIN"),
    "icon"        => "skyweb24_dadata_menu_icon",
    "items_id"    => "skyweb24_dadata",
    "items"       => [
        [
            "url"      => "skyweb24_dadata_forms.php?lang=" . LANGUAGE_ID,
            "title"    => Loc::getMessage("skyweb24.dadata_FORMS"),
            "text"     => Loc::getMessage("skyweb24.dadata_FORMS"),
            'more_url' => [
                'skyweb24_dadata_builder.php'
            ],
        ],
        [
            "url"   => "settings.php?lang=" . LANGUAGE_ID . "&mid=" . $module_id,
            "title" => Loc::getMessage("skyweb24.dadata_SETTINGS"),
            "text"  => Loc::getMessage("skyweb24.dadata_SETTINGS"),
        ]
    ]
];

return $aMenu;
?>
