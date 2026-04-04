<?php

namespace Src\Identity\Domain;

interface EmployeeRepository
{
    public function findByBadge(string $badge): ?Employee;
}
