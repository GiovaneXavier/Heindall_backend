<?php

namespace Src\Credential\Infrastructure\Eloquent;

use Src\Credential\Domain\DeviceRepository;

final class EloquentDeviceRepository implements DeviceRepository
{
    public function isWhitelisted(string $deviceId): bool
    {
        return DeviceModel::where('device_id', $deviceId)
            ->where('is_active', true)
            ->exists();
    }

    public function register(string $deviceId, string $employeeBadge): void
    {
        DeviceModel::updateOrCreate(
            ['device_id' => $deviceId],
            ['employee_badge' => $employeeBadge, 'is_active' => true, 'registered_at' => now()]
        );
    }

    public function revoke(string $deviceId): void
    {
        DeviceModel::where('device_id', $deviceId)->update(['is_active' => false]);
    }

    public function all(): array
    {
        return DeviceModel::all()->toArray();
    }
}
