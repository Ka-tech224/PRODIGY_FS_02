<?php

namespace App\Http\Requests;

use App\Models\Department;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->input('name'))
                ? trim($this->input('name'))
                : $this->input('name'),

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
        /** @var Department $department */
        $department = $this->route('department');

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique(Department::class, 'name')->ignore($department),
            ],
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique(Department::class, 'code')->ignore($department),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a department name.',
            'name.max' => 'The department name may not be longer than 100 characters.',
            'name.unique' => 'Another department already uses this name.',
            'code.required' => 'Please enter a department code.',
            'code.max' => 'The department code may not be longer than 20 characters.',
            'code.unique' => 'Another department already uses this code. Choose a different one.',
            'description.max' => 'The description may not be longer than 1000 characters.',
        ];
    }
}
