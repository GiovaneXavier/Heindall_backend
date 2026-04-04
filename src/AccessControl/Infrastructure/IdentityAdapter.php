<?php

namespace Src\AccessControl\Infrastructure;

use Illuminate\Support\Facades\DB;
use Src\AccessControl\Domain\Ports\IdentityPort;
use Src\Identity\Domain\Employee;
use Src\Identity\Domain\EmployeeRepository;

final class IdentityAdapter implements IdentityPort
{
    public function __construct(private readonly EmployeeRepository $employees) {}

    public function findEmployee(string $badge): ?Employee
    {
        return $this->employees->findByBadge($badge);
    }

    public function isBlocked(string $badge): bool
    {
        $schema = config('access.schema');

        $override = DB::table("{$schema}.employee_override")
            ->where('employee_badge', $badge)
            ->first(['is_blocked']);

        return $override && (bool) $override->is_blocked;
    }
}
