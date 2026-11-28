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
    public function DoInstall(): bool
    {
        global $APPLICATION;

        // Не регистрируем модуль, если клиентские файлы не удалось установить.
        if (!$this->InstallFiles()) {
            $APPLICATION->ThrowException(
                'Не удалось установить JavaScript-файл модуля. Проверьте наличие исходного файла и права на запись в /bitrix/js.'
            );

            return false;
        }

        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallEvents();

        return true;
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
        $sourceDirectory = __DIR__ . '/js';
        $sourceFile = $sourceDirectory . '/codematrix/innfill/script.js';
        $targetDirectory = Application::getDocumentRoot() . '/bitrix/js';
        $targetFile = $targetDirectory . '/codematrix/innfill/script.js';

        if (!is_file($sourceFile)) {
            return false;
        }

        if (!CopyDirFiles($sourceDirectory, $targetDirectory, true, true)) {
            return false;
        }

        // CopyDirFiles() может не сообщить об ошибке копирования отдельного файла.
        // Сверяем контрольные суммы, чтобы не считать установку успешной преждевременно.
        return is_file($targetFile)
            && hash_file('sha256', $sourceFile) === hash_file('sha256', $targetFile);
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
