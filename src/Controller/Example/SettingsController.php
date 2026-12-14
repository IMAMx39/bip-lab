<?php

declare(strict_types=1);

namespace App\Controller\Example;

use Imamx95\Bip\Controller\ToastTrait;
use Imamx95\Bip\Toast\Toast;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Translation\TranslatableMessage;

#[Route('/exemples/reglages', name: 'settings_', methods: ['POST'])]
final class SettingsController extends AbstractController
{
    use ToastTrait;

    #[Route('/traduit', name: 'translated')]
    public function translated(): Response
    {
        $this->toast(
            Toast::success(new TranslatableMessage('order.saved', ['%number%' => 'C-2026-0042'], 'lab'))
                ->description(new TranslatableMessage('order.sent', ['%email%' => 'compta@client.fr'], 'lab'))
        );

        return $this->redirectToRoute('lab_example', ['category' => 'reglages'], Response::HTTP_SEE_OTHER);
    }

    #[Route('/flash-traduit', name: 'translated_flash')]
    public function translatedFlash(): Response
    {
        // Une clé de traduction : bip.flash_translation_domain la traduit dans la langue de la requête
        $this->addFlash('success', 'flash.client_saved');

        return $this->redirectToRoute('lab_example', ['category' => 'reglages'], Response::HTTP_SEE_OTHER);
    }
}
