<?php

namespace App\Http\Requests;

class RefreshTokenRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'refresh_token' => ['required', 'string'],
        ];
    }
}
