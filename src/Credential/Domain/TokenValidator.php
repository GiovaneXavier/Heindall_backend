<?php

namespace Src\Credential\Domain;

final class TokenValidator
{
    public function __construct(private readonly string $hmacKey) {}

    public function verify(
        string $deviceId,
        string $employeeId,
        string $systemId,
        string $timestamp,
        string $nonce,
        string $expectedHmac,
    ): bool {
        $canonical = implode('|', [$deviceId, $employeeId, $systemId, $timestamp, $nonce]);

        $computed = rtrim(strtr(base64_encode(
            hash_hmac('sha256', $canonical, $this->hmacKey, true)
        ), '+/', '-_'), '=');

        return hash_equals($computed, $expectedHmac);
    }
}
