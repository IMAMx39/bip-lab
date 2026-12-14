<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\ExportClients;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Ne connaît pas Bip : le ToastStamp joint au message s'occupe des toasts.
 */
#[AsMessageHandler]
final class ExportClientsHandler
{
    public function __invoke(ExportClients $message): void
    {
        sleep(2); // l'export prend un peu de temps

        if ($message->fail) {
            throw new \RuntimeException('Le serveur de fichiers ne répond pas.');
        }
    }
}
