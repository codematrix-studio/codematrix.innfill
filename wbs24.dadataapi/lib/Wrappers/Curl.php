<?php
namespace Wbs24\Dadataapi\Wrappers;

class Curl
{
    /** Обёртка над cURL нужна для изоляции нативных функций в тестах. */
    public function init(string $url)
    {
        return curl_init($url);
    }

    public function setOpt($handle, int $option, $value): bool
    {
        return curl_setopt($handle, $option, $value);
    }

    public function exec($handle)
    {
        return curl_exec($handle);
    }

    public function close($handle): void
    {
        curl_close($handle);
    }
}
