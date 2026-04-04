<?php

namespace Src\AccessControl\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\Credential\Domain\DeviceRepository;

class DeviceController
{
    public function __construct(private readonly DeviceRepository $devices) {}

    public function index(): JsonResponse
    {
        return response()->json($this->devices->all());
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'device_id'      => 'required|string|max:100',
            'employee_badge' => 'required|string|max:20',
        ]);

        $this->devices->register(
            $request->input('device_id'),
            $request->input('employee_badge'),
        );

        return response()->json(['registered' => true], 201);
    }

    public function destroy(string $deviceId): JsonResponse
    {
        $this->devices->revoke($deviceId);
        return response()->json(['revoked' => true]);
    }
}
