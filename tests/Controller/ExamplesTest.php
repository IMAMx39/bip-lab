<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Lab\Catalog;
use Imamx95\Bip\Test\BipAssertionsTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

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
