<?php

declare(strict_types=1);

namespace App\Tests\Fixtures;

// Son parent n'existe pas : comme un test en production, où PHPUnit n'est pas installé
final class WithoutParent extends \PHPUnit\NotInstalled\TestCase
{
    public function testSample(): void
    {
        $braces = ['{' => '}'];
    }
}
