<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\PushToast;
use Imamx95\Bip\Mercure\ToastPublisher;
use Imamx95\Bip\Toast\Toast;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class PushToastHandler
{
    public function __construct(
        private readonly ToastPublisher $toasts,
    ) {
    }

    public function __invoke(PushToast $message): void
    {
        $this->toasts->push($message->user, Toast::success('Bonjour depuis le worker')
            ->description('Envoyé par Mercure, sans requête de votre navigateur.'));
    }
}
