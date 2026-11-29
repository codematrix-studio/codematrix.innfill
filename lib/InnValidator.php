<?php

declare(strict_types=1);

namespace CodeMatrix\\InnFill;

/**
 * Проверяет российский ИНН по длине и контрольным цифрам.
 */
final class InnValidator
{
    /**
     * Проверяет корректность ИНН юридического лица или индивидуального предпринимателя.
     */
    public static function isValid(string $inn): bool
    {
        if (preg_match('/^\\d{10}$/', $inn)) {
            return self::getControlDigit($inn, [2, 4, 10, 3, 5, 9, 4, 6, 8]) === (int) $inn[9];
        }

        if (preg_match('/^\\d{12}$/', $inn)) {
            return self::getControlDigit($inn, [7, 2, 4, 10, 3, 5, 9, 4, 6, 8]) === (int) $inn[10]
                && self::getControlDigit($inn, [3, 7, 2, 4, 10, 3, 5, 9, 4, 6, 8]) === (int) $inn[11];
        }

        return false;
    }

    /**
     * Рассчитывает контрольную цифру ИНН по весовым коэффициентам.
     *
     * @param array<int, int> $weights
     */
    private static function getControlDigit(string $inn, array $weights): int
    {
        $sum = 0;
        foreach ($weights as $index => $weight) {
            $sum += (int) $inn[$index] * $weight;
        }

        return (int) (($sum % 11) % 10);
    }
}
