<?
namespace Wbs24\Dadataapi;

use Bitrix\Main\Page\Asset;

class Handlers
{
    protected $orderPage;
    protected $turnOn;

    public function __construct($objects = [])
    {
        $this->main = $objects['Main'] ?? new Main();
        $this->moduleId = $this->main->getModuleId();
        $this->wrappers = new Wrappers($objects);

        $this->orderPage = $this->wrappers->Option->get($this->moduleId, "orderPage");
        $this->turnOn = $this->wrappers->Option->get($this->moduleId, "turnOn");
    }

    public static function onProlog()
    {
        global $APPLICATION;
        $curPage = $APPLICATION->GetCurPage();
        $handlers = new Handlers();
        $orderPage = $handlers->orderPage;
        $turnOn = $handlers->turnOn;

        if ((strpos($curPage, $orderPage) !== false) && ($turnOn == 'Y')) {
            Asset::getInstance()->addCss("/bitrix/css/wbs24.dadataapi/styles.css");
            Asset::getInstance()->addJs("/bitrix/js/wbs24.dadataapi/Main.js");
        }
    }
}
