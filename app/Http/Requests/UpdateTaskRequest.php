<?php

namespace App\Http\Requests;

class UpdateTaskRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:pending,in_progress,completed'],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
        ];
    }
}
