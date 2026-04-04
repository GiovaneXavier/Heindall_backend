<?php

namespace Src\Credential\Infrastructure\Eloquent;

use Illuminate\Database\Eloquent\Model;

class DeviceModel extends Model
{
    public $timestamps = false;

    protected function getTable(): string
    {
        return config('access.schema') . '.access_devices';
    }

    protected $fillable = ['device_id', 'employee_badge', 'is_active', 'registered_at'];
}
