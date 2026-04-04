<?php

namespace Src\AuditLog\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\AuditLog\Domain\AccessEventRepository;

class AuditLogController
{
    public function __construct(private readonly AccessEventRepository $repository) {}

    public function index(Request $request): JsonResponse
    {
        $page    = (int) $request->query('page', 1);
        $perPage = (int) $request->query('per_page', 50);

        $perPage = min(max($perPage, 1), 200);

        return response()->json($this->repository->list($page, $perPage));
    }
}
