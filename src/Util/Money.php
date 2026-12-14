<?php

declare(strict_types=1);

namespace App\Util;

/**
 * All monetary amounts are handled internally as integer cents to avoid
 * floating point rounding errors. DECIMAL(10,2) strings are the storage/display format.
 */
final class Money
{
    /**
     * Convertit un montant décimal (ex. « 19.99 » ou « 19,99 ») en centimes (1999).
     *
     * @throws \InvalidArgumentException si la chaîne n'est pas un nombre valide
     */
    public static function toCents(string $decimal): int
    {
        // Accepte la virgule française comme séparateur décimal.
        $normalized = str_replace(',', '.', trim($decimal));
        if (!is_numeric($normalized)) {
            throw new \InvalidArgumentException(sprintf('"%s" is not a valid monetary amount.', $decimal));
        }

        // round() avant le cast évite qu'un 19.99 * 100 = 1998.9999… devienne 1998.
        return (int) round(((float) $normalized) * 100);
    }

    /**
     * Convertit des centimes (1999) en chaîne décimale (« 19.99 ») pour la base ou l'affichage.
     */
    public static function fromCents(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }

    /**
     * Calcule le total d'une ligne (prix unitaire × quantité), résultat en centimes.
     */
    public static function multiply(string $unitPriceDecimal, int $quantity): int
    {
        return self::toCents($unitPriceDecimal) * $quantity;
    }

    /**
     * Additionne un nombre quelconque de montants exprimés en centimes.
     */
    public static function addCents(int ...$cents): int
    {
        return array_sum($cents);
    }
}
