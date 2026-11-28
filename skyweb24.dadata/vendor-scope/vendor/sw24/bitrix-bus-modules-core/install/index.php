<?php

namespace Skyweb24\DaData;

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\EventManager;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Type\DateTime;
use Skyweb24\DaData\Skyweb24\Chatgptseo\Controller\Event\EventIncludeExtension;
use Skyweb24\DaData\Skyweb24\Chatgptseo\Controller\Event\GridManager;
class skyweb24_bitrix_bus_modules_core extends \CModule
{
    const MODULE_ID = 'skyweb24.bitrix_bus_modules_core';
    var $MODULE_ID = self::MODULE_ID;
    var $MODULE_VERSION;
    var $MODULE_VERSION_DATE;
    var $MODULE_NAME;
    var $MODULE_DESCRIPTION;
    function __construct()
    {
        $arModuleVersion = [];
        include \dirname(__FILE__) . "/version.php";
        $this->MODULE_VERSION = $arModuleVersion["VERSION"];
        $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        $this->MODULE_NAME = self::MODULE_ID;
        $this->MODULE_DESCRIPTION = "Module for development package 'bitrix bus modules core'";
        $this->PARTNER_NAME = "";
        $this->PARTNER_URI = "";
    }
    function DoInstall()
    {
        RegisterModule(self::MODULE_ID);
    }
    function DoUninstall()
    {
        UnRegisterModule(self::MODULE_ID);
    }
    function InstallDB($arParams = [])
    {
    }
    function UninstallDB($arParams = [])
    {
    }
    function InstallEvents()
    {
    }
    function UninstallEvents()
    {
    }
    function InstallAgents()
    {
    }
    function UninstallAgents()
    {
    }
    function InstallFiles($arParams = [])
    {
    }
    function UninstallFiles()
    {
    }
}
\class_alias('Skyweb24\\DaData\\skyweb24_bitrix_bus_modules_core', 'skyweb24_bitrix_bus_modules_core', \false);
