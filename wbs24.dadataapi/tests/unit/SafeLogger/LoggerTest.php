<?php
namespace Wbs24\Dadataapi\SafeLogger;

use PHPUnit\Framework\TestCase;

class LoggerTest extends TestCase
{
    private $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'safe_logger_test_'.bin2hex(random_bytes(8));
        mkdir($this->directory, 0700);
    }

    protected function tearDown(): void
    {
        foreach (['exception.current.log', 'exception.old.log', '.lock'] as $fileName) {
            @unlink($this->directory.DIRECTORY_SEPARATOR.$fileName);
        }

        @rmdir($this->directory);
    }

    public function testWritesAndReadsCurrentFile(): void
    {
        $logger = new Logger('wbs24.dadataapi', $this->directory);

        $this->assertTrue($logger->append('Первая запись'));
        $this->assertTrue($logger->append('Вторая запись'));
        $this->assertSame(
            'Первая запись'.PHP_EOL.PHP_EOL.'Вторая запись'.PHP_EOL.PHP_EOL,
            $logger->getContents('exception')
        );
        $this->assertSame(['current'], $logger->getAvailableParts('exception'));
    }

    public function testRotatesCurrentFileToOldFile(): void
    {
        $logger = new Logger('wbs24.dadataapi', $this->directory);
        $firstRecord = str_repeat('a', 10485760 - strlen(PHP_EOL.PHP_EOL));

        $this->assertTrue($logger->append($firstRecord));
        $this->assertTrue($logger->append('Новая запись'));

        $this->assertSame($firstRecord.PHP_EOL.PHP_EOL, $logger->getContents('exception', 'old'));
        $this->assertSame('Новая запись'.PHP_EOL.PHP_EOL, $logger->getContents('exception', 'current'));
        $this->assertSame(['current', 'old'], $logger->getAvailableParts('exception'));
    }

    public function testBuildsSafeDownloadName(): void
    {
        $logger = new Logger('wbs24.dadataapi', $this->directory);

        $this->assertSame('wbs24_dadataapi_exception_current.txt', $logger->getDownloadName('exception'));
        $this->assertSame('wbs24_dadataapi_api_requests_old.txt', $logger->getDownloadName('API requests', 'old'));
        $this->assertSame('wbs24_dadataapi_general_current.txt', $logger->getDownloadName('../../'));
    }

    public function testLoggerExceptionIsBitrixSystemException(): void
    {
        $this->assertTrue(is_subclass_of(LoggerException::class, \Bitrix\Main\SystemException::class));
    }
}
