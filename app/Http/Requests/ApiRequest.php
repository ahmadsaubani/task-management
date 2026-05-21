<?php

namespace App\Http\Requests;

use App\Helpers\ResponseHelper;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiRequest extends FormRequest
{
    protected function failedAuthorization()
    {
        throw new HttpResponseException(
            ResponseHelper::error('This action is unauthorized.', [], 403)
        );
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            ResponseHelper::error('Validation failed.', $validator->errors()->toArray(), 422)
        );
    }
}
