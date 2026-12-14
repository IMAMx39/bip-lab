<?php

declare(strict_types=1);

namespace App\Twig;

use App\Lab\Catalog;
use Twig\Attribute\AsTwigFunction;

final class LabExtension
{
    /**
     * @return array<string, array{title: string, icon: string, summary: string, examples: list<array<string, mixed>>}>
     */
    #[AsTwigFunction('lab_categories')]
    public function categories(): array
    {
        return Catalog::categories();
    }
}
