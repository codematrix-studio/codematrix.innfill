<?php
use Bitrix\Main\Loader;
use Bitrix\Main\Context;
use Bitrix\Main\SiteTable;
use Ox8ru\DadataInn\Internals\SettingsTable;

$moduleId = 'ox8ru.dadatainn';

if (!Loader::includeModule($moduleId)) {
    return;
}

$request = Context::getCurrent()->getRequest();
$APPLICATION->SetTitle('Настройки DaData ИНН (ox8ru)');

if ($request->isPost() && check_bitrix_sessid()) {

    $sites = SiteTable::getList([
        'select' => ['LID', 'NAME'],
        'order'  => ['SORT' => 'ASC'],
    ]);

    while ($site = $sites->fetch()) {

        $sid = $site['LID'];

        $active     = $request->getPost('ACTIVE_' . $sid) === 'Y' ? 'Y' : 'N';
		$jquery     = $request->getPost('JQUERY_' . $sid) === 'Y' ? 'Y' : 'N';
        $orderPath  = trim($request->getPost('ORDER_PATH_' . $sid));
        $orderPath  = $orderPath !== '' ? $orderPath : '/order/';
        $apiToken   = trim($request->getPost('API_TOKEN_' . $sid));
        $innPropId  = (int)$request->getPost('INN_PROP_ID_' . $sid);
        $namePropId = (int)$request->getPost('NAME_PROP_ID_' . $sid);
        $addrPropId = (int)$request->getPost('ADDRESS_PROP_ID_' . $sid);
        $kppPropId  = (int)$request->getPost('KPP_PROP_ID_' . $sid);

        if (!$apiToken || !$innPropId) {
            $active = 'N';
        }

        $row = SettingsTable::getRow([
            'filter' => ['=SITE_ID' => $sid],
        ]);

        $data = [
            'SITE_ID'       => $sid,
            'ACTIVE'        => $active,
			'JQUERY'        => $jquery,
            'ORDER_PATH'    => $orderPath,
            'API_TOKEN'     => $apiToken,
            'INN_PROP_ID'   => $innPropId,
            'NAME_PROP_ID'  => $namePropId,
            'ADDRESS_PROP_ID'=> $addrPropId,
            'KPP_PROP_ID'   => $kppPropId,
            'DATE_UPDATE'   => new \Bitrix\Main\Type\DateTime(),
        ];

        if ($row) {
            SettingsTable::update($row['ID'], $data);
        } else {
            SettingsTable::add($data);
        }
    }

    LocalRedirect($APPLICATION->GetCurPage() . '?mid=' . urlencode($moduleId) . '&lang=' . LANGUAGE_ID . '&success=Y');
}

$sites = SiteTable::getList([
    'select' => ['LID', 'NAME'],
    'order'  => ['SORT' => 'ASC'],
]);
?>
<h2>Получение ключа DaData</h2>
<div class="adm-info-message-wrap" name="DADATA">
<div class="adm-info-message">Регистрация домена и получение ключей <a href="https://dadata.ru/?ref=193080" target="_blank">dadata.ru</a><br>							
	</div>
</div>
<h2>ID cвойств заказа</h2>
<div class="adm-info-message-wrap" name="SALE">
<div class="adm-info-message">Посмотрите ИД свойств заказа в модуле <a href="/bitrix/admin/sale_order_props.php" target="_blank">Интернет-магазин</a><br>							
	</div>
</div>
<h2>Настройки</h2>
<form method="post" action="<?= $APPLICATION->GetCurPage(); ?>?mid=<?= htmlspecialcharsbx($moduleId); ?>&lang=<?= LANGUAGE_ID; ?>">
    <?= bitrix_sessid_post(); ?>

    <table class="adm-list-table" style="width:100%;">
        <thead>
        <tr class="adm-list-table-header">
            <td class="adm-list-table-cell">Сайт</td>
            <td class="adm-list-table-cell">Активен</td>
			<td class="adm-list-table-cell">Подключить Jquery</td>
            <td class="adm-list-table-cell">Путь оформления заказа</td>
            <td class="adm-list-table-cell"><a href="https://dadata.ru/profile/#info" target="_blank">API-ключ DaData</a></td>
            <td class="adm-list-table-cell">ID свойства ИНН</td>
            <td class="adm-list-table-cell">ID свойства Название компании</td>
            <td class="adm-list-table-cell">ID свойства Юр. адрес</td>
            <td class="adm-list-table-cell">ID свойства КПП</td>
        </tr>
        </thead>
        <tbody>
        <?php while ($site = $sites->fetch()): ?>
            <?php
            $sid = $site['LID'];
            $row = SettingsTable::getRow([
                'filter' => ['=SITE_ID' => $sid],
            ]);

            $active      = $row ? $row['ACTIVE'] : 'N';
			$jquery      = $row ? $row['JQUERY'] : 'N';
            $orderPath   = $row ? $row['ORDER_PATH'] : '/order/';
            $apiToken    = $row ? $row['API_TOKEN'] : '';
            $innPropId   = $row ? (int)$row['INN_PROP_ID'] : 0;
            $namePropId  = $row ? (int)$row['NAME_PROP_ID'] : 0;
            $addrPropId  = $row ? (int)$row['ADDRESS_PROP_ID'] : 0;
            $kppPropId   = $row ? (int)$row['KPP_PROP_ID'] : 0;
            ?>
            <tr>
                <td class="adm-list-table-cell">
                    [<?= htmlspecialcharsbx($sid); ?>] <?= htmlspecialcharsbx($site['NAME']); ?>
                </td>
                <td class="adm-list-table-cell">
                    <input type="checkbox" name="ACTIVE_<?= htmlspecialcharsbx($sid); ?>" value="Y" <?= ($active === 'Y' ? 'checked' : ''); ?>>
                </td>
                <td class="adm-list-table-cell">
                    <input type="checkbox" name="JQUERY_<?= htmlspecialcharsbx($sid); ?>" value="Y" <?= ($jquery === 'Y' ? 'checked' : ''); ?>>
                </td>
                <td class="adm-list-table-cell">
                    <input type="text" size="20" name="ORDER_PATH_<?= htmlspecialcharsbx($sid); ?>" value="<?= htmlspecialcharsbx($orderPath); ?>">
                </td>
                <td class="adm-list-table-cell">
                    <input type="text" size="30" name="API_TOKEN_<?= htmlspecialcharsbx($sid); ?>" value="<?= htmlspecialcharsbx($apiToken); ?>">
                </td>
                <td class="adm-list-table-cell">
                    <input type="text" size="5" name="INN_PROP_ID_<?= htmlspecialcharsbx($sid); ?>" value="<?= (int)$innPropId; ?>">
                </td>
                <td class="adm-list-table-cell">
                    <input type="text" size="5" name="NAME_PROP_ID_<?= htmlspecialcharsbx($sid); ?>" value="<?= (int)$namePropId; ?>">
                </td>
                <td class="adm-list-table-cell">
                    <input type="text" size="5" name="ADDRESS_PROP_ID_<?= htmlspecialcharsbx($sid); ?>" value="<?= (int)$addrPropId; ?>">
                </td>
                <td class="adm-list-table-cell">
                    <input type="text" size="5" name="KPP_PROP_ID_<?= htmlspecialcharsbx($sid); ?>" value="<?= (int)$kppPropId; ?>">
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <br>
    <input type="submit" name="save" value="Сохранить" class="adm-btn-save">
</form>

<div class="adm-info-message-wrap" name="INFO">
<div class="adm-info-message">На странице оформления заказа находит компанию или индивидуального предпринимателя по полю ИНН. <br>
Сопоставленные выше поля заполняет данными: Название компании, Юр.адрес, КПП и т.д.
	</div>
</div>
