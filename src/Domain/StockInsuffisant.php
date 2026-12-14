<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * Exception du domaine, sans dépendance à Bip : elle est listée dans bip.exceptions.
 */
final class StockInsuffisant extends \DomainException
{
    public static function pour(string $reference, int $demande, int $disponible): self
    {
        return new self(\sprintf('Stock insuffisant pour %s : %d demandés, %d disponibles.', $reference, $demande, $disponible));
    }
}
