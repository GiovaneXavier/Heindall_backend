<?php

namespace Src\AccessControl\Domain\Ports;

use Src\Identity\Domain\Employee;

interface IdentityPort
{
    public function findEmployee(string $badge): ?Employee;
    public function isBlocked(string $badge): bool;
}
