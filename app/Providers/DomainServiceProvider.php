<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\AccessControl\Application\ValidateExitUseCase;
use Src\AccessControl\Domain\Ports\CredentialPort;
use Src\AccessControl\Domain\Ports\IdentityPort;
use Src\AccessControl\Infrastructure\CredentialAdapter;
use Src\AccessControl\Infrastructure\IdentityAdapter;
use Src\AuditLog\Domain\AccessEventRepository;
use Src\AuditLog\Infrastructure\Eloquent\EloquentAccessEventRepository;
use Src\Credential\Domain\DeviceRepository;
use Src\Credential\Domain\NonceRepository;
use Src\Credential\Domain\TokenValidator;
use Src\Credential\Infrastructure\Eloquent\EloquentDeviceRepository;
use Src\Credential\Infrastructure\Eloquent\EloquentNonceRepository;
use Src\Identity\Domain\EmployeeRepository;
use Src\Identity\Infrastructure\SqlServer\SqlServerEmployeeRepository;

class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Identity
        $this->app->bind(EmployeeRepository::class, SqlServerEmployeeRepository::class);

        // Credential
        $this->app->bind(DeviceRepository::class, EloquentDeviceRepository::class);
        $this->app->bind(NonceRepository::class, EloquentNonceRepository::class);
        $this->app->singleton(TokenValidator::class, fn() => new TokenValidator(
            config('access.token_hmac_key')
        ));

        // Ports
        $this->app->bind(IdentityPort::class, IdentityAdapter::class);
        $this->app->bind(CredentialPort::class, CredentialAdapter::class);

        // AuditLog
        $this->app->bind(AccessEventRepository::class, EloquentAccessEventRepository::class);

        // Use Cases
        $this->app->bind(ValidateExitUseCase::class, fn($app) => new ValidateExitUseCase(
            $app->make(IdentityPort::class),
            $app->make(CredentialPort::class),
        ));
    }
}
