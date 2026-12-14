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
}
