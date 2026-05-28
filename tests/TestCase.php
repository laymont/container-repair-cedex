<?php

declare(strict_types=1);

namespace Laymont\Cedex\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Laymont\Cedex\Infrastructure\CedexServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            CedexServiceProvider::class,
        ];
    }
}
