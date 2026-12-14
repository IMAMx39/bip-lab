<?php

declare(strict_types=1);

namespace App\Inventory;

use Imamx95\Bip\Toast\Toast;
use Imamx95\Bip\Toast\Toaster;

/**
 * Un service ordinaire : il reçoit le Toaster par injection, comme n'importe quelle dépendance.
 * Le toast est affiché à la page suivante, comme un addFlash().
 */
final class LowStockNotifier
{
    public function __construct(
        private readonly Toaster $toaster,
    ) {
    }

    public function check(string $reference, int $quantity, int $threshold = 5): void
    {
        if ($quantity > $threshold) {
            return;
        }

        $this->toaster->add(
            Toast::warning(\sprintf('Stock bas : %s', $reference))
                ->description(\sprintf('%d pièces restantes, seuil d\'alerte %d.', $quantity, $threshold))
        );
    }
}
