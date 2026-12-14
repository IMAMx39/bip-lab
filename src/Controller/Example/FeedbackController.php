<?php

declare(strict_types=1);

namespace App\Controller\Example;

use Imamx95\Bip\Controller\ToastTrait;
use Imamx95\Bip\Toast\Toast;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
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

    /**
     * Mode terminal : un cookie que templates/lab/_toaster.html.twig lit pour passer sound: true à bip_toaster().
     */
    #[Route('/terminal', name: 'terminal')]
    public function terminal(Request $request): Response
    {
        $response = $this->redirectToRoute('lab_example', ['category' => 'son', '_fragment' => 'terminal'], Response::HTTP_SEE_OTHER);

        if ($request->cookies->has('lab_terminal')) {
            $response->headers->clearCookie('lab_terminal');
            $this->toast(Toast::info('Mode terminal désactivé'));
        } else {
            $response->headers->setCookie(Cookie::create('lab_terminal', '1'));
            $this->toast(Toast::info('Mode terminal activé')->description('Chaque toast de la page a son signal.'));
        }

        return $response;
    }

    #[Route('/enregistrer', name: 'save')]
    public function save(Request $request): Response
    {
        // silent() : jamais de son ni de vibration, même en mode terminal
        return $this->toastStream($request->getPayload()->getBoolean('silent')
            ? Toast::success('Brouillon enregistré')->description('Sans signal : silent().')->silent()
            : Toast::success('Commande validée')->description('Avec le signal du type success.'));
    }
}
