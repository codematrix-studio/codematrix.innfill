<?php

declare(strict_types=1);

namespace CodeMatrix\InnFill\Controller;

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;
use Bitrix\Main\Localization\Loc;
use CodeMatrix\InnFill\Settings;
use CodeMatrix\InnFill\DadataResponse;
use CodeMatrix\InnFill\InnValidator;

Loc::loadMessages(__FILE__);

/**
 * Контроллер запросов к API DaData.
 */
class Dadata extends Controller
{
    private const API_URL = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/party';

    private const SUGGEST_API_URL = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/party';

    /**
     * Настраивает фильтры действий контроллера.
     *
     * @return array<string, array<string, array<int, object>>>
     */
    public function configureActions(): array
    {
        return [
            'findByInn' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST]),
                    new ActionFilter\Csrf(),
                ],
            ],
            'suggestByName' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST]),
                    new ActionFilter\Csrf(),
                ],
            ],
        ];
    }

    /**
     * Ищет организацию по ИНН через DaData.
     *
     * @return array<string, mixed>
     */
    public function findByInnAction(string $inn, string $kpp = ''): array
    {
        // Не нормализуем произвольный ввод удалением символов: иначе строка
        // с буквами или мусором могла бы превратиться в корректный ИНН.
        if (!InnValidator::isValid($inn)) {
            return self::error('INVALID_INN');
        }

        // DaData ищет конкретное подразделение по сочетанию ИНН и КПП.
        // Самостоятельный поиск только по КПП метод findById/party не поддерживает.
        if ($kpp !== '' && !preg_match('/^\\d{9}$/D', $kpp)) {
            return self::error('INVALID_KPP');
        }

        $siteId = defined('SITE_ID') ? (string) SITE_ID : '';
        if ($siteId === '') {
            return self::error('SITE_NOT_DETECTED');
        }

        $siteSettings = Settings::getSiteSettings($siteId);
        if (!$siteSettings['enabled']) {
            return self::error('DISABLED');
        }

        $apiKey = $siteSettings['api_key'];
        if ($apiKey === '') {
            return self::error('API_KEY_NOT_CONFIGURED');
        }

        if ($this->isRateLimitExceeded($siteId)) {
            return [
                'status' => 'error',
                'code' => 'rate_limit',
                'message' => Loc::getMessage('CODEMATRIX_INNFILL_DADATA_RATE_LIMIT'),
            ];
        }

        $httpClient = new HttpClient([
            'socketTimeout' => 5,
            'streamTimeout' => 5,
        ]);
        $httpClient->setHeader('Content-Type', 'application/json', true);
        $httpClient->setHeader('Accept', 'application/json', true);
        $httpClient->setHeader('Authorization', 'Token ' . $apiKey, true);

        try {
            $requestData = ['query' => $inn];
            if ($kpp !== '') {
                $requestData['kpp'] = $kpp;
            }

            $response = $httpClient->post(
                self::API_URL,
                Json::encode($requestData)
            );

            $status = (int) $httpClient->getStatus();
            if ($response === false || $status < 200 || $status >= 300) {
                return [
                    'status' => 'error',
                    'message' => Loc::getMessage('CODEMATRIX_INNFILL_DADATA_' . DadataResponse::getHttpErrorCode($status)),
                ];
            }

            $data = Json::decode($response);
        } catch (ArgumentException $exception) {
            return self::error('INVALID_RESPONSE');
        } catch (\Throwable $exception) {
            return self::error('REQUEST_FAILED');
        }

        return self::localizeResponse(DadataResponse::normalizeByInn($data, $kpp));
    }

    /**
     * Возвращает подсказки организаций по части названия через DaData.
     *
     * @return array<string, mixed>
     */
    public function suggestByNameAction(string $query): array
    {
        $query = trim($query);

        $queryLength = mb_strlen($query);
        if ($queryLength < 3) {
            return self::error('QUERY_TOO_SHORT');
        }

        if ($queryLength > 150) {
            return self::error('QUERY_TOO_LONG');
        }

        $siteId = defined('SITE_ID') ? (string) SITE_ID : '';
        if ($siteId === '') {
            return self::error('SITE_NOT_DETECTED');
        }

        $siteSettings = Settings::getSiteSettings($siteId);
        if (!$siteSettings['enabled']) {
            return self::error('DISABLED');
        }

        $apiKey = $siteSettings['api_key'];
        if ($apiKey === '') {
            return self::error('API_KEY_NOT_CONFIGURED');
        }

        if ($this->isRateLimitExceeded($siteId)) {
            return [
                'status' => 'error',
                'code' => 'rate_limit',
                'message' => Loc::getMessage('CODEMATRIX_INNFILL_DADATA_RATE_LIMIT'),
            ];
        }

        $httpClient = new HttpClient([
            'socketTimeout' => 5,
            'streamTimeout' => 5,
        ]);
        $httpClient->setHeader('Content-Type', 'application/json', true);
        $httpClient->setHeader('Accept', 'application/json', true);
        $httpClient->setHeader('Authorization', 'Token ' . $apiKey, true);

        try {
            $response = $httpClient->post(
                self::SUGGEST_API_URL,
                Json::encode(['query' => $query, 'count' => 7])
            );

            $status = (int) $httpClient->getStatus();
            if ($response === false || $status < 200 || $status >= 300) {
                return [
                    'status' => 'error',
                    'message' => Loc::getMessage('CODEMATRIX_INNFILL_DADATA_' . DadataResponse::getHttpErrorCode($status)),
                ];
            }

            $data = Json::decode($response);
        } catch (ArgumentException $exception) {
            return self::error('INVALID_RESPONSE');
        } catch (\Throwable $exception) {
            return self::error('REQUEST_FAILED');
        }

        return self::localizeResponse(DadataResponse::normalizeSuggestions($data));
    }


    /**
     * Формирует локализованный ответ об ошибке.
     *
     * @return array{status: string, message: string}
     */
    private static function error(string $code): array
    {
        return [
            'status' => 'error',
            'message' => (string) Loc::getMessage('CODEMATRIX_INNFILL_DADATA_' . $code),
        ];
    }

    /**
     * Добавляет локализованное сообщение к ошибке нормализатора.
     *
     * @param array<string, mixed> $response
     *
     * @return array<string, mixed>
     */
    private static function localizeResponse(array $response): array
    {
        if (($response['status'] ?? '') !== 'error') {
            return $response;
        }

        $code = (string) ($response['code'] ?? 'INVALID_RESPONSE');
        $response['message'] = (string) Loc::getMessage('CODEMATRIX_INNFILL_DADATA_' . strtoupper($code));
        unset($response['code']);

        return $response;
    }

    /**
     * Ограничивает количество обращений к DaData в рамках пользовательской сессии.
     *
     * Лимит общий для обоих действий контроллера и отдельный для каждого сайта.
     * Сессия PHP сериализует параллельные запросы одного клиента, поэтому
     * проверка и запись счётчика выполняются последовательно.
     *
     * Ограничение защищает от частых повторов в одной сессии, но не является
     * глобальным лимитом по IP и не заменяет квоты API DaData.
     */
    private function isRateLimitExceeded(string $siteId): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE || !isset($_SESSION) || !is_array($_SESSION)) {
            // Без активной сессии нельзя безопасно применить ограничение.
            return true;
        }

        $sessionKey = 'CODEMATRIX_INNFILL_RATE_LIMIT';
        $now = time();
        $windowStart = $now - 60;
        $siteRequests = $_SESSION[$sessionKey][$siteId] ?? [];

        if (!is_array($siteRequests)) {
            $siteRequests = [];
        }

        $siteRequests = array_values(array_filter(
            $siteRequests,
            static fn ($timestamp): bool => is_int($timestamp) && $timestamp > $windowStart
        ));

        if (count($siteRequests) >= 30) {
            $_SESSION[$sessionKey][$siteId] = $siteRequests;

            return true;
        }

        $siteRequests[] = $now;
        $_SESSION[$sessionKey][$siteId] = $siteRequests;

        return false;
    }


}
