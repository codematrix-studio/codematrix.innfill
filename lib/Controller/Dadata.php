<?php

declare(strict_types=1);

namespace CodeMatrix\InnFill\Controller;

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;
use CodeMatrix\InnFill\Settings;
use CodeMatrix\InnFill\DadataResponse;
use CodeMatrix\InnFill\InnValidator;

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
    public function findByInnAction(string $inn): array
    {
        $inn = preg_replace('/\D+/', '', $inn) ?? '';

        if (!InnValidator::isValid($inn)) {
            return ['status' => 'error', 'message' => 'Некорректный ИНН'];
        }

        $siteId = defined('SITE_ID') ? (string) SITE_ID : '';
        if ($siteId === '') {
            return ['status' => 'error', 'message' => 'Не удалось определить сайт'];
        }

        if ($this->isRateLimitExceeded($siteId)) {
            return [
                'status' => 'error',
                'code' => 'rate_limit',
                'message' => 'Слишком много запросов. Подождите минуту и попробуйте снова',
            ];
        }

        $siteSettings = Settings::getSiteSettings($siteId);
        if (!$siteSettings['enabled']) {
            return ['status' => 'error', 'message' => 'Автозаполнение отключено для этого сайта'];
        }

        $apiKey = $siteSettings['api_key'];
        if ($apiKey === '') {
            return ['status' => 'error', 'message' => 'API-ключ DaData не настроен для этого сайта'];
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
                self::API_URL,
                Json::encode(['query' => $inn])
            );

            $status = (int) $httpClient->getStatus();
            if ($response === false || $status < 200 || $status >= 300) {
                return [
                    'status' => 'error',
                    'message' => $this->getHttpErrorMessage($status),
                ];
            }

            $data = Json::decode($response);
        } catch (ArgumentException $exception) {
            return ['status' => 'error', 'message' => 'DaData вернула некорректный ответ'];
        } catch (\Throwable $exception) {
            return ['status' => 'error', 'message' => 'Не удалось выполнить запрос к DaData'];
        }

        return DadataResponse::normalizeByInn($data);
    }

    /**
     * Возвращает подсказки организаций по части названия через DaData.
     *
     * @return array<string, mixed>
     */
    public function suggestByNameAction(string $query): array
    {
        $query = trim($query);

        if (mb_strlen($query) < 3 || mb_strlen($query) > 150) {
            return ['status' => 'error', 'message' => 'Введите не менее трёх символов названия организации'];
        }

        $siteId = defined('SITE_ID') ? (string) SITE_ID : '';
        if ($siteId === '') {
            return ['status' => 'error', 'message' => 'Не удалось определить сайт'];
        }

        if ($this->isRateLimitExceeded($siteId)) {
            return [
                'status' => 'error',
                'code' => 'rate_limit',
                'message' => 'Слишком много запросов. Подождите минуту и попробуйте снова',
            ];
        }

        $siteSettings = Settings::getSiteSettings($siteId);
        if (!$siteSettings['enabled']) {
            return ['status' => 'error', 'message' => 'Автозаполнение отключено для этого сайта'];
        }

        $apiKey = $siteSettings['api_key'];
        if ($apiKey === '') {
            return ['status' => 'error', 'message' => 'API-ключ DaData не настроен для этого сайта'];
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
                    'message' => $this->getHttpErrorMessage($status),
                ];
            }

            $data = Json::decode($response);
        } catch (ArgumentException $exception) {
            return ['status' => 'error', 'message' => 'DaData вернула некорректный ответ'];
        } catch (\Throwable $exception) {
            return ['status' => 'error', 'message' => 'Не удалось выполнить запрос к DaData'];
        }

        return DadataResponse::normalizeSuggestions($data);
    }

    /**
     * Ограничивает количество обращений к DaData в рамках пользовательской сессии.
     *
     * Лимит общий для обоих действий контроллера и отдельный для каждого сайта.
     * Сессия PHP сериализует параллельные запросы одного клиента, поэтому
     * проверка и запись счётчика выполняются последовательно.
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

    /**
     * Возвращает безопасное для пользователя описание HTTP-ошибки.
     */
    private function getHttpErrorMessage(int $status): string
    {
        if ($status === 401 || $status === 403) {
            return 'DaData отклонила API-ключ. Проверьте настройки модуля';
        }

        if ($status === 429) {
            return 'Превышен лимит запросов DaData. Повторите попытку позже';
        }

        if ($status >= 500) {
            return 'Сервис DaData временно недоступен';
        }

        return 'Ошибка при обращении к DaData';
    }
}
