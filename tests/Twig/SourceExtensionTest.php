<?php

declare(strict_types=1);

namespace App\Tests\Twig;

use App\Twig\SourceExtension;
use PHPUnit\Framework\TestCase;

final class SourceExtensionTest extends TestCase
{
    public function testShowsAMethodOfAClassThatCannotBeLoaded(): void
    {
        $source = (new SourceExtension(\dirname(__DIR__, 2)))->source('App\Tests\Fixtures\WithoutParent::testSample');

        self::assertSame('tests/Fixtures/WithoutParent.php', $source['label']);
        self::assertSame('WithoutParent::testSample', $source['tab']);
        self::assertStringContainsString('testSample', $source['html']);
        self::assertStringContainsString('$braces', $source['html']);
        self::assertStringNotContainsString('final class', $source['html']);
    }

    public function testMarksTheLinesThatShowAToast(): void
    {
        $extension = new SourceExtension(\dirname(__DIR__, 2));

        $flash = $extension->source('App\Controller\Example\ToastController::flash');
        self::assertCount(1, $flash['marks']);
        ['line' => $line, 'lines' => $count] = $flash['marks'][0];
        $marked = \array_slice(explode("\n", strip_tags($flash['html'])), $line, $count);
        self::assertStringContainsString('addFlash(', $marked[0]);
        self::assertSame('});', trim($marked[$count - 1]));

        // Le commentaire de la classe parle de toast.promise(), il n'est pas surligné
        self::assertCount(1, $extension->source('assets/controllers/promise_controller.js')['marks']);
        // « toast.dismiss() » est aussi cité dans une chaîne de ce fichier
        $types = $extension->source('assets/controllers/toast_types_controller.js');
        $lines = explode("\n", html_entity_decode(strip_tags($types['html'])));
        self::assertStringStartsWith('toast[type](', trim($lines[$types['marks'][0]['line']]));
        self::assertSame([], $extension->source('config/packages/bip.yaml')['marks']);
    }
}
