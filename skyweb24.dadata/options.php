<?php

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Skyweb24\DaData\Core\Informer;

global $APPLICATION;

$context = Application::getInstance()->getContext();
$request = $context->getRequest();

$module_id = "skyweb24.dadata";

Loader::includeModule($module_id);
Extension::load("ui.alerts");
Extension::load("ui.forms");
Extension::load('ui.hint');
Extension::load("ui.progressbar");
Loc::loadMessages($_SERVER['DOCUMENT_ROOT'] . BX_ROOT . '/options.php');

Informer::createInfo('skyweb24.dadata');

$clientKey = Option::get($module_id, "api_key", "");
$secretKey = Option::get($module_id, "secret_key", "");

$balance = null;
$connectionText = Loc::getMessage('skyweb24.dadata_NOT_CONNECTED');

$serviceStats = new \Skyweb24\DaData\Service\ServiceStats($clientKey, $secretKey);
$balance = $serviceStats->getBalance();
$stats = $serviceStats->getStats();

if (!empty($stats)) {
    $statOptions = [
        Loc::getMessage("skyweb24.dadata_API_SUBSCRIPTION_TITLE"),
        ['note' => Loc::getMessage("skyweb24.dadata_API_SUBSCRIPTION_DESCRIPTION")],
        [
            'stats_subscription',
            Loc::getMessage("skyweb24.dadata_API_SUBSCRIPTION"),
            '<div class="ui-progressbar ' . $serviceStats->getProgressBarClass($serviceStats->calculateProgressBarWidth($stats->suggestionsUsed, $stats->suggestionsRemaining)) . '">
                <div class="ui-progressbar-track">
                    <div class="ui-progressbar-bar"
                        style="width: ' . $serviceStats->calculateProgressBarWidth($stats->suggestionsUsed, $stats->suggestionsRemaining) . '%;"
                    ></div>
                </div>
                <div class="ui-progressbar-text-after">' . $stats->suggestionsUsed . ' ' . Loc::getMessage("skyweb24.dadata_FROM") . ' ' . $stats->suggestionsUsed + $stats->suggestionsRemaining . ' ' . Loc::getMessage("skyweb24.dadata_FROM_REQUESTS") . '</div>
            </div>',
            ['statichtml']
        ],
        Loc::getMessage("skyweb24.dadata_API_PAYED"),
        ['note' => Loc::getMessage("skyweb24.dadata_API_PAYED_DESCRIPTION")],
        [
            'stats_clean',
            Loc::getMessage("skyweb24.dadata_API_CLEAN"),
            '<div class="ui-progressbar ' . $serviceStats->getProgressBarClass($serviceStats->calculateProgressBarWidth($stats->cleanUsed, $stats->cleanRemaining)) . '">
                    <div class="ui-progressbar-track">
                        <div class="ui-progressbar-bar" style="width: ' . $serviceStats->calculateProgressBarWidth($stats->cleanUsed, $stats->cleanRemaining) . '%;"></div>
                    </div>
                    <div class="ui-progressbar-text-after">
                        ' . $stats->cleanUsed . ' ' . Loc::getMessage("skyweb24.dadata_FROM") . ' ' . $stats->cleanUsed + $stats->cleanRemaining . ' ' . Loc::getMessage("skyweb24.dadata_FROM_REQUESTS") . '
                    </div>
                </div>',
            ['statichtml']
        ],
        [
            'stats_company',
            Loc::getMessage("skyweb24.dadata_API_COMPANY"),
            '<div class="ui-progressbar ' . $serviceStats->getProgressBarClass($serviceStats->calculateProgressBarWidth($stats->companyUsed, $stats->companyRemaining)) . '">
                    <div class="ui-progressbar-track">
                        <div class="ui-progressbar-bar" style="width: ' . $serviceStats->calculateProgressBarWidth($stats->companyUsed, $stats->companyRemaining) . '%;"></div>
                    </div>
                    <div class="ui-progressbar-text-after">
                        ' . $stats->companyUsed . ' ' . Loc::getMessage("skyweb24.dadata_FROM") . ' ' . $stats->companyUsed + $stats->companyRemaining . ' ' . Loc::getMessage("skyweb24.dadata_FROM_REQUESTS") . '</div>
                </div>',
            ['statichtml']
        ],
        [
            'stats_merging',
            Loc::getMessage("skyweb24.dadata_API_MERGING"),
            '<div class="ui-progressbar ' . $serviceStats->getProgressBarClass($serviceStats->calculateProgressBarWidth($stats->mergingUsed, $stats->mergingRemaining)) . '">
                    <div class="ui-progressbar-track">
                        <div class="ui-progressbar-bar" style="width: ' . $serviceStats->calculateProgressBarWidth($stats->mergingUsed, $stats->mergingRemaining) . '%;"></div>
                    </div>
                    <div class="ui-progressbar-text-after">' . $stats->mergingUsed . ' ' . Loc::getMessage("skyweb24.dadata_FROM") . ' ' . $stats->mergingUsed + $stats->mergingRemaining . ' ' . Loc::getMessage("skyweb24.dadata_FROM_REQUESTS") . '</div>
                </div>',
            ['statichtml']
        ]
    ];
} else {
    $statOptions = [
        ['note' => Loc::getMessage("skyweb24.dadata_STATS_NO_KEY")],
    ];
}

$aTabs = [
    [
        'DIV' => 'skyweb24_dadata_options',
        'TAB' => Loc::getMessage("skyweb24.dadata_PRIMARY_SETTINGS"),
        'OPTIONS' => [
            [
                'active',
                Loc::getMessage("skyweb24.dadata_ACTIVE"),
                'Y',
                ['checkbox'],
            ],
            [
                'hide_informer',
                Loc::getMessage("skyweb24.dadata_HIDE_INFORMER"),
                'N',
                ['checkbox'],
            ],
            Loc::getMessage("skyweb24.dadata_DADATA"),
            ['note' => Loc::getMessage("skyweb24.dadata_DADATA_DESCRIPTION")],
            [
                'api_key',
                Loc::getMessage("skyweb24.dadata_API_KEY"),
                '',
                ['text']
            ],
            [
                'secret_key',
                Loc::getMessage("skyweb24.dadata_SECRET_KEY"),
                '',
                ['text']
            ]
        ]
    ],
    [
        'DIV' => 'skyweb24_dadata_options_stats',
        'TAB' => Loc::getMessage("skyweb24.dadata_STATS_SETTINGS"),
        'OPTIONS' => $statOptions
    ],
    [
        'DIV' => 'skyweb24_dadata_options_rights',
        "TAB" => Loc::getMessage("skyweb24.dadata_STATS_RIGHTS"),
        "TITLE" => Loc::getMessage("skyweb24.dadata_STATS_RIGHTS_TITLE")
    ]
];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && strlen($_REQUEST['save']) > 0 && check_bitrix_sessid()) {
    foreach ($aTabs as $aTab) {
        __AdmSettingsSaveOptions($module_id, $aTab['OPTIONS']);
    }

    LocalRedirect($APPLICATION->GetCurPage() . '?lang=' . LANGUAGE_ID . '&mid_menu=1&mid=' . urlencode($module_id) .
        '&tabControl_active_tab=' . urlencode($_REQUEST['tabControl_active_tab']) . '&sid=' . urlencode(SITE_ID));
}

$tabControl = new CAdminTabControl('tabControl', $aTabs);
?>
    <form method="post" name="bootstrap">
        <?php
        $tabControl->Begin();

        foreach ($aTabs as $aTab) {
            $tabControl->BeginNextTab();
            foreach ($aTab['OPTIONS'] as $aOption):
                if (isset($aOption['note'])): ?>
                    <tr>
                        <td colspan="2" align="center">
                            <div class="ui-alert ui-alert-primary ui-alert-icon-info">
                            <span class="ui-alert-message">
                                <?= $aOption['note'] ?>
                            </span>
                            </div>
                        </td>
                    </tr>
                <?php else: if ($aOption[3][0] == 'text'): ?>
                    <tr>
                        <td width="50%" class="adm-detail-content-cell-l">
                            <?= $aOption[1] ?><a name="opt_<?= $aOption[0] ?>"></a>
                        </td>
                        <td width="50%" class="adm-detail-content-cell-r">
                            <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                                <input class="ui-ctl-element" type="text" size="" maxlength="255"
                                       value="<?= Option::get($module_id, $aOption[0]) ?>" name="<?= $aOption[0] ?>">
                            </div>
                        </td>
                    </tr>
                <?php else:
                    __AdmSettingsDrawRow($module_id, $aOption);
                    ?>
                <?php endif; endif ?>
            <?php endforeach ?>
            <?php if ($aTab['DIV'] === 'skyweb24_dadata_options'): ?>
                <tr>
                    <td width="50%" class="adm-detail-content-cell-l">
                        <?= Loc::getMessage("skyweb24.dadata_CONNECTION_TO_DADATA") ?>
                    </td>
                    <td width="50%" class="adm-detail-content-cell-r">
                        <?php if (!isset($balance)): ?>
                            <div class="ui-alert ui-alert-danger">
                                <span class="ui-alert-message"><?= $connectionText ?></span>
                            </div>
                        <?php else: ?>
                            <div class="ui-alert ui-alert-success">
                    <span class="ui-alert-message">
                        <?= Loc::getMessage("skyweb24.dadata_CONNECTED") ?>
                    </span>
                            </div>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endif ?>
            <?php if ($aTab['DIV'] === 'skyweb24_dadata_options' && isset($balance)): ?>
                <tr>
                    <td width="50%" class="adm-detail-content-cell-l">
                        <?= Loc::getMessage("skyweb24.dadata_USER_BALANCE") ?>
                    </td>
                    <td width="50%" class="adm-detail-content-cell-r">
                        <?= $balance->balance ?> <?=Loc::getMessage('skyweb24.dadata_RUB') ?>
                    </td>
                </tr>
            <?php endif ?>
            <?php if ($aTab['DIV'] === 'skyweb24_dadata_options_rights'): ?>
                <?php require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/admin/group_rights.php"); ?>
            <?php endif ?>
            <?php
        }

        $tabControl->Buttons(['btnApply' => false, 'btnCancel' => false, 'btnSaveAndAdd' => false]);

        echo bitrix_sessid_post();

        $tabControl->End();
        ?>
    </form>
<?php if (empty($stats)): ?>
    <script>
        tabControl.DisableTab("skyweb24_dadata_options_stats");
    </script>
<?php endif ?>