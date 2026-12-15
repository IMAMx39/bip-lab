<?php

declare(strict_types=1);

namespace App\Tests\Translation;

use App\Lab\Catalog;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Translation\Loader\YamlFileLoader;
use Symfony\Component\Translation\MessageCatalogueInterface;
use Symfony\Component\Translation\TranslatorBagInterface;

final class CatalogueTest extends KernelTestCase
{
    /**
     * Une clé oubliée en français s'afficherait en anglais, la langue de repli.
     */
    #[DataProvider('domains')]
    public function testFrenchAndEnglishHaveTheSameKeys(string $domain): void
    {
        $keys = static function (string $locale) use ($domain): array {
            $file = \dirname(__DIR__, 2).\sprintf('/translations/%s.%s.yaml', $domain, $locale);
            self::assertFileExists($file);
            $keys = array_keys((new YamlFileLoader())->load($file, $locale, $domain)->all($domain));
            sort($keys);

            return $keys;
        };

        self::assertSame($keys('fr'), $keys('en'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function domains(): iterable
    {
        foreach (['messages', 'catalog', 'validators', 'lab'] as $domain) {
            yield $domain => [$domain];
        }
    }

    public function testEveryExampleIsTranslated(): void
    {
        $keys = [];
        foreach (array_keys(Catalog::groups()) as $group) {
            $keys[] = 'group.'.$group;
        }
        foreach (Catalog::categories() as $slug => $category) {
            array_push($keys, "category.$slug.title", "category.$slug.summary");
            foreach ($category['examples'] as $example) {
                array_push($keys, "category.$slug.examples.{$example['id']}.title", "category.$slug.examples.{$example['id']}.text");
            }
        }

        foreach (['fr', 'en'] as $locale) {
            $translated = array_keys($this->catalogue($locale)->all('catalog'));

            self::assertSame([], array_values(array_diff($keys, $translated)), 'Traductions manquantes : '.$locale);
            self::assertSame([], array_values(array_diff($translated, $keys)), 'Traductions sans exemple : '.$locale);
        }
    }

    private function catalogue(string $locale): MessageCatalogueInterface
    {
        $translator = self::getContainer()->get('translator');
        self::assertInstanceOf(TranslatorBagInterface::class, $translator);

        return $translator->getCatalogue($locale);
    }
}
