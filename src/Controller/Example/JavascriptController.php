<?php

declare(strict_types=1);

namespace App\Controller\Example;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/exemples/javascript', name: 'javascript_', methods: ['POST'])]
final class JavascriptController extends AbstractController
{
    /**
     * Une réponse JSON ordinaire : c'est le JavaScript qui affiche les toasts.
     */
    #[Route('/export', name: 'export')]
    public function export(Request $request): JsonResponse
    {
        usleep(1_200_000); // un export qui prend du temps

        if ($request->query->getBoolean('fail')) {
            return $this->json(['error' => 'Le serveur de fichiers ne répond pas.'], Response::HTTP_SERVICE_UNAVAILABLE);
        }

        return $this->json(['file' => 'clients.csv, 1 248 lignes']);
    }
}
