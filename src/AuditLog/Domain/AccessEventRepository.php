<?php

namespace Src\AuditLog\Domain;

interface AccessEventRepository
{
    public function storeBatch(array $events): int;
    public function list(int $page, int $perPage): array;
}
