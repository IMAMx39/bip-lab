<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Lab\Catalog;
use App\Message\ImportArticles;
use Imamx95\Bip\Test\BipAssertionsTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;

final class ExamplesTest extends WebTestCase
{
    use BipAssertionsTrait;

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
