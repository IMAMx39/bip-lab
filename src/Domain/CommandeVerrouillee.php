<?php

declare(strict_types=1);

namespace App\Domain;

use Imamx95\Bip\Exception\ToastableException;
use Imamx95\Bip\Toast\Toast;

/**
 * Exception qui choisit elle-même son toast.
 */
final class CommandeVerrouillee extends \DomainException implements ToastableException
{
    public function __construct(private readonly string $numero)
    {
        parent::__construct(\sprintf('La commande %s est verrouillée.', $numero));
    }

    public function toToast(): Toast
    {
        return Toast::error('Commande verrouillée')
            ->description(\sprintf('La commande %s a déjà été expédiée.', $this->numero));
    }
}
