<?php

use Bitrix\Main\Application;
use Bitrix\Main\EventManager;
use Bitrix\Main\IO\Directory;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Config\Option;

Loc::loadMessages(__FILE__);

/**
 * Установщик модуля автозаполнения реквизитов по ИНН.
 */
class codematrix_innfill extends CModule
{
    public $MODULE_ID = 'codematrix.innfill';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME = 'CodeMatrix STUDIO';
    public $PARTNER_URI = 'https://codematrix-studio.github.io/';

    /**
     * Загружает сведения о версии и описание модуля.
     */
    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('CODEMATRIX_INNFILL_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('CODEMATRIX_INNFILL_MODULE_DESCRIPTION');
    }

    /**
     * Регистрирует модуль, копирует файлы и подключает обработчики событий.
     */
    public function DoInstall(): void
    {
        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallFiles();
        $this->InstallEvents();
    }

    /**
     * Отключает обработчики и удаляет файлы и настройки модуля.
     */
    public function DoUninstall(): void
    {
        $this->UnInstallEvents();
        $this->UnInstallFiles();
        Option::delete($this->MODULE_ID);
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    /**
     * Копирует клиентские файлы модуля в каталог ядра Битрикс.
     */
    public function InstallFiles(): bool
    {
        CopyDirFiles(
            __DIR__ . '/js',
            Application::getDocumentRoot() . '/bitrix/js',
            true,
            true
        );

        return true;
    }

    /**
     * Удаляет только принадлежащий модулю каталог JavaScript.
     */
    public function UnInstallFiles(): bool
    {
        $moduleJsDirectory = Application::getDocumentRoot() . '/bitrix/js/codematrix/innfill';

        if (Directory::isDirectoryExists($moduleJsDirectory)) {
            Directory::deleteDirectory($moduleJsDirectory);
        }

        return true;
    }

    /**
     * Регистрирует обработчик подключения клиентского скрипта.
     */
    public function InstallEvents(): void
    {
        EventManager::getInstance()->registerEventHandler(
            'main',
            'OnEpilog',
            $this->MODULE_ID,
            '\\CodeMatrix\\InnFill\\EventHandler',
            'onEpilog'
        );
    }

    /**
     * Снимает обработчик подключения клиентского скрипта.
     */
    public function UnInstallEvents(): void
    {
        EventManager::getInstance()->unRegisterEventHandler(
            'main',
            'OnEpilog',
            $this->MODULE_ID,
            '\\CodeMatrix\\InnFill\\EventHandler',
            'onEpilog'
        );
    }
}
