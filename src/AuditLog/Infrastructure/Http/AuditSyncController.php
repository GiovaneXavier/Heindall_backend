<?php

namespace Src\AuditLog\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\AuditLog\Domain\AccessEventRepository;

class AuditSyncController
{
    public function __construct(private readonly AccessEventRepository $repository) {}

    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'device_id'        => 'required|string|max:100',
            'entries'          => 'required|array|min:1',
            'entries.*.id'     => 'nullable|integer',
            'entries.*.channel'    => 'required|string|in:NFC,QR,LEGACY',
            'entries.*.result'     => 'required|string|in:APPROVED,DENIED',
            'entries.*.occurred_at' => 'required|string',
        ]);

        $deviceId = $request->input('device_id');
        $entries  = $request->input('entries');

        // Injetar reader_device_id em cada entrada
        $entries = array_map(fn($e) => array_merge($e, ['reader_device_id' => $deviceId]), $entries);

        $received = $this->repository->storeBatch($entries);

        return response()->json(['received' => $received]);
    }
}
