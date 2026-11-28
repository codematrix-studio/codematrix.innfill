<?php
namespace Wbs24\Dadataapi;

use Wbs24\Dadataapi\SafeLogger\Logger;

trait Exception
{
    public function exceptionHandler($exception)
    {
        $this->createReport($this->buildExceptionReport($exception), 'exception');
        $this->lastError = $this->getPublicErrorMessage();

        http_response_code(500);
        echo $this->lastError;
        die();
    }

    /** Формирует диагностику исключительно для серверного журнала. */
    public function buildExceptionReport($exception): string
    {
        $report = [
            date('Y.m.d H:i:s'),
            $exception->getFile().'('.$exception->getLine().'): '.$exception->getMessage(),
        ];
        $trace = $exception->getTraceAsString();

        if ($trace !== '') {
            $report[] = $trace;
        }

        return implode(PHP_EOL, $report);
    }

    /** Возвращает сообщение, которое безопасно показать посетителю. */
    public function getPublicErrorMessage(): string
    {
        return 'Internal server error';
    }

    /** Записывает диагностику в отдельный журнал указанного типа. */
    public function createReport(string $report, string $type = 'exception'): bool
    {
        return (new Logger(basename(dirname(__DIR__))))->append($report, $type);
    }
}
