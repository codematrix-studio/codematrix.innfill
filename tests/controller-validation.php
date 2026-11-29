<?php

declare(strict_types=1);

/**
 * Проверяет раннюю серверную валидацию ИНН в действии контроллера.
 *
 * Тест запускается без Bitrix: минимальные заглушки позволяют проверить,
 * что некорректный ИНН отклоняется до создания HTTP-клиента DaData.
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

        public function __construct(array $options = [])
        {
            self::$instances++;
        }
    }

    class Json
    {
    }
}

namespace {
    require_once __DIR__ . '/../lib/InnValidator.php';
    require_once __DIR__ . '/../lib/DadataResponse.php';
    require_once __DIR__ . '/../lib/Controller/Dadata.php';

    $controller = new \CodeMatrix\InnFill\Controller\Dadata();
    $failed = 0;
    $invalidValues = [
        'letters around valid INN' => 'abc7707083893xyz',
        'letters before valid INN' => 'abc7707083893',
        'letters after valid INN' => '7707083893xyz',
        'punctuation inside INN' => '7707-083893',
        'spaces around INN' => ' 7707083893 ',
        'invalid checksum' => '7707083894',
        'empty value' => '',
    ];

    foreach ($invalidValues as $name => $inn) {
        $response = $controller->findByInnAction($inn);

        if (($response['status'] ?? null) !== 'error'
            || ($response['message'] ?? null) !== 'CODEMATRIX_INNFILL_DADATA_INVALID_INN') {
            fwrite(STDERR, sprintf(
                "FAIL: %s must be rejected as INVALID_INN; got %s\n",
                $name,
                var_export($response, true)
            ));
            $failed++;
            continue;
        }

        fwrite(STDOUT, sprintf("PASS: %s is rejected by the controller\n", $name));
    }

    if (\Bitrix\Main\Web\\Bitrix\Main\Web\\Bitrix\Main\Web\HttpClient::$instances !== 0) {
        fwrite(STDERR, sprintf(
            "FAIL: invalid INN created %d HTTP client(s); DaData must not be called\n",
            \Bitrix\Main\Web\\Bitrix\Main\Web\HttpClient::$instances
        ));
        $failed++;
    } else {
        fwrite(STDOUT, "PASS: invalid INN never creates a DaData HTTP client\n");
    }

    // Контрольный случай: корректный ИНН проходит проверку ИНН и доходит
    // до следующего защитного условия контроллера (SITE_ID отсутствует в CLI).
    $validResponse = $controller->findByInnAction('7707083893');
    if (($validResponse['message'] ?? null) !== 'CODEMATRIX_INNFILL_DADATA_SITE_NOT_DETECTED') {
        fwrite(STDERR, sprintf(
            "FAIL: valid INN must pass validation; got %s\n",
            var_export($validResponse, true)
        ));
        $failed++;
    } else {
        fwrite(STDOUT, "PASS: valid INN passes validation before Bitrix site checks\n");
    }

    if (\Bitrix\Main\Web\\Bitrix\Main\Web\HttpClient::$instances !== 0) {
        fwrite(STDERR, "FAIL: the CLI test unexpectedly created an HTTP client\n");
        $failed++;
    }

    if ($failed > 0) {
        exit(1);
    }

    fwrite(STDOUT, sprintf("All %d controller validation checks passed.\n", count($invalidValues) + 3));
}
