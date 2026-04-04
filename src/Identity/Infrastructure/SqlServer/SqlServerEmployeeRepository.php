<?php

namespace Src\Identity\Infrastructure\SqlServer;

use Illuminate\Support\Facades\DB;
use Src\Identity\Domain\BadgeCode;
use Src\Identity\Domain\Employee;
use Src\Identity\Domain\EmployeeCategory;
use Src\Identity\Domain\EmployeeRepository;

final class SqlServerEmployeeRepository implements EmployeeRepository
{
    private string $table;
    private string $idColumn;
    private string $nameColumn;
    private string $photoColumn;

    public function __construct()
    {
        $cfg = config('access.employee');
        $this->table       = $cfg['table'];
        $this->idColumn    = $cfg['id_column'];
        $this->nameColumn  = $cfg['name_column'];
        $this->photoColumn = $cfg['photo_column'];
    }

    public function findByBadge(string $badge): ?Employee
    {
        $row = DB::table($this->table)
            ->where($this->idColumn, $badge)
            ->first([$this->idColumn, $this->nameColumn, $this->photoColumn]);

        if (!$row) {
            return null;
        }

        $row = (array) $row;

        try {
            $badgeCode = BadgeCode::parse($badge);
            $category  = $badgeCode->category;
        } catch (\InvalidArgumentException) {
            $category = EmployeeCategory::CORP;
        }

        return new Employee(
            badge:    $badge,
            name:     $row[$this->nameColumn] ?? '',
            photoUrl: $row[$this->photoColumn] ?? null,
            category: $category,
        );
    }
}
