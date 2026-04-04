<?php

namespace Src\AuditLog\Infrastructure\Eloquent;

use Illuminate\Database\Eloquent\Model;

class AccessEventModel extends Model
{
    public $timestamps = false;

    protected function getTable(): string
    {
        return config('access.schema') . '.access_events';
    }

    protected $fillable = [
        'external_id', 'reader_device_id', 'employee_badge', 'employee_name',
        'channel', 'result', 'denial_reason', 'occurred_at',
    ];
}
