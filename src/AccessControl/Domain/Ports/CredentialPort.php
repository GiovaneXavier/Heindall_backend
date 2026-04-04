<?php

namespace Src\AccessControl\Domain\Ports;

interface CredentialPort
{
    public function isDeviceWhitelisted(string $deviceId): bool;
    public function isNonceReplay(string $nonce, string $deviceId): bool;
    public function storeNonce(string $nonce, string $deviceId): void;
    public function verifyHmac(
        string $deviceId,
        string $employeeId,
        string $systemId,
        string $timestamp,
        string $nonce,
        string $hmac,
    ): bool;
}
