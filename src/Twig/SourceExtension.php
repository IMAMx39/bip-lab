<?php

declare(strict_types=1);

namespace App\Twig;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Tempest\Highlight\Highlighter;
use Twig\Attribute\AsTwigFunction;

/**
 * Affiche le vrai code source d'un exemple, lu au moment du rendu : le code montré est toujours celui qui s'exécute.
 *
 *     {% set source = lab_source('App\\Controller\\Example\\ToastController::flash') %}
 *     {% set source = lab_source('templates/example/toasts/_flash.html.twig') %}
 */
final class SourceExtension
{
    private const LANGUAGES = ['php' => 'php', 'twig' => 'twig', 'yaml' => 'yaml', 'js' => 'javascript', 'css' => 'css'];

    private readonly Highlighter $highlighter;

    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
        $this->highlighter = new Highlighter();
    }

    /**
     * @param string $reference « Classe::méthode », « Classe » ou chemin d'un fichier du projet
     *
     * @return array{label: string, tab: string, html: string}
     */
    #[AsTwigFunction('lab_source')]
    public function source(string $reference): array
    {
        if (str_contains($reference, '::')) {
            [$class, $method] = explode('::', $reference, 2);
            if ($this->isLoadable($class)) {
                $reflection = new \ReflectionMethod($class, $method);
                $file = (string) $reflection->getFileName();
                $code = $this->methodSource($file, $reflection->getStartLine(), $reflection->getEndLine());
            } else {
                // En production, les tests ne sont pas chargés et PHPUnit n'est pas installé : on lit le fichier
                $file = $this->testFile($class);
                [$start, $end] = $this->methodLines($file, $method);
                $code = $this->methodSource($file, $start, $end);
            }
        } elseif (class_exists($reference) || interface_exists($reference)) {
            $file = (string) (new \ReflectionClass($reference))->getFileName();
            $code = $this->classSource($file);
        } else {
            $file = $this->projectDir.'/'.$reference;
            if (!is_file($file)) {
                throw new \InvalidArgumentException(\sprintf('Fichier "%s" introuvable.', $reference));
            }
            $code = (string) file_get_contents($file);
        }

        $code = trim(str_replace("\r\n", "\n", $code), "\n");
        $language = self::LANGUAGES[pathinfo($file, \PATHINFO_EXTENSION)] ?? 'text';
        $label = ltrim(str_replace([$this->projectDir, '\\'], ['', '/'], $file), '/');

        // Onglet : « Classe::méthode » pour une méthode, sinon le nom du fichier
        $tab = str_contains($reference, '::') ? substr($reference, (int) strrpos($reference, '\\') + 1) : basename($file);

        return ['label' => $label, 'tab' => $tab, 'html' => $this->highlighter->parse($code, $language)];
    }

    /**
     * La méthode avec ses attributs et son commentaire, sans l'indentation de la classe.
     */
    private function methodSource(string $file, int $startLine, int $endLine): string
    {
        $lines = file($file, \FILE_IGNORE_NEW_LINES) ?: [];
        $start = $startLine - 1;
        $end = $endLine;

        // Remonte sur les attributs (#[Route…]) et le commentaire qui précèdent la méthode
        while ($start > 0 && preg_match('#^\s*(\#\[|\*|/\*\*|\*/|//|\]|\))#', $lines[$start - 1])) {
            --$start;
        }

        $slice = \array_slice($lines, $start, $end - $start);
        $indent = min(array_map(
            static fn (string $line): int => \strlen($line) - \strlen(ltrim($line)),
            array_filter($slice, static fn (string $line): bool => '' !== trim($line)),
        ) ?: [0]);

        return implode("\n", array_map(static fn (string $line): string => substr($line, $indent), $slice));
    }

    private function isLoadable(string $class): bool
    {
        try {
            return class_exists($class);
        } catch (\Error) {
            // Classe dont le parent n'est pas installé (un WebTestCase sans PHPUnit)
            return false;
        }
    }

    private function testFile(string $class): string
    {
        if (!str_starts_with($class, 'App\\Tests\\')) {
            throw new \InvalidArgumentException(\sprintf('Classe "%s" introuvable.', $class));
        }

        $file = $this->projectDir.'/tests/'.str_replace('\\', '/', substr($class, \strlen('App\\Tests\\'))).'.php';
        if (!is_file($file)) {
            throw new \InvalidArgumentException(\sprintf('Fichier de la classe "%s" introuvable.', $class));
        }

        return $file;
    }

    /**
     * Première et dernière ligne d'une méthode, trouvées dans les tokens du fichier.
     *
     * @return array{int, int}
     */
    private function methodLines(string $file, string $method): array
    {
        $tokens = \PhpToken::tokenize((string) file_get_contents($file));
        $count = \count($tokens);

        for ($i = 0; $i < $count; ++$i) {
            if (!$tokens[$i]->is(\T_FUNCTION)) {
                continue;
            }

            $name = $i + 1;
            while ($name < $count && $tokens[$name]->isIgnorable()) {
                ++$name;
            }
            if ($name >= $count || $tokens[$name]->text !== $method) {
                continue;
            }

            $depth = 0;
            for ($j = $name; $j < $count; ++$j) {
                if ('{' === $tokens[$j]->text) {
                    ++$depth;
                } elseif ('}' === $tokens[$j]->text && 0 === --$depth) {
                    return [$tokens[$i]->line, $tokens[$j]->line];
                }
            }
        }

        throw new \InvalidArgumentException(\sprintf('Méthode "%s" introuvable dans "%s".', $method, $file));
    }

    /**
     * Le fichier d'une classe, sans l'en-tête <?php et declare(strict_types=1).
     */
    private function classSource(string $file): string
    {
        $code = (string) file_get_contents($file);

        return (string) preg_replace('#^<\?php\s+(declare\(strict_types=1\);\s+)?#', '', $code);
    }
}
