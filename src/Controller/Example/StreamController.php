<?php

declare(strict_types=1);

namespace App\Controller\Example;

use Imamx95\Bip\Controller\ToastTrait;
use Imamx95\Bip\Toast\Toast;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Turbo\TurboBundle;

#[Route('/exemples/turbo-stream', name: 'stream_', methods: ['POST'])]
final class StreamController extends AbstractController
{
    use ToastTrait;

    #[Route('/panier', name: 'cart')]
    public function addToCart(): Response
    {
        // … ajout au panier

        return $this->toastStream(
            Toast::success('Ajouté au panier')->description('Clavier mécanique, 89 €')
        );
    }

    #[Route('/stock', name: 'reserve')]
    public function reserve(Request $request): Response
    {
        $stock = max(0, $request->getSession()->get('stock', 5) - 1);
        $request->getSession()->set('stock', $stock);
        $request->setRequestFormat(TurboBundle::STREAM_FORMAT);

        // La réponse met à jour la frame et affiche le toast, dans le même Turbo Stream
        return $this->render('example/turbo-stream/stock_reserved.stream.html.twig', [
            'stock' => $stock,
            'toast' => 0 === $stock
                ? Toast::warning('Dernier article réservé')->description('ART-1188 est épuisé.')
                : Toast::success('Article réservé')->description(\sprintf('Il en reste %d.', $stock)),
        ]);
    }

    #[Route('/lignes', name: 'line')]
    public function addLine(Request $request): Response
    {
        $label = trim($request->getPayload()->getString('label')) ?: 'Prestation';
        $lines = [...$request->getSession()->get('lines', []), $label];
        $request->getSession()->set('lines', $lines);

        if (TurboBundle::STREAM_FORMAT === $request->getPreferredFormat()) {
            $request->setRequestFormat(TurboBundle::STREAM_FORMAT);

            return $this->render('example/turbo-stream/line_added.stream.html.twig', [
                'number' => \count($lines),
                'label' => $label,
                'toast' => Toast::success('Ligne ajoutée')->description($label),
            ]);
        }

        // Sans Turbo : redirection classique
        $this->addFlash('success', 'Ligne ajoutée');

        return $this->redirectToRoute('lab_example', ['category' => 'turbo-stream'], Response::HTTP_SEE_OTHER);
    }
}
