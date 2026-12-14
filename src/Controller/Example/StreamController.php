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
