<?php

namespace Src\Credential\Infrastructure\Eloquent;

use Src\Credential\Domain\NonceRepository;

final class EloquentNonceRepository implements NonceRepository
{
    public function exists(string $nonce, string $deviceId): bool
    {
        return NonceLogModel::where('nonce', $nonce)
            ->where('device_id', $deviceId)
            ->exists();
    }

    public function store(string $nonce, string $deviceId): void
    {
        NonceLogModel::create([
            'nonce'     => $nonce,
            'device_id' => $deviceId,
            'used_at'   => now(),
        ]);
    }

    public function purgeExpired(): void
    {
        NonceLogModel::where('used_at', '<', now()->subHours(24))->delete();
    }
}
