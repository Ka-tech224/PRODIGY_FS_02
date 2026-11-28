<?php

namespace App\Http\Requests;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    /** Allowed values, matching the enum columns. The controller reuses these. */
    public const EMPLOYMENT_TYPES = ['full-time', 'part-time', 'contract'];

    public const STATUSES = ['active', 'inactive', 'terminated'];

    /** decimal(12,2) can hold at most 9,999,999,999.99. */
    protected const MAX_SALARY = '9999999999.99';

    /**
     * Only authenticated users may create employees.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Trim every text input and normalise code and email before validation.
     */
    protected function prepareForValidation(): void
    {
        $data = [];

        foreach ([
            'employee_code', 'first_name', 'last_name', 'email', 'phone', 'job_title',
            'employment_type', 'hire_date', 'salary', 'status', 'address',
        ] as $field) {
            $value = $this->input($field);

            if (is_string($value)) {
                $value = trim($value);

                // Optional fields: whitespace-only input counts as "not provided".
                if ($value === '' && in_array($field, ['phone', 'address'], true)) {
                    $value = null;
                }

                $data[$field] = $value;
            }
        }

        if (isset($data['employee_code'])) {
            $data['employee_code'] = Str::upper($data['employee_code']);
        }

        if (isset($data['email'])) {
            $data['email'] = Str::lower($data['email']);
        }

        $this->merge($data);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return array_merge($this->sharedRules(), [
            'employee_code' => ['required', 'string', 'max:30', Rule::unique(Employee::class, 'employee_code')],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique(Employee::class, 'email')],
        ]);
    }

    /**
     * Rules that are identical for creating and updating.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function sharedRules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'department_id' => ['nullable', 'integer', Rule::exists(Department::class, 'id')],
            'job_title' => ['required', 'string', 'max:100'],
            'employment_type' => ['required', 'string', Rule::in(self::EMPLOYMENT_TYPES)],
            'hire_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:1900-01-01'],
            'salary' => ['required', 'numeric', 'min:0', 'max:'.self::MAX_SALARY, 'decimal:0,2'],
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
            'address' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'employee_code.required' => 'Please enter an employee code.',
            'employee_code.max' => 'The employee code may not be longer than 30 characters.',
            'employee_code.unique' => 'This employee code is already in use. Choose a different one.',

            'first_name.required' => 'Please enter the first name.',
            'first_name.max' => 'The first name may not be longer than 100 characters.',
            'last_name.required' => 'Please enter the last name.',
            'last_name.max' => 'The last name may not be longer than 100 characters.',

            'email.required' => 'Please enter an email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'The email address may not be longer than 255 characters.',
            'email.unique' => 'An employee with this email address already exists.',

            'phone.max' => 'The phone number may not be longer than 30 characters.',

            'department_id.integer' => 'Please choose a valid department.',
            'department_id.exists' => 'The selected department no longer exists. Please choose another.',

            'job_title.required' => 'Please enter a job title.',
            'job_title.max' => 'The job title may not be longer than 100 characters.',

            'employment_type.required' => 'Please choose an employment type.',
            'employment_type.in' => 'Employment type must be full-time, part-time or contract.',

            'hire_date.required' => 'Please enter the hire date.',
            'hire_date.date_format' => 'The hire date must be a valid date in the format YYYY-MM-DD.',
            'hire_date.after_or_equal' => 'The hire date cannot be earlier than 1 January 1900.',

            'salary.required' => 'Please enter a salary.',
            'salary.numeric' => 'The salary must be a number.',
            'salary.min' => 'The salary cannot be negative.',
            'salary.max' => 'The salary is too large. The maximum is 9,999,999,999.99.',
            'salary.decimal' => 'The salary may have at most 2 decimal places.',

            'status.required' => 'Please choose a status.',
            'status.in' => 'Status must be active, inactive or terminated.',

            'address.max' => 'The address may not be longer than 2000 characters.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'employee_code' => 'employee code',
            'first_name' => 'first name',
            'last_name' => 'last name',
            'department_id' => 'department',
            'job_title' => 'job title',
            'employment_type' => 'employment type',
            'hire_date' => 'hire date',
        ];
    }
}