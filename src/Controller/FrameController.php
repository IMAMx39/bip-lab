<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Profiler\Profiler;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Pages chargées dans les iframes de l'exemple « Bootstrap et Tailwind » : le CSS du framework n'atteint pas le lab.
 */
final class FrameController extends AbstractController
{
    #[Route('/cadre/{framework}', name: 'lab_frame', requirements: ['framework' => 'bootstrap|tailwind'], methods: ['GET'])]
    public function frame(
        string $framework,
        #[MapQueryParameter] string $theme = 'light',
        #[Autowire(service: 'profiler')] ?Profiler $profiler = null,
    ): Response
    {
        // Pas de barre de débogage : elle couvrirait le bas de l'iframe
        $profiler?->disable();

        return $this->render(\sprintf('frame/%s.html.twig', $framework), [
            'theme' => 'dark' === $theme ? 'dark' : 'light',
        ]);
    }
}
