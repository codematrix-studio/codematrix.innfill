<?php

declare(strict_types=1);

/**
 * Проверяет область очистки модуля при удалении без запуска настоящего Bitrix.
 *
 * Заглушки фиксируют вызовы D7 API: тест подтверждает, что установщик снимает
 * собственный обработчик, удаляет только каталог своего JavaScript и очищает
 * настройки и регистрацию только собственного модуля.
 */

namespace Bitrix\Main\Localization {
    class Loc
    {
        public static function loadMessages(string $file): void
        {
        }

        public static function getMessage(string $code): string
        {
            return $code;
        }
    }
}

namespace Bitrix\Main {
    class Application
    {
        public static function getDocumentRoot(): string
        {
            return '/test/document-root';
        }
    }

    class EventManager
    {
        private static ?self $instance = null;
        public array $unregisteredHandlers = [];

        public static function getInstance(): self
        {
            return self::$instance ??= new self();
        }

        public function unRegisterEventHandler(...$arguments): void
        {
            $this->unregisteredHandlers[] = $arguments;
        }
    }

    class ModuleManager
    {
        public static array $unregisteredModules = [];

        public static function unRegisterModule(string $moduleId): void
        {
            self::$unregisteredModules[] = $moduleId;
        }
    }
}

namespace Bitrix\Main\Config {
    class Option
    {
        public static array $deletedModules = [];

        public static function delete(string $moduleId): void
        {
            self::$deletedModules[] = $moduleId;
        }
    }
}

namespace Bitrix\Main\IO {
    class Directory
    {
        public static array $checkedPaths = [];
        public static array $deletedPaths = [];

        public static function isDirectoryExists(string $path): bool
        {
            self::$checkedPaths[] = $path;

            return true;
        }

        public static function deleteDirectory(string $path): void
        {
            self::$deletedPaths[] = $path;
        }
    }
}

namespace {
    class CModule
    {
    }

    require_once __DIR__ . '/../install/index.php';

    $module = new \codematrix_innfill();
    $module->DoUninstall();

    $expectedModuleId = 'codematrix.innfill';
    $expectedJsDirectory = '/test/document-root/bitrix/js/codematrix/innfill';
    $expectedHandler = [
        'main',
        'OnEpilog',
        $expectedModuleId,
        '\\CodeMatrix\\InnFill\\EventHandler',
        'onEpilog',
    ];

    $checks = [
        'only the module-owned JavaScript directory is checked'
            => \Bitrix\Main\IO\Directory::$checkedPaths === [$expectedJsDirectory],
        'only the module-owned JavaScript directory is deleted'
            => \Bitrix\Main\IO\Directory::$deletedPaths === [$expectedJsDirectory],
        'the module event handler is unregistered'
            => \Bitrix\Main\EventManager::getInstance()->unregisteredHandlers === [$expectedHandler],
        'only the module options are deleted'
            => \Bitrix\Main\Config\Option::$deletedModules === [$expectedModuleId],
        'only the module registration is removed'
            => \Bitrix\Main\ModuleManager::$unregisteredModules === [$expectedModuleId],
    ];

    $failed = 0;
    foreach ($checks as $name => $passed) {
        fwrite($passed ? STDOUT : STDERR, sprintf("[%s] %s\n", $passed ? 'PASS' : 'FAIL', $name));
        if (!$passed) {
            $failed++;
        }
    }

    if ($failed > 0) {
        fwrite(STDERR, sprintf("Installer lifecycle tests failed: %d of %d.\n", $failed, count($checks)));
        exit(1);
    }

    fwrite(STDOUT, sprintf("All %d installer lifecycle tests passed.\n", count($checks)));
}
