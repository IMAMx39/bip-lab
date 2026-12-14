<?php

declare(strict_types=1);

namespace App\Twig;

use App\Lab\Catalog;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Yaml\Yaml;
use Twig\Attribute\AsTwigFunction;

final class LabExtension
{
    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    /**
     * @return array<string, array{title: string, icon: string, summary: string, examples: list<array<string, mixed>>}>
     */
    #[AsTwigFunction('lab_categories')]
    public function categories(): array
    {
        return Catalog::categories();
    }

    /**
     * @return array<string, array<string, array{title: string, icon: string, summary: string, examples: list<array<string, mixed>>}>>
     */
    #[AsTwigFunction('lab_groups')]
    public function groups(): array
    {
        $categories = Catalog::categories();

        return array_map(
            static fn (array $slugs): array => array_combine($slugs, array_map(static fn (string $slug): array => $categories[$slug], $slugs)),
            Catalog::groups(),
        );
    }

    /**
     * Les catégories avant et après celle-ci, dans l'ordre du menu.
     *
     * @return array{previous: string|null, next: string|null}
     */
    #[AsTwigFunction('lab_neighbors')]
    public function neighbors(string $slug): array
    {
        $order = array_merge(...array_values(Catalog::groups()));
        $index = array_search($slug, $order, true);

        return [
            'previous' => false === $index ? null : ($order[$index - 1] ?? null),
            'next' => false === $index ? null : ($order[$index + 1] ?? null),
        ];
    }

    /**
     * Le ressort réglé dans config/packages/bip.yaml, lu à chaque page : modifiez le fichier, rechargez.
     *
     * @return array{stiffness: int|float, damping: int|float}
     */
    #[AsTwigFunction('lab_spring')]
    public function spring(): array
    {
        $config = Yaml::parseFile($this->projectDir.'/config/packages/bip.yaml')['bip']['spring'] ?? [];

        return ['stiffness' => $config['stiffness'] ?? 380, 'damping' => $config['damping'] ?? 30];
    }
}
