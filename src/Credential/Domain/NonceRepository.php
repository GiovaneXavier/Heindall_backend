<?php

namespace Src\Credential\Domain;

interface NonceRepository
{
    public function exists(string $nonce, string $deviceId): bool;
    public function store(string $nonce, string $deviceId): void;
    public function purgeExpired(): void;
}
