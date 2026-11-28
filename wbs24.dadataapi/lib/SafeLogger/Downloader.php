<?php
namespace Wbs24\Dadataapi\SafeLogger;

class Downloader
{
    private $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    public function send(string $type, string $part = 'current'): bool
    {
        $contents = $this->logger->getContents($type, $part);

        if ($contents === null) {
            return false;
        }

        header('Content-Type: text/plain; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$this->logger->getDownloadName($type, $part).'"');
        header('X-Content-Type-Options: nosniff');
        echo $contents;

        return true;
    }
}
