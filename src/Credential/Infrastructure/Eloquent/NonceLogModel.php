<?php

namespace Src\Credential\Infrastructure\Eloquent;

use Illuminate\Database\Eloquent\Model;

class NonceLogModel extends Model
{
    public $timestamps = false;

    protected function getTable(): string
    {
        return config('access.schema') . '.nonce_log';
    }

    protected $fillable = ['nonce', 'device_id', 'used_at'];
}
