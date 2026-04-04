<?php

namespace Src\Identity\Domain;

final class Employee
{
    public function __construct(
        public readonly string $badge,
        public readonly string $name,
        public readonly ?string $photoUrl,
        public readonly EmployeeCategory $category,
    ) {}
}
