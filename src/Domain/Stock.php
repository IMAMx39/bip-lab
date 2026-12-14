<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * Stock fictif du lab.
 */
final class Stock
{
    private const DISPONIBLE = ['ART-1188' => 2];

    public function reserve(string $reference, int $quantite): void
    {
        $disponible = self::DISPONIBLE[$reference] ?? 0;
        if ($quantite > $disponible) {
            throw StockInsuffisant::pour($reference, $quantite, $disponible);
        }

        // … réservation
    }
}
