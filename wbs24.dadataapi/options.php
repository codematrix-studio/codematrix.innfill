<?php
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Wbs24\Dadataapi\SafeLogger\AgentManager;
use Wbs24\Dadataapi\SafeLogger\Logger;

if (!$USER->IsAdmin()) return;

$moduleId = basename(__DIR__);
$suffix = strtoupper($moduleId);

Loc::loadMessages(__FILE__);
Loader::includeModule($moduleId);

$redirect = '/bitrix/admin/settings.php?lang='.urlencode(LANGUAGE_ID).'&mid='.urlencode($moduleId).'&mid_menu=1';

$aTabs = [
    [
        "DIV" => str_replace(".", "_", $moduleId),
        "TAB" => Loc::getMessage($suffix.".SETTINGS"),
        "ICON" => "settings",
        "TITLE" => Loc::getMessage($suffix.".TITLE"),
    ],
];
$arAllOptions = [
    "main" => [
        Loc::getMessage($suffix.".LABEL"),
        ["turnOn", Loc::getMessage($suffix.".TURN_ON"), "Y", ["checkbox", ""]],
        ["token", Loc::getMessage($suffix.".TOKEN"), "", ["text", 50]],
        ["orderPage", Loc::getMessage($suffix.".ORDER_PAGE"), "order", ["text", 50]],
    ],
];

$logger = new Logger($moduleId);
$downloadLinks = [];

foreach ($logger->getAvailableParts('exception') as $part) {
    $label = $part === 'old' ? Loc::getMessage($suffix.".DOWNLOAD_OLD_LINK") : Loc::getMessage($suffix.".DOWNLOAD_CURRENT_LINK");
    $downloadLinks[] = '<a href="/bitrix/admin/wbs24_dadataapi_download_log.php?type=exception&amp;part='.$part.'">'.$label.'</a>';
}

if ($downloadLinks !== []) {
    $arAllOptions['main'][] = [
        '',
        Loc::getMessage($suffix.'.DOWNLOAD_EXCEPTION_LOG'),
        implode('<br>', $downloadLinks),
        ['statichtml']
    ];
}

if ((isset($_REQUEST["save"]) || isset($_REQUEST["apply"])) && check_bitrix_sessid()) {
    __AdmSettingsSaveOptions($moduleId, $arAllOptions["main"]);

    if ($logger->usesDatabaseBackend()) {
        (new AgentManager($moduleId))->recreate();
    } else {
        (new AgentManager($moduleId))->disable();
    }

    LocalRedirect($redirect);
}

$tabControl = new CAdminTabControl("tabControl", $aTabs);
?>
<form method="post" action="<?=htmlspecialcharsbx($redirect)?>" name="<?=str_replace(".", "_", $moduleId)?>">
    <?
    echo bitrix_sessid_post();

    $tabControl->Begin();

    $tabControl->BeginNextTab();

    __AdmSettingsDrawList($moduleId, $arAllOptions["main"]);

    $tabControl->Buttons([]);
    $tabControl->End();
    ?>
</form>
