<?php

declare(strict_types=1);

namespace App\Message;

final class ImportArticles
{
    public function __construct(
        public readonly string $user,
        public readonly string $toastId,
    ) {
    }
}
