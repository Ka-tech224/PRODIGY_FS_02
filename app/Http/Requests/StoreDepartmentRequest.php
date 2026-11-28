<?php

namespace App\Http\Requests;

use App\Models\Department;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDepartmentRequest extends FormRequest
{
    /**
     * Only authenticated users may create departments.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Normalise input before validation runs.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->input('name'))
                ? trim($this->input('name'))
                : $this->input('name'),

            // Codes are stored in capitals, so "eng" and "ENG" are the same code.
            'code' => is_string($this->input('code'))
                ? strtoupper(trim($this->input('code')))
                : $this->input('code'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique(Department::class, 'name')],
            'code' => ['required', 'string', 'max:20', Rule::unique(Department::class, 'code')],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a department name.',
            'name.string' => 'The department name must be text.',
            'name.max' => 'The department name may not be longer than 100 characters.',
            'name.unique' => 'A department with this name already exists.',

            'code.required' => 'Please enter a department code.',
            'code.string' => 'The department code must be text.',
            'code.max' => 'The department code may not be longer than 20 characters.',
            'code.unique' => 'This department code is already in use. Choose a different one.',

            'description.string' => 'The description must be text.',
            'description.max' => 'The description may not be longer than 1000 characters.',
        ];
    }
}