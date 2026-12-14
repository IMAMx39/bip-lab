<?php

declare(strict_types=1);

namespace App\Controller\Example;

use App\Controller\LabController;
use App\Form\ContactType;
use Imamx95\Bip\Controller\ToastTrait;
use Imamx95\Bip\Toast\Toast;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/exemples/confirmations', name: 'confirm_', methods: ['POST'])]
final class ConfirmController extends AbstractController
{
    use ToastTrait;

    #[Route('/devis/{id}/supprimer', name: 'delete')]
    public function delete(int $id): Response
    {
        // Le dialogue de confirmation a été validé dans le navigateur
        $this->toast(Toast::success(\sprintf('Devis D-%d supprimé', $id)));

        return $this->redirectToRoute('lab_example', ['category' => 'confirmations'], Response::HTTP_SEE_OTHER);
    }

    #[Route('/contact', name: 'contact')]
    public function contact(Request $request): Response
    {
        $form = $this->createForm(ContactType::class, options: [
            'action' => $this->generateUrl('confirm_contact'),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->toast(Toast::success('Contact créé')->description($form->get('email')->getData()));

            return $this->redirectToRoute('lab_example', ['category' => 'confirmations'], Response::HTTP_SEE_OTHER);
        }

        // Formulaire invalide : la page est réaffichée en 422 et le dialogue se rouvre avec les erreurs
        return $this->forward(LabController::class.'::example', ['category' => 'confirmations', 'contactForm' => $form]);
    }

    #[Route('/devis/{id}/refuser', name: 'refuse')]
    public function refuse(Request $request, int $id): Response
    {
        $reason = $request->getPayload()->getString('reason');

        $this->toast(Toast::info(\sprintf('Devis D-%d refusé', $id))->description('Motif : '.$reason));

        return $this->redirectToRoute('lab_example', ['category' => 'confirmations'], Response::HTTP_SEE_OTHER);
    }
}
