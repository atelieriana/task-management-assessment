<?php

namespace App\Http\Requests\Project;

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
            'project-id' => ['required', 'integer'],
            'project-name' => ['required', 'string'],
        ];
    }

    public function messages()
    {
        return [
            '*.required' => 'The :attribute field is required.',
            '*.integer' => 'The :attribute must be an integer.',
            '*.string' => 'The :attribute must be an string.',
        ];
    }

    public function attributes()
    {
        return [
            'project-id' => 'Project ID',
            'project-name' => 'Project Name',
        ];
    }
}
