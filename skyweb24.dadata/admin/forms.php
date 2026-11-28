<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_before.php");

use Bitrix\Main\Grid\Options;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\UI\PageNavigation;
use Skyweb24\DaData\Controller\ControllerForms;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_after.php");

$moduleId = 'skyweb24.dadata';
Loader::includeModule($moduleId);
Extension::load("ui.buttons");
Extension::load("ui.buttons.icons");

$APPLICATION->SetTitle(Loc::getMessage("skyweb24.dadata_title"));

$filterId = 'SKYWEB24_DADATA_FORMS_FILTER';
$gridId = 'SKYWEB24_DADATA_FORMS_GRID';

$requestIds = array_map('intval', (array)($_REQUEST['ID'] ?? []));
if ($_REQUEST['action_button_' . $gridId] === 'delete') {
    (new ControllerForms)->deleteById($requestIds);
}

$filterFields = [
    [
        'id' => 'id',
        'name' => Loc::getMessage("skyweb24.dadata_GRID_COLUMN_ID"),
        'type' => 'text'
    ],
    [
        'id' => 'active',
        'name' => Loc::getMessage("skyweb24.dadata_GRID_COLUMN_ACTIVE"),
        'type' => 'checkbox'
    ],
    [
        'id' => 'form_name',
        'name' => Loc::getMessage("skyweb24.dadata_GRID_COLUMN_NAME"),
        'type' => 'text'
    ],
    [
        'id' => 'form_type',
        'name' => Loc::getMessage("skyweb24.dadata_GRID_COLUMN_TYPE"),
        'type' => 'list',
        'items' => [
            'register' => Loc::getMessage('skyweb24.dadata_FORM_TYPE_REGISTER'),
            'order' => Loc::getMessage('skyweb24.dadata_FORM_TYPE_ORDER'),
            'webform' => Loc::getMessage('skyweb24.dadata_FORM_TYPE_WEBFORM')
        ],
        'multiple' => true
    ],
];

$APPLICATION->IncludeComponent(
    'bitrix:main.ui.filter',
    '',
    [
        'FILTER_ID' => $filterId,
        'GRID_ID' => $gridId,
        'FILTER' => $filterFields,
        'ENABLE_LIVE_SEARCH' => true,
        'ENABLE_LABEL' => true
    ]
);
$filter = CUserOptions::GetOption('main.ui.filter', $filterId, []);
if (!empty($filter)) {
    if(!empty($filter['filters']) && !empty($filter['filters']['tmp_filter'])) {
        $selectedFilter = $filter['filters']['tmp_filter'];
        if(!empty($selectedFilter['fields']) && is_array($selectedFilter['fields'])) {
            $filter = array_filter($selectedFilter['fields']);
        }
        else {
            $filter = [];
        }
    }
    else {
        $filter = [];
    }
}

$gridOptions = new Options($gridId);
$snippets = new Bitrix\Main\Grid\Panel\Snippet();

$sort = $gridOptions->GetSorting([
    'sort' => ['id' => 'desc'],
    'vars' => ['by' => 'by', 'order' => 'order']
]);

$pageSizes = [
    ['NAME' => '10', 'VALUE' => '10'],
    ['NAME' => '20', 'VALUE' => '20'],
    ['NAME' => '50', 'VALUE' => '50'],
    ['NAME' => '100', 'VALUE' => '100']
];

$navOptions = $gridOptions->GetNavParams();
$nav = new PageNavigation($gridId);
$nav->allowAllRecords(false)->setPageSize($navOptions['nPageSize'])->initFromUri();

$columns = [
    [
        'id' => 'id',
        'name' => Loc::getMessage("skyweb24.dadata_GRID_COLUMN_ID"),
        'sort' => 'id',
        'default' => true
    ],
    [
        'id' => 'active',
        'name' => Loc::getMessage("skyweb24.dadata_GRID_COLUMN_ACTIVE"),
        'sort' => 'active',
        'default' => true
    ],
    [
        'id' => 'priority',
        'name' => Loc::getMessage("skyweb24.dadata_GRID_COLUMN_PRIORITY"),
        'sort' => 'priority',
        'default' => true
    ],
    [
        'id' => 'name',
        'name' => Loc::getMessage("skyweb24.dadata_GRID_COLUMN_NAME"),
        'sort' => 'form_name',
        'default' => true
    ],
    [
        'id' => 'type',
        'name' => Loc::getMessage("skyweb24.dadata_GRID_COLUMN_TYPE"),
        'sort' => 'form_type',
        'default' => true
    ],
    [
        'id' => 'created_at',
        'name' => Loc::getMessage("skyweb24.dadata_GRID_COLUMN_CREATED_AT"),
        'sort' => 'created_at',
        'default' => true
    ]
];

$result = (new ControllerForms)->getForms(
    $filter,
    $sort['sort'],
    $nav->getLimit(),
    $nav->getOffset()
);
$totalNum = $result->getCount();
$nav->setRecordCount($totalNum);
$result = $result->fetchAll();

$allowedFormTypes = ['register', 'order', 'webform'];

$rows = [];

foreach ($result as $row) {
    $formType = in_array($row['form_type'], $allowedFormTypes, true) ? $row['form_type'] : 'unknown';

    $safeId = (int)$row['id'];

    $rows[] = [
        'id' => $row['id'],
        'data' => [
            'id' => '<a href="/bitrix/admin/skyweb24_dadata_builder.php?lang=' . LANGUAGE_ID . '&id=' . htmlspecialchars($row['id'], ENT_QUOTES | ENT_HTML5) . '">' . htmlspecialchars($row['id'], ENT_QUOTES | ENT_HTML5) . '</a>',
            'active' => ($row['active'] === '1') ? Loc::getMessage('skyweb24.dadata_YES') : Loc::getMessage('skyweb24.dadata_NO'),
            'priority' => htmlspecialchars($row['priority'], ENT_QUOTES | ENT_HTML5),
            'name' => htmlspecialchars($row['form_name'], ENT_QUOTES | ENT_HTML5),
            'type' => Loc::getMessage('skyweb24.dadata_FORM_TYPE_' . strtoupper($row['form_type'])),
            'created_at' => (new \Bitrix\Main\Type\DateTime($row['created_at']))->toString()
        ],
        'actions' => [
            [
                'text' => Loc::getMessage("skyweb24.dadata_DETAIL"),
                'href' => '/bitrix/admin/skyweb24_dadata_builder.php?id=' . urlencode($row['id']),
                'default' => true,
            ],
            [
                'text' => Loc::getMessage("skyweb24.dadata_DELETE"),
                'onclick' => 'confirmDelete(' . json_encode($safeId) . ')',
            ]
        ],
    ];
}
?>
    <div style="margin-top: 1.25rem; float: right">
        <div class="ui-btn-split ui-btn-icon-add ui-btn-primary">
            <button class="ui-btn-main" onclick="clickAdminContextMenu(this)"><?= Loc::getMessage('skyweb24.dadata_ADD_FORM') ?></button>
            <button class="ui-btn-menu" onclick="BX.adminList.ShowMenu(this, [
            <?php if (Loader::includeModule('sale')): ?>{'TEXT':'<?=Loc::getMessage('skyweb24.dadata_FORM_TYPE_ORDER')?>','TITLE':'<?=Loc::getMessage('skyweb24.dadata_FORM_TYPE_ORDER')?>','ONCLICK':'BX.adminPanel.Redirect([], \'./skyweb24_dadata_builder.php?type=order&lang=ru\', event);'},<?php endif ?>
                    {'TEXT':'<?= Loc::getMessage('skyweb24.dadata_FORM_TYPE_REGISTER') ?>','TITLE':'<?= Loc::getMessage('skyweb24.dadata_FORM_TYPE_REGISTER') ?>','ONCLICK':'BX.adminPanel.Redirect([], \'./skyweb24_dadata_builder.php?type=register&lang=ru\', event);'},
            <?php if (Loader::includeModule('form')): ?>{'TEXT':'<?=Loc::getMessage('skyweb24.dadata_FORM_TYPE_WEBFORM')?>','TITLE':'<?=Loc::getMessage('skyweb24.dadata_FORM_TYPE_WEBFORM')?>','ONCLICK':'BX.adminPanel.Redirect([], \'./skyweb24_dadata_builder.php?type=webform&lang=ru\', event);'},<?php endif ?>
                    ]);"></button>
        </div>
    </div>
    <script>
        function clickAdminContextMenu(obj) {
            let parent = obj.parentNode;
            let child = parent.querySelectorAll('button');
            child[1].dispatchEvent(new Event("click"));
        }
    </script>
<?php
$APPLICATION->IncludeComponent(
    'bitrix:main.ui.grid',
    '',
    [
        'GRID_ID' => $gridId,
        'COLUMNS' => $columns,
        'ROWS' => $rows,
        'NAV_OBJECT' => $nav,
        'PAGE_SIZES' => $pageSizes,
        'AJAX_MODE' => 'Y',
        'AJAX_ID' => CAjax::getComponentID('bitrix:main.ui.grid', '.default', ''),
        'AJAX_OPTION_JUMP' => 'N',
        'AJAX_OPTION_HISTORY' => 'N',
        'SHOW_ROW_CHECKBOXES' => true,
        'SHOW_CHECK_ALL_CHECKBOXES' => true,
        'SHOW_ROW_ACTIONS_MENU' => true,
        'SHOW_GRID_SETTINGS_MENU' => true,
        'SHOW_NAVIGATION_PANEL' => true,
        'SHOW_PAGINATION' => true,
        'ENABLE_NEXT_PAGE' => true,
        'SHOW_SELECTED_COUNTER' => true,
        'SHOW_TOTAL_COUNTER' => true,
        'SHOW_PAGESIZE' => true,
        'ALLOW_COLUMNS_SORT' => true,
        'ALLOW_COLUMNS_RESIZE' => true,
        'ALLOW_HORIZONTAL_SCROLL' => true,
        'ALLOW_SORT' => true,
        'ALLOW_PIN_HEADER' => true,
        'TOTAL_ROWS_COUNT' => $totalNum,
        'SHOW_ACTION_PANEL' => true,
        'ACTION_PANEL' => [
            'GROUPS' => [
                'TYPE' => [
                    'ITEMS' => [
                        $snippets->getRemoveButton(),
                    ],
                ],
            ],
        ],
        'SHOW_SELECT_ALL_RECORDS_CHECKBOX' => true,
        'SHOW_GROUP_DELETE_BUTTON' => true,
        'SHOW_GROUP_EDIT_BUTTON' => true,
    ]
);
?>
    <script>
        function confirmDelete(formId) {
            if (confirm("<?=Loc::getMessage('skyweb24.dadata_DELETE_CONFIRM_QUESTION')?>")) {
                BX.ajax.runAction('skyweb24:dadata.api.ControllerForms.delete', {
                    data: {
                        formId: formId
                    }
                })
                    .then(e => {
                        if (e.status === 'success') {
                            let grid = BX.Main.gridManager.getInstanceById("<?=$gridId?>")
                            if (grid) {
                                grid.reload()
                            }
                        }
                    })
            }
        }
    </script>
<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_admin.php");