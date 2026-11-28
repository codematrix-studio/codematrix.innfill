<?php
namespace Wbs24\Dadataapi\SafeLogger;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Diag\EventLogger;

class Logger
{
    private const DOWNLOAD_LIMIT = 1000;
    private const MAX_FILE_SIZE = 10485760;
    private const DIRECTORY_OPTION = 'safe_logger_directory';
    private const TYPES_OPTION = 'safe_logger_audit_types';

    private $moduleId;
    private $directory;

    public function __construct(string $moduleId, ?string $directory = null)
    {
        $this->moduleId = $moduleId;
        $this->directory = $directory;
    }

    public function append(string $report, string $type = 'exception'): bool
    {
        try {
            $directory = $this->getDirectory();

            if ($directory !== null) {
                $this->appendToFile($directory, $this->normalizeType($type), $this->formatRecord($report));
                return true;
            }
        } catch (\Throwable $exception) {
            // При проблеме с файловой системой пробуем системный журнал Bitrix.
            if ($this->directory !== null) {
                throw $exception;
            }
        }

        try {
            $this->appendToEventLog($report, $type);
            return true;
        } catch (\Throwable $exception) {
            throw new LoggerException('Cannot write diagnostic journal.', 0, $exception);
        }
    }

    public function getContents(string $type, string $part = 'current'): ?string
    {
        $part = $this->normalizePart($part);
        $directory = $this->getDirectory(false);

        if ($directory !== null) {
            return $this->readFile($directory, $this->normalizeType($type), $part);
        }

        return $part === 'old' ? null : $this->getEventLogContents($type);
    }

    public function exists(string $type, string $part = 'current'): bool
    {
        return $this->getContents($type, $part) !== null;
    }

    /** @return string[] */
    public function getAvailableParts(string $type): array
    {
        $parts = [];

        foreach (['current', 'old'] as $part) {
            if ($this->exists($type, $part)) {
                $parts[] = $part;
            }
        }

        return $parts;
    }

    public function usesDatabaseBackend(): bool
    {
        return $this->getDirectory() === null;
    }

    public function getDownloadName(string $type, string $part = 'current'): string
    {
        return $this->normalizeModuleId().'_'.$this->normalizeType($type).'_'.$this->normalizePart($part).'.txt';
    }

    public function formatRecord(string $report): string
    {
        return rtrim($report).PHP_EOL.PHP_EOL;
    }

    public function normalizeType(string $type): string
    {
        $type = strtolower(trim($type));
        $type = preg_replace('/[^a-z0-9_]+/', '_', $type);
        $type = trim($type, '_');

        return $type !== '' ? substr($type, 0, 32) : 'general';
    }

    public static function getRegisteredAuditTypes(string $moduleId): array
    {
        $types = json_decode(Option::get($moduleId, self::TYPES_OPTION, '[]'), true);

        if (!is_array($types)) {
            return [];
        }

        $types = array_filter($types, static function ($type): bool {
            return is_string($type) && preg_match('/^[A-Z0-9_]{1,255}$/', $type) === 1;
        });

        return array_values(array_unique($types));
    }

    private function appendToFile(string $directory, string $type, string $record): void
    {
        $lock = $this->openFile($directory.DIRECTORY_SEPARATOR.'.lock');

        try {
            if (!flock($lock, LOCK_EX)) {
                throw new \RuntimeException('Cannot lock diagnostic journal.');
            }

            $currentPath = $this->getFilePath($directory, $type, 'current');
            $currentSize = $this->getFileSize($currentPath);

            if ($currentSize > 0 && $currentSize + strlen($record) > self::MAX_FILE_SIZE) {
                $this->rotate($directory, $type, $currentPath);
            }

            $handle = $this->openFile($currentPath);

            try {
                $this->writeAll($handle, $record);
            } finally {
                fclose($handle);
            }
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    private function rotate(string $directory, string $type, string $currentPath): void
    {
        $oldPath = $this->getFilePath($directory, $type, 'old');

        $this->assertNotLink($currentPath);
        $this->assertNotLink($oldPath);

        if (is_file($oldPath) && !unlink($oldPath)) {
            throw new \RuntimeException('Cannot replace previous diagnostic journal.');
        }

        if (!rename($currentPath, $oldPath)) {
            throw new \RuntimeException('Cannot rotate diagnostic journal.');
        }

        @chmod($oldPath, 0600);
    }

    private function readFile(string $directory, string $type, string $part): ?string
    {
        $path = $this->getFilePath($directory, $type, $part);

        if (!is_file($path)) {
            return null;
        }

        $this->assertNotLink($path);
        $contents = file_get_contents($path);

        return $contents === false ? null : $contents;
    }

    private function appendToEventLog(string $report, string $type): void
    {
        $auditType = $this->getAuditType($type);
        (new EventLogger($this->moduleId, $auditType))->error($this->formatRecord($report));

        try {
            $this->rememberAuditType($auditType);
        } catch (\Throwable $exception) {
            // Запись уже успешно создана; отсутствие типа только отложит её очистку.
        }
    }

    private function getEventLogContents(string $type): ?string
    {
        $events = \CEventLog::GetList(
            ['ID' => 'DESC'],
            [
                '=MODULE_ID' => $this->moduleId,
                '=AUDIT_TYPE_ID' => $this->getAuditType($type),
            ],
            ['nTopCount' => self::DOWNLOAD_LIMIT]
        );
        $contents = [];

        while ($event = $events->Fetch()) {
            $contents[] = '['.$event['TIMESTAMP_X'].'] '.$event['DESCRIPTION'];
        }

        return $contents === [] ? null : implode(PHP_EOL.PHP_EOL, $contents).PHP_EOL;
    }

    private function rememberAuditType(string $auditType): void
    {
        $types = self::getRegisteredAuditTypes($this->moduleId);

        if (in_array($auditType, $types, true)) {
            return;
        }

        $types[] = $auditType;
        Option::set($this->moduleId, self::TYPES_OPTION, json_encode($types));
    }

    private function getDirectory(bool $create = true): ?string
    {
        if ($this->directory !== null) {
            return $this->directory;
        }

        $storedDirectory = Option::get($this->moduleId, self::DIRECTORY_OPTION, '');

        if ($storedDirectory !== '' && $this->isSafeDirectory($storedDirectory)) {
            return $storedDirectory;
        }

        if (!$create) {
            return null;
        }

        foreach ($this->getBaseDirectories() as $baseDirectory) {
            try {
                $directory = $baseDirectory.DIRECTORY_SEPARATOR.'.'.$this->normalizeModuleId().'_'.bin2hex(random_bytes(16));
            } catch (\Throwable $exception) {
                continue;
            }

            if (!@mkdir($directory, 0700) && !is_dir($directory)) {
                continue;
            }

            @chmod($directory, 0700);

            if ($this->isSafeDirectory($directory)) {
                Option::set($this->moduleId, self::DIRECTORY_OPTION, $directory);
                return $directory;
            }
        }

        return null;
    }

    private function getBaseDirectories(): array
    {
        $directories = [getenv('HOME'), getenv('USERPROFILE'), sys_get_temp_dir()];
        $result = [];

        foreach ($directories as $directory) {
            if (!is_string($directory) || $directory === '') {
                continue;
            }

            $directory = realpath($directory);

            if ($directory === false || $this->isInsideDocumentRoot($directory)) {
                continue;
            }

            $result[$directory] = $directory;
        }

        return array_values($result);
    }

    private function isSafeDirectory(string $directory): bool
    {
        if (!is_dir($directory) || is_link($directory) || $this->isInsideDocumentRoot($directory)) {
            return false;
        }

        if (DIRECTORY_SEPARATOR === '\\') {
            return true;
        }

        return (fileperms($directory) & 0077) === 0;
    }

    private function isInsideDocumentRoot(string $path): bool
    {
        $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
        $realPath = realpath($path);

        if ($documentRoot === false || $realPath === false) {
            return false;
        }

        return $realPath === $documentRoot
            || strpos($realPath.DIRECTORY_SEPARATOR, $documentRoot.DIRECTORY_SEPARATOR) === 0;
    }

    private function getFilePath(string $directory, string $type, string $part): string
    {
        return $directory.DIRECTORY_SEPARATOR.$type.'.'.$part.'.log';
    }

    private function openFile(string $path)
    {
        $this->assertNotLink($path);
        $handle = fopen($path, 'c+b');

        if ($handle === false) {
            throw new \RuntimeException('Cannot open diagnostic journal.');
        }

        @chmod($path, 0600);

        return $handle;
    }

    private function writeAll($handle, string $record): void
    {
        if (fseek($handle, 0, SEEK_END) !== 0) {
            throw new \RuntimeException('Cannot seek diagnostic journal.');
        }

        $length = strlen($record);
        $written = 0;

        while ($written < $length) {
            $result = fwrite($handle, substr($record, $written));

            if ($result === false || $result === 0) {
                throw new \RuntimeException('Cannot write diagnostic journal.');
            }

            $written += $result;
        }
    }

    private function getFileSize(string $path): int
    {
        $this->assertNotLink($path);
        clearstatcache(true, $path);

        return is_file($path) ? (int) filesize($path) : 0;
    }

    private function assertNotLink(string $path): void
    {
        if (is_link($path)) {
            throw new \RuntimeException('Symbolic links are not allowed for diagnostic journals.');
        }
    }

    private function getAuditType(string $type): string
    {
        return strtoupper($this->normalizeModuleId().'_'.$this->normalizeType($type));
    }

    private function normalizeModuleId(): string
    {
        return str_replace('.', '_', strtolower($this->moduleId));
    }

    private function normalizePart(string $part): string
    {
        return $part === 'old' ? 'old' : 'current';
    }
}
