<?php

namespace Src\AccessControl\Infrastructure;

use Src\AccessControl\Domain\Ports\CredentialPort;
use Src\Credential\Domain\DeviceRepository;
use Src\Credential\Domain\NonceRepository;
use Src\Credential\Domain\TokenValidator;

final class CredentialAdapter implements CredentialPort
{
    public function __construct(
        private readonly DeviceRepository $devices,
        private readonly NonceRepository  $nonces,
        private readonly TokenValidator   $tokenValidator,
    ) {}

    public function isDeviceWhitelisted(string $deviceId): bool
    {
        return $this->devices->isWhitelisted($deviceId);
    }

    public function isNonceReplay(string $nonce, string $deviceId): bool
    {
        return $this->nonces->exists($nonce, $deviceId);
    }

    public function storeNonce(string $nonce, string $deviceId): void
    {
        $this->nonces->store($nonce, $deviceId);
    }

    public function verifyHmac(
        string $deviceId,
        string $employeeId,
        string $systemId,
        string $timestamp,
        string $nonce,
        string $hmac,
    ): bool {
        return $this->tokenValidator->verify($deviceId, $employeeId, $systemId, $timestamp, $nonce, $hmac);
    }
}
