<?php
namespace Wbs24\Dadataapi;

class SessionRateLimiter
{
    /** Ограничивает число запросов в текущей сессии. */
    public function allow(string $key, int $limit, int $windowSeconds, ?int $now = null): bool
    {
        $now = $now ?? time();
        $rateLimit = $_SESSION[$key] ?? ['startedAt' => $now, 'count' => 0];

        if ($now - $rateLimit['startedAt'] >= $windowSeconds) {
            $rateLimit = ['startedAt' => $now, 'count' => 0];
        }

        if ($rateLimit['count'] >= $limit) {
            $_SESSION[$key] = $rateLimit;
            return false;
        }

        $rateLimit['count']++;
        $_SESSION[$key] = $rateLimit;
        return true;
    }
}
