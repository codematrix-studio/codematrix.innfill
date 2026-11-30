<?php

declare(strict_types=1);

namespace CodeMatrix\InnFill;

/**
 * Нормализует ответы API DaData в структуру, используемую контроллером.
 *
 * Класс не зависит от Bitrix и может проверяться автономными тестами.
 */
final class DadataResponse
{
    /**
     * Преобразует ответ поиска организации по ИНН.
     *
     * @param mixed $response Декодированный JSON-ответ DaData.
     *
     * @return array<string, mixed>
     */
    public static function normalizeByInn(mixed $response, string $expectedKpp = ''): array
    {
        if (!is_array($response) || !is_array($response['suggestions'] ?? null)) {
            return self::invalidResponse();
        }

        if ($response['suggestions'] === []) {
            return ['status' => 'not_found'];
        }

        $suggestions = [];
        foreach ($response['suggestions'] as $item) {
            if (!is_array($item) || !is_array($item['data'] ?? null)) {
                continue;
            }

            $name = self::getScalarString($item['value'] ?? '');
            if ($name === '') {
                continue;
            }

            $company = $item['data'];
            $companyKpp = self::getScalarString($company['kpp'] ?? '');
            if ($expectedKpp !== '' && $companyKpp !== $expectedKpp) {
                continue;
            }

            $address = is_array($company['address'] ?? null) ? $company['address'] : [];

            $suggestions[] = [
                'name' => $name,
                'inn' => self::getScalarString($company['inn'] ?? ''),
                'kpp' => $companyKpp,
                'ogrn' => self::getScalarString($company['ogrn'] ?? ''),
                'address' => self::getScalarString($address['unrestricted_value'] ?? ''),
            ];
        }

        if ($suggestions === []) {
            return $expectedKpp !== ''
                ? ['status' => 'not_found']
                : self::invalidResponse();
        }

        // Один результат можно заполнить автоматически. Если DaData вернула
        // несколько организаций с одним ИНН (например, разные подразделения
        // банка), пользователь должен выбрать нужную по названию.
        if (count($suggestions) > 1) {
            return [
                'status' => 'multiple',
                'suggestions' => $suggestions,
            ];
        }

        return [
            'status' => 'ok',
            'data' => $suggestions[0],
        ];
    }

    /**
     * Преобразует ответ подсказок организаций по названию.
     *
     * @param mixed $response Декодированный JSON-ответ DaData.
     *
     * @return array<string, mixed>
     */
    public static function normalizeSuggestions(mixed $response): array
    {
        if (!is_array($response) || !is_array($response['suggestions'] ?? null)) {
            return self::invalidResponse();
        }

        $suggestions = [];
        foreach ($response['suggestions'] as $item) {
            if (!is_array($item) || !is_array($item['data'] ?? null)) {
                continue;
            }

            $name = self::getScalarString($item['value'] ?? '');
            if ($name === '') {
                continue;
            }

            $company = $item['data'];
            $address = is_array($company['address'] ?? null) ? $company['address'] : [];

            $suggestions[] = [
                'name' => $name,
                'inn' => self::getScalarString($company['inn'] ?? ''),
                'kpp' => self::getScalarString($company['kpp'] ?? ''),
                'ogrn' => self::getScalarString($company['ogrn'] ?? ''),
                'address' => self::getScalarString($address['unrestricted_value'] ?? ''),
            ];
        }

        return [
            'status' => 'ok',
            'suggestions' => $suggestions,
        ];
    }

    /**
     * Возвращает стабильный код ошибки для HTTP-статуса DaData.
     *
     * Текст сообщения определяется контроллером через языковой файл Bitrix.
     */
    public static function getHttpErrorCode(int $status): string
    {
        if ($status === 401 || $status === 403) {
            return 'API_KEY_REJECTED';
        }

        if ($status === 429) {
            return 'API_RATE_LIMIT';
        }

        if ($status >= 500) {
            return 'SERVICE_UNAVAILABLE';
        }

        return 'HTTP_ERROR';
    }

    /**
     * Безопасно преобразует скалярное значение в строку.
     */
    private static function getScalarString(mixed $value): string
    {
        return is_scalar($value) ? (string) $value : '';
    }

    /**
     * Возвращает единый ответ для некорректной структуры API.
     *
     * @return array{status: string, code: string}
     */
    private static function invalidResponse(): array
    {
        return [
            'status' => 'error',
            'code' => 'INVALID_RESPONSE',
        ];
    }
}
