<?php

namespace App\Http\Requests\Project;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest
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
            'project-name' => ['required', 'string'],
        ];
    }

    public function messages()
    {
        return [
            '*.required' => 'The :attribute field is required.',
        ];
    }

    public function attributes()
    {
        return [
            'project-name' => 'Project name',
        ];
    }
}
