<?php

declare(strict_types=1);

namespace CodeMatrix\InnFill\Controller;

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;
use CodeMatrix\InnFill\Settings;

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

        if (!$this->isValidInn($inn)) {
            return ['status' => 'error', 'message' => 'Некорректный ИНН'];
        }

        $siteId = defined('SITE_ID') ? (string) SITE_ID : '';
        if ($siteId === '') {
            return ['status' => 'error', 'message' => 'Не удалось определить сайт'];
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

        if (!is_array($data)) {
            return ['status' => 'error', 'message' => 'DaData вернула некорректный ответ'];
        }

        $suggestions = $data['suggestions'] ?? [];
        $item = is_array($suggestions) ? ($suggestions[0] ?? null) : null;

        if (!is_array($item)) {
            return ['status' => 'not_found'];
        }

        $company = $item['data'] ?? null;
        $name = $item['value'] ?? null;

        if (!is_array($company) || !is_scalar($name) || (string) $name === '') {
            return ['status' => 'error', 'message' => 'DaData вернула некорректный ответ'];
        }

        $address = is_array($company['address'] ?? null) ? $company['address'] : [];

        return [
            'status' => 'ok',
            'data' => [
                'name' => (string) $name,
                'inn' => $this->getScalarString($company['inn'] ?? ''),
                'kpp' => $this->getScalarString($company['kpp'] ?? ''),
                'ogrn' => $this->getScalarString($company['ogrn'] ?? ''),
                'address' => $this->getScalarString($address['unrestricted_value'] ?? ''),
            ],
        ];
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
        } catch (\\Throwable $exception) {
            return ['status' => 'error', 'message' => 'Не удалось выполнить запрос к DaData'];
        }

        if (!is_array($data) || !is_array($data['suggestions'] ?? null)) {
            return ['status' => 'error', 'message' => 'DaData вернула некорректный ответ'];
        }

        $suggestions = [];
        foreach ($data['suggestions'] as $item) {
            if (!is_array($item) || !is_array($item['data'] ?? null)) {
                continue;
            }

            $company = $item['data'];
            $address = is_array($company['address'] ?? null) ? $company['address'] : [];
            $name = $this->getScalarString($item['value'] ?? '');

            if ($name === '') {
                continue;
            }

            $suggestions[] = [
                'name' => $name,
                'inn' => $this->getScalarString($company['inn'] ?? ''),
                'kpp' => $this->getScalarString($company['kpp'] ?? ''),
                'ogrn' => $this->getScalarString($company['ogrn'] ?? ''),
                'address' => $this->getScalarString($address['unrestricted_value'] ?? ''),
            ];
        }

        return [
            'status' => 'ok',
            'suggestions' => $suggestions,
        ];
    }

    /**
     * Безопасно преобразует скалярное значение ответа DaData в строку.
     */
    private function getScalarString(mixed $value): string
    {
        return is_scalar($value) ? (string) $value : '';
    }

    /**
     * Проверяет длину ИНН и контрольные цифры.
     */
    private function isValidInn(string $inn): bool
    {
        if (preg_match('/^\d{10}$/', $inn)) {
            $weights = [2, 4, 10, 3, 5, 9, 4, 6, 8];

            return $this->getControlDigit($inn, $weights) === (int) $inn[9];
        }

        if (preg_match('/^\d{12}$/', $inn)) {
            $firstWeights = [7, 2, 4, 10, 3, 5, 9, 4, 6, 8];
            $secondWeights = [3, 7, 2, 4, 10, 3, 5, 9, 4, 6, 8];

            return $this->getControlDigit($inn, $firstWeights) === (int) $inn[10]
                && $this->getControlDigit($inn, $secondWeights) === (int) $inn[11];
        }

        return false;
    }

    /**
     * Рассчитывает контрольную цифру ИНН по весовым коэффициентам.
     *
     * @param array<int, int> $weights
     */
    private function getControlDigit(string $inn, array $weights): int
    {
        $sum = 0;
        foreach ($weights as $index => $weight) {
            $sum += (int) $inn[$index] * $weight;
        }

        return (int) (($sum % 11) % 10);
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
