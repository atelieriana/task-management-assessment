<?php

namespace App\Http\Requests\Task;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'task-id' => ['required', 'integer', 'exists:tasks,id'],
            'task' => ['required', 'string'],
        ];
    }

    public function messages()
    {
        return [
            '*.required' => ':attribute field is required.',
            '*.string' => ':attribute field must be string.',
            '*.integer' => ':attribute field must be integer.',
            '*.exist' => ':attribute must use existing project.',
        ];
    }

    public function attributes()
    {
        return [
            'task-id' => 'Task ID',
            'task' => 'Task',
        ];
    }
}

