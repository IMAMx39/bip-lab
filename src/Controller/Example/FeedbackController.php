<?php

declare(strict_types=1);

namespace App\Controller\Example;

use Imamx95\Bip\Controller\ToastTrait;
use Imamx95\Bip\Toast\Toast;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/exemples/son', name: 'feedback_', methods: ['POST'])]
final class FeedbackController extends AbstractController
{
    use ToastTrait;

    /**
     * Le son et la vibration sont désactivés dans bip.yaml : sound() et vibrate() les forcent pour ce toast.
     */
    #[Route('/scan', name: 'scan')]
    public function scan(Request $request): Response
    {
        $code = $request->getPayload()->getString('code');

        if (str_starts_with($code, 'COL-')) {
            return $this->toastStream(Toast::success('Colis validé')->description($code)->sound()->vibrate());
        }

        return $this->toastStream(Toast::error('Code-barres inconnu')->description($code)->sound()->vibrate());
    }
}
