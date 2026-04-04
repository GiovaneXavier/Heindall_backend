<?php

namespace Src\AuditLog\Infrastructure\Eloquent;

use Src\AuditLog\Domain\AccessEvent;
use Src\AuditLog\Domain\AccessEventRepository;

final class EloquentAccessEventRepository implements AccessEventRepository
{
    public function storeBatch(array $events): int
    {
        $inserted = 0;

        foreach ($events as $e) {
            // Deduplicação por external_id + reader_device_id
            $exists = AccessEventModel::where('external_id', $e['id'] ?? null)
                ->where('reader_device_id', $e['reader_device_id'] ?? '')
                ->exists();

            if (!$exists) {
                AccessEventModel::create([
                    'external_id'      => $e['id'] ?? null,
                    'reader_device_id' => $e['reader_device_id'],
                    'employee_badge'   => $e['employee_badge'] ?? null,
                    'employee_name'    => $e['employee_name'] ?? null,
                    'channel'          => $e['channel'],
                    'result'           => $e['result'],
                    'denial_reason'    => $e['denial_reason'] ?? null,
                    'occurred_at'      => $e['occurred_at'],
                ]);
                $inserted++;
            }
        }

        return $inserted;
    }

    public function list(int $page, int $perPage): array
    {
        return AccessEventModel::orderByDesc('occurred_at')
            ->paginate($perPage, ['*'], 'page', $page)
            ->toArray();
    }
}
