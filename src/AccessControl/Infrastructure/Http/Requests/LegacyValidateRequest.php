<?php

namespace Src\AccessControl\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LegacyValidateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'prefix' => 'required|string|in:CORP,PART,TRIAL',
            'code'   => 'required|string|max:20',
        ];
    }
}
