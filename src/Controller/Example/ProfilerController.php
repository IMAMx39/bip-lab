<?php

declare(strict_types=1);

namespace App\Controller\Example;

use Imamx95\Bip\Controller\ToastTrait;
use Imamx95\Bip\Toast\Toast;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfilerController extends AbstractController
{
    use ToastTrait;

    #[Route('/exemples/tests/profiler', name: 'tests_profiler', methods: ['POST'])]
    public function profiler(): Response
    {
        $this->toast(Toast::success('Toast vu par le Profiler')->description('Ouvrez le panneau Bip de la barre de débogage.'));
        $this->addFlash('notice', 'Un addFlash() converti en toast apparaît aussi dans le panneau');

        return $this->redirectToRoute('lab_example', ['category' => 'tests', '_fragment' => 'profiler'], Response::HTTP_SEE_OTHER);
    }
}
