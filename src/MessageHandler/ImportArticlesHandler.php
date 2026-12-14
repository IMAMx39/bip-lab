<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\ImportArticles;
use Imamx95\Bip\Mercure\ToastPublisher;
use Imamx95\Bip\Toast\Toast;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ImportArticlesHandler
{
    private const LOTS = 5;

    public function __construct(
        private readonly ToastPublisher $toasts,
    ) {
    }

    public function __invoke(ImportArticles $message): void
    {
        $toast = Toast::loading('Import des articles…')->id($message->toastId);

        for ($lot = 1; $lot <= self::LOTS; ++$lot) {
            usleep(700_000); // un lot de 250 articles

            // Même id et même titre : le toast déjà affiché ne fait qu'avancer sa barre
            $this->toasts->push($message->user, $toast->progress($lot / self::LOTS * 100));
        }

        $this->toasts->push($message->user, Toast::success('1 248 articles importés')->id($message->toastId));
    }
}
