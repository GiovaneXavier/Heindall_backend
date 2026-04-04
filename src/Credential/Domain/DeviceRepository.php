<?php

namespace Src\Credential\Domain;

interface DeviceRepository
{
    public function isWhitelisted(string $deviceId): bool;
    public function register(string $deviceId, string $employeeBadge): void;
    public function revoke(string $deviceId): void;
    public function all(): array;
}
