<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Lab\Catalog;
use App\Message\ImportArticles;
use Imamx95\Bip\Test\BipAssertionsTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;

final class ExamplesTest extends WebTestCase
{
    use BipAssertionsTrait;

    /**
     * Chaque action de la boutique de l'accueil mène au code d'un exemple qui existe.
     */
    public function testShopLinksToExistingExamples(): void
    {
        $client = static::createClient();
        $urls = $client->request('GET', '/')->filter('.shop__source a')->extract(['href']);

        self::assertNotEmpty($urls);
        foreach ($urls as $url) {
            $client->request('GET', $url);
            self::assertResponseIsSuccessful();
            self::assertSelectorExists('#'.parse_url($url, \PHP_URL_FRAGMENT));
        }
    }

    public function testFlashBecomesAToast(): void
    {
        $client = static::createClient();
        $client->request('POST', '/exemples/toasts/flash', ['type' => 'success']);
        $client->followRedirect();

        self::assertToastDisplayed('success', 'Client enregistré');
    }

    public function testStreamShowsAToastWithoutReload(): void
    {
        $client = static::createClient();
        $client->request('POST', '/exemples/turbo-stream/panier', server: ['HTTP_ACCEPT' => 'text/vnd.turbo-stream.html']);

        self::assertResponseIsSuccessful();
        self::assertToastDisplayed('success', 'Ajouté au panier', 'Clavier mécanique, 89 €');
    }

    public function testBusinessExceptionKeepsThePage(): void
    {
        $client = static::createClient();
        $client->request('POST', '/exemples/exceptions/commander', ['quantity' => 5], server: [
            'HTTP_ACCEPT' => 'text/vnd.turbo-stream.html, text/html',
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertToastDisplayed('warning', 'Stock insuffisant pour ART-1188 : 5 demandés, 2 disponibles.');
    }

    public function testScanForcesSoundAndVibration(): void
    {
        $client = static::createClient();
        $client->request('POST', '/exemples/son/scan', ['code' => 'XZ-0000'], server: ['HTTP_ACCEPT' => 'text/vnd.turbo-stream.html']);

        self::assertResponseIsSuccessful();
        self::assertSame(
            [['type' => 'error', 'title' => 'Code-barres inconnu', 'description' => 'XZ-0000', 'sound' => true, 'vibrate' => true]],
            self::getDisplayedToasts(),
        );
    }

    public function testFailedExportReturnsTheMessageShownByToastPromise(): void
    {
        $client = static::createClient();
        $client->request('POST', '/exemples/javascript/export?fail=1');

        self::assertResponseStatusCodeSame(503);
        self::assertSame(['error' => 'Le serveur de fichiers ne répond pas.'], json_decode((string) $client->getResponse()->getContent(), true));
    }

    public function testImportShowsAProgressToastAndQueuesTheWork(): void
    {
        $client = static::createClient();
        $client->loginUser(self::getContainer()->get('security.user.provider.concrete.lab_users')->loadUserByIdentifier('alice@bip.lab'));
        $client->request('POST', '/exemples/temps-reel/import', server: ['HTTP_ACCEPT' => 'text/vnd.turbo-stream.html']);

        self::assertResponseIsSuccessful();
        [$toast] = self::getDisplayedToasts();
        self::assertSame(['loading', 'Import des articles…', 0], [$toast['type'], $toast['title'], $toast['progress']]);

        /** @var InMemoryTransport $transport */
        $transport = self::getContainer()->get('messenger.transport.async');
        [$envelope] = $transport->getSent();
        self::assertInstanceOf(ImportArticles::class, $envelope->getMessage());
        self::assertSame($toast['id'], $envelope->getMessage()->toastId);
    }

    public function testPlaygroundShowsTheComposedToast(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/exemples/bac-a-sable');
        $client->submit($crawler->selectButton('Afficher avec PHP')->form([
            'playground[type]' => 'warning',
            'playground[title]' => 'Stock bas',
            'playground[description]' => '',
            'playground[id]' => 'stock-1188',
            'playground[persistent]' => true,
            'playground[progress]' => '40',
            'playground[actionLabel]' => 'Commander',
            'playground[actionUrl]' => '/exemples/toasts',
            'playground[sound]' => true,
        ]), serverParameters: ['HTTP_ACCEPT' => 'text/vnd.turbo-stream.html', 'HTTP_ORIGIN' => 'http://localhost']);

        self::assertResponseIsSuccessful();
        self::assertSame([[
            'type' => 'warning',
            'title' => 'Stock bas',
            'id' => 'stock-1188',
            'duration' => null,
            'progress' => 40,
            'sound' => true,
            'actions' => [['label' => 'Commander', 'url' => '/exemples/toasts']],
        ]], self::getDisplayedToasts());
    }

    public function testPlaygroundRejectsInvalidValues(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/exemples/bac-a-sable');
        $client->submit($crawler->selectButton('Afficher avec PHP')->form([
            'playground[title]' => '',
            'playground[progress]' => '150',
            'playground[actionLabel]' => 'Ouvrir',
        ]), serverParameters: ['HTTP_ORIGIN' => 'http://localhost']);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('#playground', 'Le titre est obligatoire.');
        self::assertSelectorTextContains('#playground', 'Entre 0 et 100.');
        self::assertSelectorTextContains('#playground', 'Une action a besoin d\'une URL.');
        self::assertNoToast();
    }

    public function testHtmlInAToastStaysText(): void
    {
        $client = static::createClient();
        $client->request('POST', '/exemples/cas-limites/contenu', ['case' => 'html'], server: ['HTTP_ACCEPT' => 'text/vnd.turbo-stream.html']);

        self::assertResponseIsSuccessful();
        self::assertToastDisplayed('info', '<img src=x onerror=alert(1)>', '<b>pas en gras</b> & <script>alert(2)</script>');
        self::assertStringNotContainsString('<img src=x', (string) $client->getResponse()->getContent());
    }

    public function testRightToLeftTextIsKept(): void
    {
        $client = static::createClient();
        $client->request('POST', '/exemples/cas-limites/contenu', ['case' => 'arabic'], server: ['HTTP_ACCEPT' => 'text/vnd.turbo-stream.html']);

        self::assertToastDisplayed('info', 'تم حفظ العميل', 'شركة دوبون، ليون · 12 طلبًا');
    }

    public function testFrameFormUpdatesTheFrameAndShowsAToast(): void
    {
        $client = static::createClient();
        $client->request('POST', '/exemples/turbo-stream/stock', server: ['HTTP_ACCEPT' => 'text/vnd.turbo-stream.html', 'HTTP_TURBO_FRAME' => 'stock-frame']);

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('<turbo-stream action="update" target="stock-frame">', (string) $client->getResponse()->getContent());
        self::assertToastDisplayed('success', 'Article réservé', 'Il en reste 4.');
    }

    public function testFlashKeyIsTranslatedInTheRequestLanguage(): void
    {
        $client = static::createClient();
        $client->request('GET', '/langue/en');
        $client->request('POST', '/exemples/reglages/flash-traduit');
        $client->followRedirect();

        self::assertToastDisplayed('success', 'Customer saved');
    }

    public function testFramePagesLoadTheirBipTheme(): void
    {
        $client = static::createClient();

        $client->request('GET', '/cadre/bootstrap?theme=dark');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('html[data-bs-theme="dark"]');
        self::assertStringContainsString('bip-bootstrap', (string) $client->getResponse()->getContent());

        $client->request('GET', '/cadre/tailwind');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('html.light');
        self::assertStringContainsString('bip-tailwind', (string) $client->getResponse()->getContent());
    }

    /**
     * Le menu montre chaque catégorie une fois : une catégorie oubliée dans Catalog::groups() serait introuvable.
     */
    public function testEveryCategoryIsInOneMenuGroup(): void
    {
        $grouped = array_merge(...array_values(Catalog::groups()));

        self::assertEqualsCanonicalizing(array_keys(Catalog::categories()), $grouped);
        self::assertSame(array_unique($grouped), $grouped);
    }

    public function testServiceAddsAToastForTheNextPage(): void
    {
        $client = static::createClient();
        $client->request('POST', '/exemples/toasts/inventaire');
        $client->followRedirect();

        self::assertToastCount(1);
        self::assertToastDisplayed('warning', 'Stock bas : ART-1188', '2 pièces restantes, seuil d\'alerte 5.');
    }

    public function testTerminalModeTurnsSoundOnForThePage(): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/exemples/son');
        self::assertFalse(self::toasterOptions($crawler)['feedback']['sound']);

        $client->getCookieJar()->set(new Cookie('lab_terminal', '1'));
        $crawler = $client->request('GET', '/exemples/son');
        $feedback = self::toasterOptions($crawler)['feedback'];
        self::assertTrue($feedback['sound']);
        self::assertContains('info', $feedback['types']);
    }

    public function testSilentToastNeverPlaysASound(): void
    {
        $client = static::createClient();
        $client->request('POST', '/exemples/son/enregistrer', ['silent' => '1'], server: ['HTTP_ACCEPT' => 'text/vnd.turbo-stream.html']);

        [$toast] = self::getDisplayedToasts();
        self::assertSame([false, false], [$toast['sound'], $toast['vibrate']]);
    }

    public function testBipLabelsFollowTheRequestLanguage(): void
    {
        $client = static::createClient();
        $client->request('GET', '/langue/de');
        $client->request('GET', '/exemples/reglages');

        self::assertSelectorTextContains('#labels', 'Abbrechen');
    }

    /**
     * @return array<string, mixed>
     */
    private static function toasterOptions(Crawler $crawler): array
    {
        return json_decode((string) $crawler->filter('.bip-toaster')->attr('data-imamx95--bip--toaster-options-value'), true);
    }

    /**
     * Chaque page s'affiche, avec le code de ses exemples.
     */
    #[DataProvider('categories')]
    public function testCategoryPageRenders(string $slug): void
    {
        $client = static::createClient();
        $client->request('GET', '/exemples/'.$slug);

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('.example .code pre');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function categories(): iterable
    {
        foreach (array_keys(Catalog::categories()) as $slug) {
            yield $slug => [$slug];
        }
    }
}
