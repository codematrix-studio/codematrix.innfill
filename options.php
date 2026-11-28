<?php

use Bitrix\Main\HttpApplication;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use CodeMatrix\InnFill\Settings;

Loc::loadMessages(__FILE__);

$request = HttpApplication::getInstance()->getContext()->getRequest();
$moduleId = 'codematrix.innfill';

if (!Loader::includeModule($moduleId)) {
    ShowError(Loc::getMessage('CODEMATRIX_INNFILL_MODULE_NOT_INSTALLED'));

    return;
}

/*
 * В административной странице явно регистрируем namespace модуля.
 * Это гарантирует загрузку Settings даже если include.php не был выполнен
 * ранее в текущем запросе (например, при прямом подключении options.php).
 */
Loader::registerNamespace('CodeMatrix\\InnFill', __DIR__ . '/lib');

if (!class_exists(Settings::class)) {
    ShowError('Не удалось загрузить класс настроек модуля. Проверьте наличие файла lib/Settings.php.');

    return;
}

if ($APPLICATION->GetGroupRight($moduleId) < 'W') {
    $APPLICATION->AuthForm(Loc::getMessage('ACCESS_DENIED'));

    return;
}

if (!Loader::includeModule('sale')) {
    ShowError(Loc::getMessage('CODEMATRIX_INNFILL_SALE_MODULE_REQUIRED'));

    return;
}

$errorMessage = '';
$isPost = $request->isPost();
$sites = Settings::getSites();
$siteIds = array_column($sites, 'LID');
$siteId = (string) ($request->getPost('site_id') ?: $request->getQuery('site_id'));

if (!in_array($siteId, $siteIds, true)) {
    if ($isPost) {
        $errorMessage = 'Выбранный сайт недоступен. Обновите страницу и повторите действие.';
        $siteId = '';
    } else {
        $siteId = (string) ($siteIds[0] ?? '');
    }
}

$personTypeId = (int) ($request->getPost('person_type_id') ?: $request->getQuery('person_type_id'));
$personTypes = $siteId !== '' ? Settings::getPersonTypes($siteId) : [];
$personTypeIds = array_column($personTypes, 'ID');

if (!in_array($personTypeId, $personTypeIds, true)) {
    if ($isPost) {
        $personTypeId = 0;

        if ($request->getPost('action') === 'save_mapping' && $errorMessage === '') {
            $errorMessage = 'Выбранный тип плательщика недоступен для этого сайта. Обновите страницу и повторите действие.';
        }
    } else {
        $personTypeId = (int) ($personTypeIds[0] ?? 0);
    }
}

if ($isPost && $errorMessage === '' && check_bitrix_sessid()) {
    try {
        $action = (string) $request->getPost('action');

        if ($action === 'save_site') {
            Settings::saveOrderPaths($siteId, (string) $request->getPost('order_paths'));
            Settings::saveSiteSettings(
                $siteId,
                $request->getPost('enabled') === 'Y',
                (string) $request->getPost('api_key'),
                $request->getPost('clear_api_key') === 'Y'
            );

            LocalRedirect(
                $APPLICATION->GetCurPage()
                . '?mid=' . urlencode($moduleId)
                . '&lang=' . urlencode(LANGUAGE_ID)
                . '&site_id=' . urlencode($siteId)
                . '&person_type_id=' . $personTypeId
                . '&saved=site'
            );
        }

        if ($action === 'save_mapping') {
            $mapping = (array) $request->getPost('mapping');
            Settings::saveMapping($siteId, $personTypeId, $mapping);

            LocalRedirect(
                $APPLICATION->GetCurPage()
                . '?mid=' . urlencode($moduleId)
                . '&lang=' . urlencode(LANGUAGE_ID)
                . '&site_id=' . urlencode($siteId)
                . '&person_type_id=' . $personTypeId
                . '&saved=mapping'
            );
        }
    } catch (Throwable $exception) {
        $errorMessage = $exception->getMessage();
    }
}

$siteSettings = $siteId !== ''
    ? Settings::getSiteSettings($siteId)
    : ['enabled' => false, 'api_key' => '', 'has_site_api_key' => false];
$orderPaths = $siteId !== '' ? Settings::getOrderPaths($siteId) : [];

$properties = $personTypeId > 0 ? Settings::getOrderProperties($personTypeId) : [];
$currentMapping = $personTypeId > 0 ? Settings::getMappingForAdmin($siteId, $personTypeId) : [];

$APPLICATION->SetTitle(Loc::getMessage('CODEMATRIX_INNFILL_TAB_SETTINGS_TITLE'));
Extension::load('ui.layout-form');

if ($errorMessage !== '') {
    CAdminMessage::ShowMessage([
        'MESSAGE' => Loc::getMessage('CODEMATRIX_INNFILL_ERROR'),
        'DETAILS' => htmlspecialcharsbx($errorMessage),
        'TYPE' => 'ERROR',
    ]);
} elseif ($request->getQuery('saved') === 'site') {
    CAdminMessage::ShowMessage([
        'MESSAGE' => Loc::getMessage('CODEMATRIX_INNFILL_SITE_SAVED'),
        'TYPE' => 'OK',
    ]);
} elseif ($request->getQuery('saved') === 'mapping') {
    CAdminMessage::ShowMessage([
        'MESSAGE' => Loc::getMessage('CODEMATRIX_INNFILL_MAPPING_SAVED'),
        'TYPE' => 'OK',
    ]);
}
?>
<div class="adm-info-message">
    <?= Loc::getMessage('CODEMATRIX_INNFILL_SETTINGS_INTRO') ?>
</div>

<?php if ($sites === []): ?>
    <div class="adm-info-message adm-info-message-red">
        <?= Loc::getMessage('CODEMATRIX_INNFILL_NO_SITES') ?>
    </div>
<?php else: ?>
    <h3><?= Loc::getMessage('CODEMATRIX_INNFILL_SITE_SETTINGS') ?></h3>
    <form method="get" action="<?= htmlspecialcharsbx($APPLICATION->GetCurPage()) ?>" class="ui-form ui-form-section">
        <input type="hidden" name="mid" value="<?= htmlspecialcharsbx($moduleId) ?>">
        <input type="hidden" name="lang" value="<?= htmlspecialcharsbx(LANGUAGE_ID) ?>">
        <div class="ui-form-row">
            <div class="ui-form-label">
                <div class="ui-ctl-label-text"><?= Loc::getMessage('CODEMATRIX_INNFILL_SITE') ?></div>
            </div>
            <div class="ui-form-content">
                <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown">
                    <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                    <select class="ui-ctl-element" name="site_id" onchange="this.form.submit()">
                        <?php foreach ($sites as $site): ?>
                            <option value="<?= htmlspecialcharsbx($site['LID']) ?>" <?= $site['LID'] === $siteId ? 'selected' : '' ?>>
                                <?= htmlspecialcharsbx($site['NAME'] . ' (' . $site['LID'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </form>

    <h3><?= Loc::getMessage('CODEMATRIX_INNFILL_API_SETTINGS') ?></h3>
    <form method="post" action="<?= htmlspecialcharsbx($APPLICATION->GetCurPage()) ?>?mid=<?= urlencode($moduleId) ?>&lang=<?= urlencode(LANGUAGE_ID) ?>" class="ui-form ui-form-section">
        <?= bitrix_sessid_post() ?>
        <input type="hidden" name="action" value="save_site">
        <input type="hidden" name="site_id" value="<?= htmlspecialcharsbx($siteId) ?>">
        <input type="hidden" name="person_type_id" value="<?= $personTypeId ?>">

        <div class="ui-form-row ui-form-row-middle">
            <div class="ui-form-label">
                <div class="ui-ctl-label-text"><?= Loc::getMessage('CODEMATRIX_INNFILL_OPT_ENABLED') ?></div>
            </div>
            <div class="ui-form-content">
                <input type="hidden" name="enabled" value="N">
                <label class="ui-ctl ui-ctl-checkbox">
                    <input type="checkbox" class="ui-ctl-element" name="enabled" value="Y" <?= $siteSettings['enabled'] ? 'checked' : '' ?>>
                </label>
            </div>
        </div>

        <div class="ui-form-row">
            <div class="ui-form-label">
                <div class="ui-ctl-label-text">Пути оформления заказа</div>
            </div>
            <div class="ui-form-content">
                <div class="ui-ctl ui-ctl-textarea ui-ctl-w50">
                    <textarea class="ui-ctl-element" name="order_paths" rows="4"><?= htmlspecialcharsbx(implode("\n", $orderPaths)) ?></textarea>
                </div>
                <div class="adm-info-message">
                    Укажите по одному пути на строку, например /personal/order/make и /order.
                    Путь должен начинаться с /. Параметры запроса, маски и фрагменты не поддерживаются.
                    Пустой список отключает подключение скрипта на страницах оформления заказа.
                </div>
            </div>
        </div>

        <div class="ui-form-row">
            <div class="ui-form-label">
                <div class="ui-ctl-label-text"><?= Loc::getMessage('CODEMATRIX_INNFILL_OPT_API_KEY') ?></div>
            </div>
            <div class="ui-form-content">
                <div class="ui-ctl ui-ctl-textbox ui-ctl-w50">
                    <input
                        type="password"
                        class="ui-ctl-element<?= $siteSettings['api_key'] !== '' ? ' cm-innfill-api-key-saved' : '' ?>"
                        name="api_key"
                        value=""
                        autocomplete="new-password"
                        data-has-saved-key="<?= $siteSettings['api_key'] !== '' ? 'Y' : 'N' ?>"
                        placeholder="<?= $siteSettings['api_key'] !== '' ? Loc::getMessage('CODEMATRIX_INNFILL_API_KEY_SAVED') : Loc::getMessage('CODEMATRIX_INNFILL_API_KEY_EMPTY') ?>"
                    >
                </div>
                <div class="adm-info-message">
                    <?= Loc::getMessage('CODEMATRIX_INNFILL_API_KEY_HINT') ?><br>
                    <?= Loc::getMessage('CODEMATRIX_INNFILL_DADATA_HINT') ?>
                </div>
                <div class="ui-form-row">
                    <label class="ui-ctl ui-ctl-checkbox">
                        <input type="checkbox" class="ui-ctl-element" name="clear_api_key" value="Y">
                        <span class="ui-ctl-label-text"><?= Loc::getMessage('CODEMATRIX_INNFILL_CLEAR_API_KEY') ?></span>
                    </label>
                </div>
            </div>
        </div>

        <div class="ui-form-row">
            <div class="ui-form-label"></div>
            <div class="ui-form-content">
                <input type="submit" value="<?= Loc::getMessage('MAIN_SAVE') ?>" class="adm-btn-save">
            </div>
        </div>
    </form>

    <hr>

    <h3><?= Loc::getMessage('CODEMATRIX_INNFILL_ORDER_SETTINGS') ?></h3>
    <form method="get" action="<?= htmlspecialcharsbx($APPLICATION->GetCurPage()) ?>" class="ui-form ui-form-section">
        <input type="hidden" name="mid" value="<?= htmlspecialcharsbx($moduleId) ?>">
        <input type="hidden" name="lang" value="<?= htmlspecialcharsbx(LANGUAGE_ID) ?>">
        <input type="hidden" name="site_id" value="<?= htmlspecialcharsbx($siteId) ?>">
        <div class="ui-form-row">
            <div class="ui-form-label">
                <div class="ui-ctl-label-text"><?= Loc::getMessage('CODEMATRIX_INNFILL_PERSON_TYPE') ?></div>
            </div>
            <div class="ui-form-content">
                <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown">
                    <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                    <select class="ui-ctl-element" name="person_type_id" onchange="this.form.submit()">
                        <?php foreach ($personTypes as $personType): ?>
                            <option value="<?= (int) $personType['ID'] ?>" <?= (int) $personType['ID'] === $personTypeId ? 'selected' : '' ?>>
                                <?= htmlspecialcharsbx($personType['NAME'] . ' (ID: ' . $personType['ID'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </form>

    <?php if ($personTypeId > 0): ?>
        <h3><?= Loc::getMessage('CODEMATRIX_INNFILL_MAPPING_SETTINGS') ?></h3>
        <div class="adm-info-message">Укажите сопоставление вручную, если хотите управлять заполнением реквизитов. Если поле не настроено, в публичной форме оформления заказа модуль попробует подобрать подходящее свойство автоматически.</div>
        <form method="post" action="<?= htmlspecialcharsbx($APPLICATION->GetCurPage()) ?>?mid=<?= urlencode($moduleId) ?>&lang=<?= urlencode(LANGUAGE_ID) ?>" class="ui-form ui-form-section">
            <?= bitrix_sessid_post() ?>
            <input type="hidden" name="action" value="save_mapping">
            <input type="hidden" name="site_id" value="<?= htmlspecialcharsbx($siteId) ?>">
            <input type="hidden" name="person_type_id" value="<?= $personTypeId ?>">

            <?php foreach (Settings::MAPPING_FIELDS as $field => $label): ?>
                <div class="ui-form-row">
                    <div class="ui-form-label">
                        <div class="ui-ctl-label-text"><?= htmlspecialcharsbx($label) ?></div>
                    </div>
                    <div class="ui-form-content">
                        <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown ui-ctl-w50">
                            <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                            <select class="ui-ctl-element" name="mapping[<?= htmlspecialcharsbx($field) ?>]">
                                <option value=""><?= Loc::getMessage('CODEMATRIX_INNFILL_PROPERTY_NOT_SELECTED') ?></option>
                                <?php foreach ($properties as $property): ?>
                                    <option value="<?= (int) $property['ID'] ?>" <?= (int) ($currentMapping[$field] ?? 0) === (int) $property['ID'] ? 'selected' : '' ?>>
                                        <?= htmlspecialcharsbx($property['NAME'] . ' (ID: ' . $property['ID'] . ($property['CODE'] !== '' ? ', ' . $property['CODE'] : '') . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="ui-form-row">
                <div class="ui-form-label"></div>
                <div class="ui-form-content">
                    <input type="submit" value="<?= Loc::getMessage('CODEMATRIX_INNFILL_SAVE_MAPPING') ?>" class="adm-btn-save">
                </div>
            </div>
        </form>
    <?php elseif ($personTypes === []): ?>
        <div class="adm-info-message adm-info-message-red">
            <?= Loc::getMessage('CODEMATRIX_INNFILL_NO_PERSON_TYPES') ?>
        </div>
    <?php endif; ?>

<style>
    .cm-innfill-api-key-saved {
        background-color: #f1f3f5 !important;
    }

    .cm-innfill-api-key-saved::placeholder {
        color: #495057;
        opacity: 1;
    }
</style>
<script>
    (function () {
        'use strict';

        const apiKeyInput = document.querySelector('input[name="api_key"][data-has-saved-key]');
        if (!apiKeyInput) {
            return;
        }

        apiKeyInput.addEventListener('input', function () {
            const hasSavedKey = apiKeyInput.dataset.hasSavedKey === 'Y';
            apiKeyInput.classList.toggle(
                'cm-innfill-api-key-saved',
                hasSavedKey && apiKeyInput.value.trim() === ''
            );
        });
    })();
</script>
<?php endif; ?>
