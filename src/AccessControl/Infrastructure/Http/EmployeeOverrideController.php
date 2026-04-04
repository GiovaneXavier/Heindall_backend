<?php

namespace Src\AccessControl\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeOverrideController
{
    private function table(): string
    {
        return config('access.schema') . '.employee_override';
    }

    public function revoke(Request $request, string $badge): JsonResponse
    {
        $data = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        DB::table($this->table())->updateOrInsert(
            ['employee_badge' => strtoupper($badge)],
            [
                'is_blocked'     => true,
                'blocked_at'     => now(),
                'blocked_reason' => $data['reason'] ?? null,
            ]
        );

        return response()->json(['blocked' => true]);
    }

    public function restore(string $badge): JsonResponse
    {
        DB::table($this->table())
            ->where('employee_badge', strtoupper($badge))
            ->update(['is_blocked' => false]);

        return response()->json(['unblocked' => true]);
    }
}
