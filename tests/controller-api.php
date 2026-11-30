<?php

declare(strict_types=1);

/**
 * Проверяет обработку ответов DaData и ограничение частоты запросов контроллером.
 * Запускается отдельно от Bitrix с тестовыми заглушками его API.
 */

namespace Bitrix\Main\Engine {
    class Controller
    {
    }
}

namespace Bitrix\Main\Engine\ActionFilter {
    class HttpMethod
    {
        public const METHOD_POST = 'POST';

        public function __construct(...$arguments)
        {
        }
    }

    class Csrf
    {
    }
}

namespace Bitrix\Main {
    class ArgumentException extends \Exception
    {
    }
}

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

namespace Bitrix\Main\Web {
    class HttpClient
    {
        public static int $instances = 0;
        public static int $status = 200;
        public static string|false $body = '{"suggestions":[]}';
        public static array $requests = [];
        public static array $options = [];
        public static ?\Throwable $postException = null;

        public function __construct(array $options = [])
        {
            self::$instances++;
            self::$options = $options;
        }

        public function setHeader(string $name, string $value, bool $replace = false): void
        {
        }

        public function post(string $url, string $content): string|false
        {
            self::$requests[] = ['url' => $url, 'content' => $content];

            if (self::$postException !== null) {
                throw self::$postException;
            }

            return self::$body;
        }

        public function getStatus(): int
        {
            return self::$status;
        }

        public static function reset(): void
        {
            self::$instances = 0;
            self::$status = 200;
            self::$body = '{"suggestions":[]}';
            self::$requests = [];
            self::$options = [];
            self::$postException = null;
        }
    }

    class Json
    {
        public static function encode($value): string
        {
            return json_encode($value, JSON_THROW_ON_ERROR);
        }

        public static function decode(string $value)
        {
            try {
                return json_decode($value, true, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException $exception) {
                throw new \Bitrix\Main\ArgumentException($exception->getMessage());
            }
        }
    }
}

namespace CodeMatrix\InnFill {
    class Settings
    {
        public static array $siteSettings = [
            'enabled' => true,
            'api_key' => 'test-api-key',
        ];

        public static function getSiteSettings(string $siteId): array
        {
            return self::$siteSettings;
        }
    }
}

namespace {
    define('SITE_ID', 's1');

    require_once __DIR__ . '/../lib/InnValidator.php';
    require_once __DIR__ . '/../lib/DadataResponse.php';
    require_once __DIR__ . '/../lib/Controller/Dadata.php';

    if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
        fwrite(STDERR, "FAIL: cannot start PHP session for rate-limit tests\n");
        exit(1);
    }

    $controller = new \CodeMatrix\InnFill\Controller\Dadata();
    $failed = 0;
    $checks = 0;

    $check = static function (string $name, bool $passed) use (&$failed, &$checks): void {
        $checks++;
        fwrite($passed ? STDOUT : STDERR, sprintf("[%s] %s\n", $passed ? 'PASS' : 'FAIL', $name));
        if (!$passed) {
            $failed++;
        }
    };

    $reset = static function (): void {
        \Bitrix\Main\Web\HttpClient::reset();
        $_SESSION['CODEMATRIX_INNFILL_RATE_LIMIT'] = [];
        \CodeMatrix\InnFill\Settings::$siteSettings = [
            'enabled' => true,
            'api_key' => 'test-api-key',
        ];
    };

    // Успешный ответ DaData корректно нормализуется.
    $reset();
    \Bitrix\Main\Web\HttpClient::$body = json_encode([
        'suggestions' => [[
            'value' => 'ООО Ромашка',
            'data' => [
                'inn' => '7707083893',
                'kpp' => '770701001',
                'ogrn' => '1027700132195',
                'address' => ['unrestricted_value' => 'Москва'],
            ],
        ]],
    ], JSON_THROW_ON_ERROR);
    $response = $controller->findByInnAction('7707083893');
    $check(
        'successful DaData response is normalized',
        ($response['status'] ?? null) === 'ok'
            && ($response['data']['name'] ?? null) === 'ООО Ромашка'
            && (json_decode(\Bitrix\Main\Web\HttpClient::$requests[0]['content'] ?? '', true)['count'] ?? null) === 300
            && \Bitrix\Main\Web\HttpClient::$options === ['socketTimeout' => 5, 'streamTimeout' => 5]
            && \Bitrix\Main\Web\HttpClient::$instances === 1
    );

    // Пустой результат — это not_found, а не ошибка API.
    $reset();
    \Bitrix\Main\Web\HttpClient::$body = '{"suggestions":[]}';
    $response = $controller->findByInnAction('7707083893');
    $check('empty DaData result returns not_found', ($response['status'] ?? null) === 'not_found');

    // Проверяем преобразование основных HTTP-ошибок на уровне контроллера.
    foreach ([401 => 'API_KEY_REJECTED', 403 => 'API_KEY_REJECTED', 429 => 'API_RATE_LIMIT', 500 => 'SERVICE_UNAVAILABLE'] as $status => $code) {
        $reset();
        \Bitrix\Main\Web\HttpClient::$status = $status;
        \Bitrix\Main\Web\HttpClient::$body = false;
        $response = $controller->findByInnAction('7707083893');
        $check(
            sprintf('HTTP %d is mapped to %s', $status, $code),
            ($response['status'] ?? null) === 'error'
                && ($response['message'] ?? null) === 'CODEMATRIX_INNFILL_DADATA_' . $code
        );
    }

    // Некорректный JSON от провайдера не должен приводить к фатальной ошибке.
    $reset();
    \Bitrix\Main\Web\HttpClient::$body = '{invalid json';
    $response = $controller->findByInnAction('7707083893');
    $check(
        'malformed DaData JSON returns INVALID_RESPONSE',
        ($response['message'] ?? null) === 'CODEMATRIX_INNFILL_DADATA_INVALID_RESPONSE'
    );

    // Сетевое исключение (в том числе исключение при таймауте) возвращается
    // клиенту как контролируемая ошибка, а не как фатальное завершение запроса.
    $reset();
    \Bitrix\Main\Web\HttpClient::$postException = new \RuntimeException('Simulated socket timeout');
    $response = $controller->findByInnAction('7707083893');
    $check(
        'network exception returns a controlled REQUEST_FAILED response',
        ($response['status'] ?? null) === 'error'
            && ($response['message'] ?? null) === 'CODEMATRIX_INNFILL_DADATA_REQUEST_FAILED'
            && \Bitrix\Main\Web\HttpClient::$instances === 1
    );

    // Если HTTP-клиент вернул false без HTTP-статуса, контроллер всё равно
    // возвращает штатную ошибку API и не передаёт необработанный результат.
    $reset();
    \Bitrix\Main\Web\HttpClient::$status = 0;
    \Bitrix\Main\Web\HttpClient::$body = false;
    $response = $controller->findByInnAction('7707083893');
    $check(
        'failed HTTP transport response returns a controlled HTTP_ERROR response',
        ($response['status'] ?? null) === 'error'
            && ($response['message'] ?? null) === 'CODEMATRIX_INNFILL_DADATA_HTTP_ERROR'
    );

    // Без API-ключа внешний HTTP-запрос не выполняется.
    $reset();
    \CodeMatrix\InnFill\Settings::$siteSettings['api_key'] = '';
    $response = $controller->findByInnAction('7707083893');
    $check(
        'missing API key prevents HTTP request',
        ($response['message'] ?? null) === 'CODEMATRIX_INNFILL_DADATA_API_KEY_NOT_CONFIGURED'
            && \Bitrix\Main\Web\HttpClient::$instances === 0
    );

    // Отсутствие API-ключа не должно расходовать лимит DaData.
    $reset();
    \CodeMatrix\InnFill\Settings::$siteSettings['api_key'] = '';
    $controller->findByInnAction('7707083893');
    $check(
        'missing API key does not consume the DaData rate limit',
        ($_SESSION['CODEMATRIX_INNFILL_RATE_LIMIT']['s1'] ?? []) === []
    );

    // Подсказки по названию проверяются на уровне действия контроллера.
    $reset();
    \Bitrix\Main\Web\HttpClient::$body = json_encode([
        'suggestions' => [[
            'value' => 'ООО Ромашка',
            'data' => [
                'inn' => '7707083893',
                'kpp' => '770701001',
                'ogrn' => '1027700132195',
                'address' => ['unrestricted_value' => 'Москва'],
            ],
        ]],
    ], JSON_THROW_ON_ERROR);
    $response = $controller->suggestByNameAction('  ООО Ромашка  ');
    $request = \Bitrix\Main\Web\HttpClient::$requests[0] ?? [];
    $requestData = json_decode($request['content'] ?? '', true);
    $check(
        'company-name suggestions are requested and normalized',
        ($response['status'] ?? null) === 'ok'
            && ($response['suggestions'][0]['name'] ?? null) === 'ООО Ромашка'
            && ($response['suggestions'][0]['inn'] ?? null) === '7707083893'
            && str_ends_with($request['url'] ?? '', '/suggest/party')
            && ($requestData['query'] ?? null) === 'ООО Ромашка'
            && ($requestData['count'] ?? null) === 7
    );

    $reset();
    \Bitrix\Main\Web\HttpClient::$body = '{"suggestions":[]}';
    $response = $controller->suggestByNameAction('Ром');
    $check(
        'empty company-name suggestions return an empty list',
        ($response['status'] ?? null) === 'ok'
            && ($response['suggestions'] ?? null) === []
    );

    $reset();
    $response = $controller->suggestByNameAction('ОО');
    $check(
        'short company-name query is rejected before HTTP request',
        ($response['message'] ?? null) === 'CODEMATRIX_INNFILL_DADATA_QUERY_TOO_SHORT'
            && \Bitrix\Main\Web\HttpClient::$instances === 0
    );

    $reset();
    $response = $controller->suggestByNameAction(str_repeat('А', 151));
    $check(
        'overlong company-name query has a dedicated error',
        ($response['message'] ?? null) === 'CODEMATRIX_INNFILL_DADATA_QUERY_TOO_LONG'
            && \Bitrix\Main\Web\HttpClient::$instances === 0
    );

    $reset();
    \Bitrix\Main\Web\HttpClient::$status = 429;
    \Bitrix\Main\Web\HttpClient::$body = false;
    $response = $controller->suggestByNameAction('ООО Ромашка');
    $check(
        'company-name suggestion HTTP 429 is mapped to DaData rate limit',
        ($response['message'] ?? null) === 'CODEMATRIX_INNFILL_DADATA_API_RATE_LIMIT'
    );

    // 29 запросов разрешены; следующий, тридцатый, также разрешён.
    $reset();
    $_SESSION['CODEMATRIX_INNFILL_RATE_LIMIT']['s1'] = array_fill(0, 29, time());
    $response = $controller->findByInnAction('7707083893');
    $check(
        '30th request is allowed',
        ($response['status'] ?? null) === 'not_found'
            && count($_SESSION['CODEMATRIX_INNFILL_RATE_LIMIT']['s1']) === 30
    );

    // 31-й запрос в том же 60-секундном окне блокируется до HTTP-клиента.
    \Bitrix\Main\Web\HttpClient::reset();
    $response = $controller->findByInnAction('7707083893');
    $check(
        '31st request is rate-limited before DaData HTTP client creation',
        ($response['code'] ?? null) === 'rate_limit'
            && \Bitrix\Main\Web\HttpClient::$instances === 0
    );

    // Счётчики одного клиента изолированы по SITE_ID: лимит сайта s1
    // не должен блокировать обращения в рамках сайта s2.
    $reset();
    $rateLimitMethod = new \ReflectionMethod(\CodeMatrix\InnFill\Controller\Dadata::class, 'isRateLimitExceeded');
    $rateLimitMethod->setAccessible(true);
    $_SESSION['CODEMATRIX_INNFILL_RATE_LIMIT']['s1'] = array_fill(0, 30, time());
    $siteTwoAllowed = $rateLimitMethod->invoke($controller, 's2');
    $siteOneBlocked = $rateLimitMethod->invoke($controller, 's1');
    $check(
        'rate-limit counters are isolated per site',
        $siteTwoAllowed === false
            && $siteOneBlocked === true
            && count($_SESSION['CODEMATRIX_INNFILL_RATE_LIMIT']['s2'] ?? []) === 1
    );

    if ($failed > 0) {
        fwrite(STDERR, sprintf("Controller API tests failed: %d of %d.\n", $failed, $checks));
        exit(1);
    }

    fwrite(STDOUT, sprintf("All %d controller API tests passed.\n", $checks));
}
