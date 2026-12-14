<?php

declare(strict_types=1);

namespace App\Controller\Example;

use App\Message\ExportClients;
use App\Message\ImportArticles;
use App\Message\PushToast;
use Imamx95\Bip\Controller\ToastTrait;
use Imamx95\Bip\Messenger\ToastStamp;
use Imamx95\Bip\Toast\Toast;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\DelayStamp;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/exemples/temps-reel', name: 'realtime_', methods: ['POST'])]
#[IsGranted('ROLE_USER')]
final class RealtimeController extends AbstractController
{
    use ToastTrait;

    #[Route('/plus-tard', name: 'later')]
    public function later(MessageBusInterface $bus): Response
    {
        $bus->dispatch(new PushToast($this->getUser()->getUserIdentifier()), [new DelayStamp(3000)]);

        return $this->toastStream(Toast::info('Message confié au worker')->description('Le toast arrive dans 3 secondes.'));
    }

    #[Route('/export', name: 'export')]
    public function export(Request $request, MessageBusInterface $bus): Response
    {
        $stamp = new ToastStamp(
            $this->getUser(),
            success: Toast::success('Export prêt')->description('clients.csv, 1 248 lignes'),
            failure: Toast::error('L\'export a échoué')->description('Le serveur de fichiers ne répond pas.'),
            locale: $request->getLocale(),
        );

        $bus->dispatch(new ExportClients(fail: $request->getPayload()->getBoolean('fail')), [$stamp]);

        return $this->toastStream(Toast::loading('Export en cours…')->id($stamp->getId()));
    }

    #[Route('/import', name: 'import')]
    public function import(MessageBusInterface $bus): Response
    {
        $toastId = 'import-'.bin2hex(random_bytes(4));
        $bus->dispatch(new ImportArticles($this->getUser()->getUserIdentifier(), $toastId));

        return $this->toastStream(Toast::loading('Import des articles…')->id($toastId)->progress(0));
    }
}
