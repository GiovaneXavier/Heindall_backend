<?php

namespace Src\AccessControl\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SystemController
{
    private function table(): string
    {
        return config('access.schema') . '.access_systems';
    }

    public function index(): JsonResponse
    {
        return response()->json(DB::table($this->table())->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id'         => 'required|string|max:50',
            'name'       => 'required|string|max:200',
            'card_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        DB::table($this->table())->insert(array_merge($data, [
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return response()->json(['created' => true], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'name'       => 'sometimes|string|max:200',
            'card_color' => 'sometimes|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active'  => 'sometimes|boolean',
        ]);

        DB::table($this->table())->where('id', $id)->update(array_merge($data, ['updated_at' => now()]));

        return response()->json(['updated' => true]);
    }

    public function destroy(string $id): JsonResponse
    {
        DB::table($this->table())->where('id', $id)->delete();
        return response()->json(['deleted' => true]);
    }
}
