<?php

use Illuminate\Support\Facades\Route;
use Src\AccessControl\Infrastructure\Http\DeviceController;
use Src\AccessControl\Infrastructure\Http\EmployeeOverrideController;
use Src\AccessControl\Infrastructure\Http\LegacyValidateController;
use Src\AccessControl\Infrastructure\Http\SystemController;
use Src\AccessControl\Infrastructure\Http\ValidateController;
use Src\AuditLog\Infrastructure\Http\AuditLogController;
use Src\AuditLog\Infrastructure\Http\AuditSyncController;

Route::prefix('v1')->group(function () {

    // Canal Heimdall (NFC/QR)
    Route::post('/validate', ValidateController::class);

    // Canal legado (tablet da segurança)
    Route::post('/legacy-validate', LegacyValidateController::class);

    // Sync de audit log vindo do Heimdall
    Route::post('/audit-sync', AuditSyncController::class);

    // Painel — audit log unificado
    Route::get('/audit-log', [AuditLogController::class, 'index']);

    // Gestão de devices Huginn (whitelist)
    Route::get('/devices', [DeviceController::class, 'index']);
    Route::post('/devices', [DeviceController::class, 'store']);
    Route::delete('/devices/{deviceId}', [DeviceController::class, 'destroy']);

    // Gestão de sistemas (Odin Admin)
    Route::get('/systems', [SystemController::class, 'index']);
    Route::post('/systems', [SystemController::class, 'store']);
    Route::put('/systems/{id}', [SystemController::class, 'update']);
    Route::delete('/systems/{id}', [SystemController::class, 'destroy']);

    // Bloqueio manual de funcionário
    Route::post('/employees/{badge}/revoke', [EmployeeOverrideController::class, 'revoke']);
    Route::delete('/employees/{badge}/revoke', [EmployeeOverrideController::class, 'restore']);
});
