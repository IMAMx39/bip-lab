<?php

declare(strict_types=1);

namespace App\Controller\Example;

use App\Domain\CommandeVerrouillee;
use App\Domain\Stock;
use Imamx95\Bip\Controller\ToastTrait;
use Imamx95\Bip\Toast\Toast;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Pas de try/catch : les exceptions métier deviennent des toasts (bip.exceptions).
 */
#[Route('/exemples/exceptions', name: 'order_', methods: ['POST'])]
final class OrderController extends AbstractController
{
    use ToastTrait;

    #[Route('/commander', name: 'order')]
    public function order(Request $request, Stock $stock): Response
    {
        $quantity = $request->getPayload()->getInt('quantity');

        $stock->reserve('ART-1188', $quantity); // peut lever StockInsuffisant

        $this->toast(Toast::success('Commande enregistrée')->description(\sprintf('%d × ART-1188', $quantity)));

        return $this->redirectToRoute('lab_example', ['category' => 'exceptions'], Response::HTTP_SEE_OTHER);
    }

    #[Route('/commandes/{numero}/annuler', name: 'cancel')]
    public function cancel(string $numero): Response
    {
        throw new CommandeVerrouillee($numero);
    }
}
