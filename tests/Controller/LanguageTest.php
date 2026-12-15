<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Lab\Catalog;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LanguageTest extends WebTestCase
{
    public function testHomePageIsInEnglish(): void
    {
        $client = self::clientIn('en');
        $client->request('GET', '/');

        self::assertSelectorExists('html[lang="en"]');
        self::assertSelectorTextContains('.sidebar', 'Playground');
        self::assertSelectorTextContains('h1', 'Every Bip feature');
        self::assertSelectorTextContains('.index', 'Build a toast, show it, copy its PHP and JavaScript code.');
        self::assertSelectorTextContains('.topbar', 'Log in');
    }

    public function testExamplePageIsInEnglish(): void
    {
        $client = self::clientIn('en');
        $client->request('GET', '/exemples/toasts');

        self::assertPageTitleSame('Toasts · Bip Lab');
        self::assertSelectorTextContains('#undo h2', 'Delete, then undo');
        self::assertSelectorTextContains('#toast .try button', 'Approve the invoice');
    }

    public function testFrenchIsTheDefaultLanguage(): void
    {
        $client = static::createClient();
        $client->request('GET', '/exemples/toasts');

        self::assertSelectorExists('html[lang="fr"]');
        self::assertSelectorTextContains('#undo h2', 'Supprimer, puis annuler');
        self::assertSelectorTextContains('#toast .try button', 'Valider la facture');
    }

    /**
     * Le lab n'est traduit qu'en français et en anglais : les autres langues ne changent que les libellés de Bip.
     */
    public function testOtherLanguagesShowTheLabInEnglish(): void
    {
        $client = self::clientIn('de');
        $client->request('GET', '/exemples/reglages');

        self::assertSelectorTextContains('h1', 'Settings');
        self::assertSelectorTextContains('#labels', 'Abbrechen');
    }

    public function testFormErrorsAreInEnglish(): void
    {
        $client = self::clientIn('en');
        $crawler = $client->request('GET', '/exemples/bac-a-sable');
        $client->submit($crawler->selectButton('Show with PHP')->form([
            'playground[title]' => '',
            'playground[progress]' => '150',
            'playground[actionLabel]' => 'Open',
        ]), serverParameters: ['HTTP_ORIGIN' => 'http://localhost']);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('#playground', 'The title is required.');
        self::assertSelectorTextContains('#playground', 'Between 0 and 100.');
        self::assertSelectorTextContains('#playground', 'An action needs a URL.');
    }

    /**
     * Une clé sans traduction s'affiche telle quelle : « demo.toasts.delete » au lieu du texte.
     */
    #[DataProvider('pages')]
    public function testNoTranslationKeyIsVisible(string $locale, string $path): void
    {
        $client = self::clientIn($locale);
        $client->loginUser(self::getContainer()->get('security.user.provider.concrete.lab_users')->loadUserByIdentifier('alice@bip.lab'));
        $crawler = $client->request('GET', $path);

        self::assertResponseIsSuccessful();

        // Le code affiché contient des clés, c'est normal
        $crawler->filter('.example__code')->each(static fn ($node) => $node->getNode(0)->remove());
        self::assertDoesNotMatchRegularExpression('/\b(nav|home|login|account|example|demo|form|frame|theme|category|group|contact|playground)\.[a-z_-]+(\.[a-z_-]+)*\b(?!\()/', $crawler->filter('body')->html());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function pages(): iterable
    {
        $paths = ['/', '/connexion', '/compte', '/cadre/bootstrap', '/cadre/tailwind'];
        foreach (array_keys(Catalog::categories()) as $slug) {
            $paths[] = '/exemples/'.$slug;
        }

        foreach (['fr', 'en'] as $locale) {
            foreach ($paths as $path) {
                yield $locale.' '.$path => [$locale, $path];
            }
        }
    }

    private static function clientIn(string $locale): KernelBrowser
    {
        $client = static::createClient();
        $client->request('GET', '/langue/'.$locale);

        return $client;
    }
}
