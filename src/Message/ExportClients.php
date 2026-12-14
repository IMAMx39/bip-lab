<?php

declare(strict_types=1);

namespace App\Message;

final class ExportClients
{
    public function __construct(
        public readonly bool $fail = false,
    ) {
    }
}
