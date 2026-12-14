<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\ContactType;
use App\Form\PlaygroundType;
use App\Lab\PlaygroundToast;
use App\Lab\Catalog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Pages du lab : accueil, page d'une catégorie (code + résultat), choix de la langue.
 */
final class LabController extends AbstractController
{
    #[Route('/', name: 'lab_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('lab/home.html.twig');
    }

    #[Route('/exemples/{category}', name: 'lab_example', methods: ['GET'])]
    public function example(Request $request, string $category, ?FormInterface $contactForm = null, ?FormInterface $playgroundForm = null): Response
    {
        $definition = Catalog::category($category) ?? throw $this->createNotFoundException(\sprintf('Catégorie "%s" inconnue.', $category));

        $parameters = ['slug' => $category, 'category' => $definition];

        if ('confirmations' === $category) {
            // Rendu par ConfirmController::contact avec les erreurs, sinon formulaire vide
            $parameters['contact_form'] = $contactForm ?? $this->createForm(ContactType::class, options: [
                'action' => $this->generateUrl('confirm_contact'),
            ]);
        }
        if ('bac-a-sable' === $category) {
            // Rendu par PlaygroundController::show avec les erreurs, sinon formulaire prérempli
            $parameters['playground_form'] = $playgroundForm ?? $this->createForm(PlaygroundType::class, new PlaygroundToast(), [
                'action' => $this->generateUrl('playground_show'),
            ]);
        }
        if ('turbo-stream' === $category) {
            $parameters['lines'] = $request->getSession()->get('lines', []);
            $parameters['stock'] = $request->getSession()->get('stock', 5);
        }
        if ('toasts' === $category) {
            $parameters['client_deleted'] = $request->getSession()->get('client_deleted', false);
        }

        return $this->render('lab/example.html.twig', $parameters);
    }

    #[Route('/langue/{locale}', name: 'lab_locale', requirements: ['locale' => 'fr|en|de|es|it|nl|pt'], methods: ['GET'])]
    public function locale(Request $request, string $locale): Response
    {
        $request->getSession()->set('_locale', $locale);

        $referer = $request->headers->get('referer');
        if (\is_string($referer) && str_starts_with($referer, $request->getSchemeAndHttpHost().'/')) {
            return $this->redirect($referer);
        }

        return $this->redirectToRoute('lab_home');
    }
}
