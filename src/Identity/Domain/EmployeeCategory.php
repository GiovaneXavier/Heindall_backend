<?php

namespace Src\Identity\Domain;

enum EmployeeCategory: string
{
    case CORP  = 'CORP';
    case PART  = 'PART';
    case TRIAL = 'TRIAL';

    public static function fromBadge(string $badge): self
    {
        $prefix = strtoupper(explode('.', $badge)[0] ?? '');
        return self::from($prefix);
    }
}
