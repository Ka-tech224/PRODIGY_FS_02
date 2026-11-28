<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Validation\Rule;

/**
 * Same normalisation, authorisation, shared rules and messages as
 * StoreEmployeeRequest. Only the two unique rules differ: they ignore
 * the employee currently being edited.
 */
class UpdateEmployeeRequest extends StoreEmployeeRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        // Route model binding normally gives an Employee; a raw ID is handled too.
        $employee = $this->route('employee');
        $ignoreId = $employee instanceof Employee ? $employee->getKey() : $employee;

        return array_merge($this->sharedRules(), [
            'employee_code' => [
                'required', 'string', 'max:30',
                Rule::unique(Employee::class, 'employee_code')->ignore($ignoreId),
            ],
            'email' => [
                'required', 'string', 'email:rfc', 'max:255',
                Rule::unique(Employee::class, 'email')->ignore($ignoreId),
            ],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'employee_code.unique' => 'Another employee already uses this employee code.',
            'email.unique' => 'Another employee already uses this email address.',
        ]);
    }
}