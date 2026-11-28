<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    private const PER_PAGE = 10;

    /**
     * List employees with search, filters and pagination.
     */
    public function index(Request $request): View
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        // Anything that is not an allowed value is silently ignored.
        $status = $this->allowedOrNull($request->query('status'), StoreEmployeeRequest::STATUSES);
        $type = $this->allowedOrNull($request->query('type'), StoreEmployeeRequest::EMPLOYMENT_TYPES);

        // "none" means employees without a department; a number means that department.
        $departmentInput = $request->query('department');
        $unassigned = $departmentInput === 'none';
        $departmentId = (is_string($departmentInput) && ctype_digit($departmentInput))
            ? (int) $departmentInput
            : null;

        $employees = Employee::query()
            ->with('department:id,name,code') // one extra query for all departments, no N+1
            ->when($search !== '', function ($query) use ($search) {
                // Escape LIKE wildcards so "%" and "_" are searched literally.
                // "!" is the escape character because it behaves the same on MariaDB and SQLite.
                $term = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search).'%';

                $query->where(function ($query) use ($term) {
                    foreach (['employee_code', 'first_name', 'last_name', 'email', 'job_title'] as $column) {
                        $query->orWhereRaw("{$column} like ? escape '!'", [$term]);
                    }
                });
            })
            ->when($departmentId !== null, fn ($query) => $query->where('department_id', $departmentId))
            ->when($unassigned, fn ($query) => $query->whereNull('department_id'))
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->when($type !== null, fn ($query) => $query->where('employment_type', $type))
            ->latest()          // newest created first
            ->latest('id')      // stable order when timestamps tie
            ->paginate(self::PER_PAGE)
            ->withQueryString(); // keeps q, department, status and type in the page links

        return view('employees.index', [
            'employees' => $employees,
            'departments' => $this->departments(),
            'employmentTypes' => StoreEmployeeRequest::EMPLOYMENT_TYPES,
            'statuses' => StoreEmployeeRequest::STATUSES,
            'search' => $search,
            'filters' => [
                'department' => $unassigned ? 'none' : $departmentId,
                'status' => $status,
                'type' => $type,
            ],
            'hasActiveFilters' => $search !== '' || $unassigned || $departmentId !== null
                || $status !== null || $type !== null,
        ]);
    }

    public function create(): View
    {
        return view('employees.create', [
            'departments' => $this->departments(),
            'employmentTypes' => StoreEmployeeRequest::EMPLOYMENT_TYPES,
            'statuses' => StoreEmployeeRequest::STATUSES,
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $employee = Employee::create($request->validated());

        return redirect()
            ->route('employees.show', $employee)
            ->with('status', "Employee “{$this->fullName($employee)}” was created successfully.");
    }

    public function show(Employee $employee): View
    {
        $employee->load('department:id,name,code');

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', [
            'employee' => $employee,
            'departments' => $this->departments(),
            'employmentTypes' => StoreEmployeeRequest::EMPLOYMENT_TYPES,
            'statuses' => StoreEmployeeRequest::STATUSES,
        ]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validated());

        return redirect()
            ->route('employees.show', $employee)
            ->with('status', "Employee “{$this->fullName($employee)}” was updated successfully.");
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $name = $this->fullName($employee);

        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('status', "Employee “{$name}” was deleted.");
    }

    /**
     * Departments for dropdowns, alphabetical. Only the columns the views need.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Department>
     */
    private function departments()
    {
        return Department::query()->orderBy('name')->get(['id', 'name', 'code']);
    }

    /**
     * Return the value only if it is one of the allowed strings, otherwise null.
     *
     * @param  list<string>  $allowed
     */
    private function allowedOrNull(mixed $value, array $allowed): ?string
    {
        return is_string($value) && in_array($value, $allowed, true) ? $value : null;
    }

    private function fullName(Employee $employee): string
    {
        return trim("{$employee->first_name} {$employee->last_name}");
    }
}