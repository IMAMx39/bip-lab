<?php

declare(strict_types=1);

namespace App\Controller\Example;

use App\Inventory\LowStockNotifier;
use Imamx95\Bip\Controller\ToastTrait;
use Imamx95\Bip\Toast\Toast;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/exemples/toasts', name: 'toasts_', methods: ['POST'])]
final class ToastController extends AbstractController
{
    use ToastTrait;

    #[Route('/flash', name: 'flash')]
    public function flash(Request $request): Response
    {
        $type = $request->getPayload()->getString('type');

        $this->addFlash($type, match ($type) {
            'success' => 'Client enregistré',
            'danger' => 'Le paiement a été refusé',
            'warning' => 'Stock bientôt épuisé',
            default => 'Une nouvelle version est disponible',
        });

        return $this->redirectToRoute('lab_example', ['category' => 'toasts'], Response::HTTP_SEE_OTHER);
    }

    #[Route('/facture', name: 'invoice')]
    public function invoice(): Response
    {
        $this->toast(
            Toast::success('Facture F-2026-118 validée')
                ->description('Envoyée à compta@client.fr')
                ->action('Ouvrir', $this->generateUrl('lab_example', ['category' => 'toasts']))
                ->persistent()
        );

        return $this->redirectToRoute('lab_example', ['category' => 'toasts'], Response::HTTP_SEE_OTHER);
    }

    #[Route('/inventaire', name: 'inventory')]
    public function inventory(LowStockNotifier $notifier): Response
    {
        // Le contrôleur ne crée pas le toast : c'est le service qui l'ajoute
        $notifier->check('ART-1188', 2);

        return $this->redirectToRoute('lab_example', ['category' => 'toasts', '_fragment' => 'service'], Response::HTTP_SEE_OTHER);
    }

    #[Route('/import', name: 'import_start')]
    public function importStart(): Response
    {
        return $this->toastStream(
            Toast::loading('Import des articles…')->id('import')->progress(40)
        );
    }

    #[Route('/import/fin', name: 'import_done')]
    public function importDone(): Response
    {
        return $this->toastStream(
            Toast::success('Import terminé')->id('import')->description('1 248 articles importés')
        );
    }

    #[Route('/clients/{id}/supprimer', name: 'delete')]
    public function delete(Request $request, int $id): Response
    {
        if ($this->isCsrfTokenValid('delete'.$id, $request->getPayload()->getString('_token'))) {
            $request->getSession()->set('client_deleted', true);

            $this->toast(
                Toast::success('Client « Dupont SARL » supprimé')
                    ->action(
                        'Annuler',
                        $this->generateUrl('toasts_restore', ['id' => $id]),
                        method: 'POST',
                        csrfTokenId: 'restore'.$id,
                    )
                    ->duration(8000)
            );
        }

        return $this->redirectToRoute('lab_example', ['category' => 'toasts'], Response::HTTP_SEE_OTHER);
    }

    #[Route('/clients/{id}/restaurer', name: 'restore')]
    public function restore(Request $request, int $id): Response
    {
        if ($this->isCsrfTokenValid('restore'.$id, $request->getPayload()->getString('_token'))) {
            $request->getSession()->remove('client_deleted');
            $this->toast(Toast::info('Suppression annulée'));
        }

        return $this->redirectToRoute('lab_example', ['category' => 'toasts'], Response::HTTP_SEE_OTHER);
    }
}
