<?php
namespace Wbs24\Dadataapi;

class ExceptionTest extends BitrixTestCase
{
    public function testKeepsExceptionDetailsOutOfPublicMessage(): void
    {
        $handler = new class {
            use Exception;
        };
        $exception = new \RuntimeException('Database password is invalid');

        $report = $handler->buildExceptionReport($exception);
        $publicMessage = $handler->getPublicErrorMessage();

        $this->assertStringContainsString('Database password is invalid', $report);
        $this->assertStringContainsString($exception->getFile(), $report);
        $this->assertNotSame(PHP_EOL, substr($report, -strlen(PHP_EOL)));
        $this->assertSame('Internal server error', $publicMessage);
        $this->assertStringNotContainsString('Database password is invalid', $publicMessage);
        $this->assertStringNotContainsString($exception->getFile(), $publicMessage);
    }
}
