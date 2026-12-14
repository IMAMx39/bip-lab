<?php

declare(strict_types=1);

namespace App\Controller\Example;

use App\Controller\LabController;
use App\Form\PlaygroundType;
use App\Lab\PlaygroundToast;
use Imamx95\Bip\Controller\ToastTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PlaygroundController extends AbstractController
{
    use ToastTrait;

    #[Route('/exemples/bac-a-sable/toast', name: 'playground_show', methods: ['POST'])]
    public function show(Request $request): Response
    {
        $form = $this->createForm(PlaygroundType::class, new PlaygroundToast(), [
            'action' => $this->generateUrl('playground_show'),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var PlaygroundToast $playground */
            $playground = $form->getData();

            return $this->toastStream($playground->toToast());
        }

        // Saisie invalide : la page est réaffichée en 422, avec les erreurs sous les champs
        return $this->forward(LabController::class.'::example', ['category' => 'bac-a-sable', 'playgroundForm' => $form]);
    }
}
