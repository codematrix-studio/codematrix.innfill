<?php

use Bitrix\Main\HttpApplication;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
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
$sites = Settings::getSites();
$siteIds = array_column($sites, 'LID');
$siteId = (string) ($request->getPost('site_id') ?: $request->getQuery('site_id'));

if (!in_array($siteId, $siteIds, true)) {
    $siteId = (string) ($siteIds[0] ?? '');
}

$personTypeId = (int) ($request->getPost('person_type_id') ?: $request->getQuery('person_type_id'));
$personTypes = $siteId !== '' ? Settings::getPersonTypes($siteId) : [];
$personTypeIds = array_column($personTypes, 'ID');

if (!in_array($personTypeId, $personTypeIds, true)) {
    $personTypeId = (int) ($personTypeIds[0] ?? 0);
}

if ($request->isPost() && check_bitrix_sessid()) {
    try {
        $action = (string) $request->getPost('action');

        if ($action === 'save_site') {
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

$properties = $personTypeId > 0 ? Settings::getOrderProperties($personTypeId) : [];
$currentMapping = $personTypeId > 0 ? Settings::getMapping($siteId, $personTypeId) : [];

$APPLICATION->SetTitle(Loc::getMessage('CODEMATRIX_INNFILL_TAB_SETTINGS_TITLE'));
$APPLICATION->SetAdditionalCSS('/bitrix/modules/' . $moduleId . '/admin/css/options.css');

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
<div class="cm-innfill-settings">
    <div class="adm-info-message">
        <?= Loc::getMessage('CODEMATRIX_INNFILL_SETTINGS_INTRO') ?>
    </div>

    <?php if ($sites === []): ?>
        <div class="adm-info-message adm-info-message-red">
            <?= Loc::getMessage('CODEMATRIX_INNFILL_NO_SITES') ?>
        </div>
    <?php else: ?>
        <section class="cm-innfill-section">
            <h3 class="cm-innfill-section__title"><?= Loc::getMessage('CODEMATRIX_INNFILL_SITE_SETTINGS') ?></h3>
            <form method="get" action="<?= htmlspecialcharsbx($APPLICATION->GetCurPage()) ?>">
                <input type="hidden" name="mid" value="<?= htmlspecialcharsbx($moduleId) ?>">
                <input type="hidden" name="lang" value="<?= htmlspecialcharsbx(LANGUAGE_ID) ?>">
                <div class="cm-innfill-row">
                    <label class="cm-innfill-row__label" for="cm-innfill-site"><?= Loc::getMessage('CODEMATRIX_INNFILL_SITE') ?></label>
                    <div class="cm-innfill-row__control">
                        <select id="cm-innfill-site" name="site_id" onchange="this.form.submit()">
                            <?php foreach ($sites as $site): ?>
                                <option value="<?= htmlspecialcharsbx($site['LID']) ?>" <?= $site['LID'] === $siteId ? 'selected' : '' ?>>
                                    <?= htmlspecialcharsbx($site['NAME'] . ' (' . $site['LID'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </form>
        </section>

        <section class="cm-innfill-section">
            <h3 class="cm-innfill-section__title"><?= Loc::getMessage('CODEMATRIX_INNFILL_API_SETTINGS') ?></h3>
            <form method="post" action="<?= htmlspecialcharsbx($APPLICATION->GetCurPage()) ?>?mid=<?= urlencode($moduleId) ?>&lang=<?= urlencode(LANGUAGE_ID) ?>">
                <?= bitrix_sessid_post() ?>
                <input type="hidden" name="action" value="save_site">
                <input type="hidden" name="site_id" value="<?= htmlspecialcharsbx($siteId) ?>">
                <input type="hidden" name="person_type_id" value="<?= $personTypeId ?>">

                <div class="cm-innfill-row">
                    <div class="cm-innfill-row__label"><?= Loc::getMessage('CODEMATRIX_INNFILL_OPT_ENABLED') ?></div>
                    <div class="cm-innfill-row__control">
                        <input type="hidden" name="enabled" value="N">
                        <input type="checkbox" id="cm-innfill-enabled" name="enabled" value="Y" <?= $siteSettings['enabled'] ? 'checked' : '' ?>>
                    </div>
                </div>

                <div class="cm-innfill-row">
                    <label class="cm-innfill-row__label" for="cm-innfill-api-key"><?= Loc::getMessage('CODEMATRIX_INNFILL_OPT_API_KEY') ?></label>
                    <div class="cm-innfill-row__control">
                        <input
                            class="cm-innfill-control"
                            type="password"
                            id="cm-innfill-api-key"
                            name="api_key"
                            value=""
                            autocomplete="new-password"
                            placeholder="<?= $siteSettings['api_key'] !== '' ? Loc::getMessage('CODEMATRIX_INNFILL_API_KEY_SAVED') : Loc::getMessage('CODEMATRIX_INNFILL_API_KEY_EMPTY') ?>"
                        >
                        <div class="adm-info-message cm-innfill-help">
                            <?= Loc::getMessage('CODEMATRIX_INNFILL_API_KEY_HINT') ?><br>
                            <?= Loc::getMessage('CODEMATRIX_INNFILL_DADATA_HINT') ?>
                        </div>
                        <div class="cm-innfill-clear-key">
                            <label>
                                <input type="checkbox" name="clear_api_key" value="Y">
                                <?= Loc::getMessage('CODEMATRIX_INNFILL_CLEAR_API_KEY') ?>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="cm-innfill-actions">
                    <input type="submit" value="<?= Loc::getMessage('MAIN_SAVE') ?>" class="adm-btn-save">
                </div>
            </form>
        </section>

        <hr class="cm-innfill-separator">

        <section class="cm-innfill-section">
            <h3 class="cm-innfill-section__title"><?= Loc::getMessage('CODEMATRIX_INNFILL_ORDER_SETTINGS') ?></h3>
            <form method="get" action="<?= htmlspecialcharsbx($APPLICATION->GetCurPage()) ?>">
                <input type="hidden" name="mid" value="<?= htmlspecialcharsbx($moduleId) ?>">
                <input type="hidden" name="lang" value="<?= htmlspecialcharsbx(LANGUAGE_ID) ?>">
                <input type="hidden" name="site_id" value="<?= htmlspecialcharsbx($siteId) ?>">
                <div class="cm-innfill-row">
                    <label class="cm-innfill-row__label" for="cm-innfill-person-type"><?= Loc::getMessage('CODEMATRIX_INNFILL_PERSON_TYPE') ?></label>
                    <div class="cm-innfill-row__control">
                        <select id="cm-innfill-person-type" name="person_type_id" onchange="this.form.submit()">
                            <?php foreach ($personTypes as $personType): ?>
                                <option value="<?= (int) $personType['ID'] ?>" <?= (int) $personType['ID'] === $personTypeId ? 'selected' : '' ?>>
                                    <?= htmlspecialcharsbx($personType['NAME'] . ' (ID: ' . $personType['ID'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </form>
        </section>

        <?php if ($personTypeId > 0): ?>
            <section class="cm-innfill-section">
                <h3 class="cm-innfill-section__title"><?= Loc::getMessage('CODEMATRIX_INNFILL_MAPPING_SETTINGS') ?></h3>
                <form method="post" action="<?= htmlspecialcharsbx($APPLICATION->GetCurPage()) ?>?mid=<?= urlencode($moduleId) ?>&lang=<?= urlencode(LANGUAGE_ID) ?>">
                    <?= bitrix_sessid_post() ?>
                    <input type="hidden" name="action" value="save_mapping">
                    <input type="hidden" name="site_id" value="<?= htmlspecialcharsbx($siteId) ?>">
                    <input type="hidden" name="person_type_id" value="<?= $personTypeId ?>">

                    <?php foreach (Settings::MAPPING_FIELDS as $field => $label): ?>
                        <div class="cm-innfill-row">
                            <label class="cm-innfill-row__label" for="cm-innfill-map-<?= htmlspecialcharsbx($field) ?>"><?= htmlspecialcharsbx($label) ?></label>
                            <div class="cm-innfill-row__control">
                                <select class="cm-innfill-control" id="cm-innfill-map-<?= htmlspecialcharsbx($field) ?>" name="mapping[<?= htmlspecialcharsbx($field) ?>]">
                                    <option value=""><?= Loc::getMessage('CODEMATRIX_INNFILL_PROPERTY_NOT_SELECTED') ?></option>
                                    <?php foreach ($properties as $property): ?>
                                        <option value="<?= (int) $property['ID'] ?>" <?= (int) ($currentMapping[$field] ?? 0) === (int) $property['ID'] ? 'selected' : '' ?>>
                                            <?= htmlspecialcharsbx($property['NAME'] . ' (ID: ' . $property['ID'] . ($property['CODE'] !== '' ? ', ' . $property['CODE'] : '') . ')') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="cm-innfill-actions">
                        <input type="submit" value="<?= Loc::getMessage('CODEMATRIX_INNFILL_SAVE_MAPPING') ?>" class="adm-btn-save">
                    </div>
                </form>
            </section>
        <?php elseif ($personTypes === []): ?>
            <div class="adm-info-message adm-info-message-red">
                <?= Loc::getMessage('CODEMATRIX_INNFILL_NO_PERSON_TYPES') ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
