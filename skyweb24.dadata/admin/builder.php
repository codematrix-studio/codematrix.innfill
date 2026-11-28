<?php require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_before.php");

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_after.php");

$moduleId = 'skyweb24.dadata';
Loader::includeModule($moduleId);
Loader::includeModule('form');
Extension::load('skyweb24.dadata');
Extension::load("ui.alerts");
Extension::load("ui.buttons");
Extension::load("ui.forms");
Extension::load("ui.notification");

$APPLICATION->SetTitle(Loc::getMessage("skyweb24.dadata_title"));
?>
    <div id="app"></div>
    <script>
        BX.ready(e => {
            FormBuilder("#app")
        })
    </script>
<?php require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_admin.php");