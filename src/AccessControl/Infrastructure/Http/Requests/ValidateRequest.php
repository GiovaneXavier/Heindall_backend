<?php

namespace Src\AccessControl\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'device_id'   => 'required|string|max:100',
            'employee_id' => 'required|string|max:20',
            'system_id'   => 'required|string|max:50',
            'timestamp'   => 'required|numeric',
            'nonce'       => 'required|string|max:20',
            'hmac'        => 'required|string',
        ];
    }
}
