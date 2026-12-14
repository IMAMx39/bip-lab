<?php

declare(strict_types=1);

namespace App\Twig\Components;

use Imamx95\Bip\LiveComponent\LiveToastTrait;
use Imamx95\Bip\Toast\Toast;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class Cart
{
    use DefaultActionTrait;
    use LiveToastTrait;

    #[LiveProp]
    public int $quantity = 1;

    #[LiveAction]
    public function add(): void
    {
        ++$this->quantity;
        $this->toast(Toast::info(\sprintf('Quantité : %d', $this->quantity))->id('cart-quantity'));
    }

    #[LiveAction]
    public function save(): void
    {
        $this->toast(Toast::success('Panier enregistré')->description(\sprintf('%d × Clavier mécanique', $this->quantity)));
    }
}
