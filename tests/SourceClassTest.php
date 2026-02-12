<?php

declare(strict_types=1);

namespace App\Tests;

use App\Logger;
use App\SourceClass;
use PHPUnit\Framework\TestCase;

class SourceClassTest extends TestCase
{
    public function testHandle(): void
    {
        self::assertSame(1, (new SourceClass(new Logger()))->handle());
    }
}