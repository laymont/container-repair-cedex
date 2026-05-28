<?php

declare(strict_types=1);

namespace Laymont\Cedex\Infrastructure;

use Illuminate\Support\ServiceProvider;
use Laymont\Cedex\Domain\Services\RepairValidator;
use Laymont\Cedex\Repositories\DamageCodeRepository;

/**
 * Laravel Service Provider for CEDEX package.
 * Registers services and bindings for dependency injection.
 */
final class CedexServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->registerDomainServices();
        $this->registerRepositories();
    }

    private function registerDomainServices(): void
    {
        $this->app->singleton(RepairValidator::class, fn () => new RepairValidator());
    }

    private function registerRepositories(): void
    {
        $this->app->singleton(DamageCodeRepository::class, fn () => new DamageCodeRepository());
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../Data' => resource_path('data/cedex'),
            ], 'cedex-data');
        }
    }
}
