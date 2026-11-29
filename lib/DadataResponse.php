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
    public static function normalizeByInn(mixed $response): array
    {
        if (!is_array($response) || !is_array($response['suggestions'] ?? null)) {
            return self::invalidResponse();
        }

        if ($response['suggestions'] === []) {
            return ['status' => 'not_found'];
        }

        $item = $response['suggestions'][0] ?? null;
        if (!is_array($item) || !is_array($item['data'] ?? null)) {
            return self::invalidResponse();
        }

        $name = self::getScalarString($item['value'] ?? '');
        if ($name === '') {
            return self::invalidResponse();
        }

        $company = $item['data'];
        $address = is_array($company['address'] ?? null) ? $company['address'] : [];

        return [
            'status' => 'ok',
            'data' => [
                'name' => $name,
                'inn' => self::getScalarString($company['inn'] ?? ''),
                'kpp' => self::getScalarString($company['kpp'] ?? ''),
                'ogrn' => self::getScalarString($company['ogrn'] ?? ''),
                'address' => self::getScalarString($address['unrestricted_value'] ?? ''),
            ],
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
     * Преобразует HTTP-код DaData в безопасное пользовательское сообщение.
     */
    public static function getHttpErrorMessage(int $status): string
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
     * @return array{status: string, message: string}
     */
    private static function invalidResponse(): array
    {
        return [
            'status' => 'error',
            'message' => 'DaData вернула некорректный ответ',
        ];
    }
}
