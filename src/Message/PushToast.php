<?php

declare(strict_types=1);

namespace App\Message;

final class PushToast
{
    public function __construct(
        public readonly string $user,
    ) {
    }
}
