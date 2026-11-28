<?

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Wbs24\Dadataapi\Lang; 

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

if (Loader::includeModule('wbs24.dadataapi')) {
    $langObject = new Lang();
    $langPhrases = $langObject->getLangPhrases();
   
    echo json_encode($langPhrases);
} else {
    echo json_encode(['error' => 'Module not found']);
}

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_after.php");
?>