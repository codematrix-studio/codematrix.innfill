<?php

namespace Skyweb24\DaData\Core\Service;

class ServiceLang
{
    private static $instance = null;
    protected $messageList = [];
    private function __clone()
    {
    }
    private function __wakeup()
    {
    }
    public static function getInstance(string $langId = "ru") : self
    {
        if (\is_null(self::$instance)) {
            self::$instance = new self($langId);
        }
        return self::$instance;
    }
    /**
     * @throws \Exception
     */
    private function __construct(string $langId = "ru")
    {
        if (!\file_exists(\dirname(__DIR__) . "/../lang/" . $langId . "/lang.php")) {
            throw new \Exception("Lang files not found");
        }
        $this->messageList = (include \dirname(__DIR__) . "/../lang/" . $langId . "/lang.php");
    }
    public function getMessage($code) : ?string
    {
        return $this->messageList[$code];
    }
}
