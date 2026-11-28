<?php
use Bitrix\Main\Application;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\EventManager;

class ox8ru_dadatainn extends CModule
{
    public $MODULE_ID = 'ox8ru.dadatainn';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION      = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];

        $this->MODULE_NAME        = 'OX8.RU: Поиск в DaData по ИНН и автозаполнение реквизитов заказа';
        $this->MODULE_DESCRIPTION = 'Подсказки DaData по ИНН и автозаполнение реквизитов в форме заказа, с поддержкой многосайтовости.';
        $this->PARTNER_NAME       = 'ox8ru';
        $this->PARTNER_URI        = 'https://ox8.ru/';
    }

    public function DoInstall()
    {
        ModuleManager::registerModule($this->MODULE_ID);

        $this->InstallDB();
        $this->InstallFiles();
        $this->InstallEvents();
    }

    public function DoUninstall()
    {
        $this->UnInstallEvents();
        $this->UnInstallFiles();
        $this->UnInstallDB();

        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    public function InstallDB()
    {
        \Bitrix\Main\Loader::includeModule($this->MODULE_ID);

        try {
            \Ox8ru\DadataInn\Internals\SettingsTable::getEntity()->createDbTable();
        } catch (\Exception $e) {

        }
    }

    public function UnInstallDB()
    {
        \Bitrix\Main\Loader::includeModule($this->MODULE_ID);
        $connection = Application::getConnection();
        $tableName  = \Ox8ru\DadataInn\Internals\SettingsTable::getTableName();

        if ($connection->isTableExists($tableName)) {
            $connection->dropTable($tableName);
        }
    }

    public function InstallFiles()
    {
        CopyDirFiles(
            __DIR__ . '/js',
            $_SERVER['DOCUMENT_ROOT'] . '/bitrix/js/ox8ru.dadatainn/',
            true,
            true
        );

        return true;
    }

    public function UnInstallFiles()
    {
        DeleteDirFilesEx('/bitrix/js/ox8ru.dadatainn/');
        return true;
    }

    public function InstallEvents()
    {
        $eventManager = EventManager::getInstance();

        $eventManager->registerEventHandler(
            'main',
            'OnBeforeProlog',
            $this->MODULE_ID,
            '\Ox8ru\DadataInn\EventHandlers',
            'onBeforeProlog'
        );
    }

    public function UnInstallEvents()
    {
        $eventManager = EventManager::getInstance();

        $eventManager->unRegisterEventHandler(
            'main',
            'OnBeforeProlog',
            $this->MODULE_ID,
            '\Ox8ru\DadataInn\EventHandlers',
            'onBeforeProlog'
        );
    }
}
