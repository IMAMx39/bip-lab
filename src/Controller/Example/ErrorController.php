<?php

declare(strict_types=1);

namespace App\Controller\Example;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Aucun appel à Bip : les toasts viennent de bip.auto_errors, côté navigateur.
 */
#[Route('/exemples/erreurs', name: 'error_', methods: ['POST'])]
final class ErrorController extends AbstractController
{
    #[Route('/500', name: 'server')]
    public function serverError(): Response
    {
        throw new \RuntimeException('La base de données ne répond pas.');
    }

    #[Route('/403', name: 'forbidden')]
    public function forbidden(): Response
    {
        throw new AccessDeniedHttpException('Réservé aux comptables.');
    }

    #[Route('/401', name: 'unauthorized')]
    public function unauthorized(): Response
    {
        throw new UnauthorizedHttpException('Bearer', 'Session expirée.');
    }
}
