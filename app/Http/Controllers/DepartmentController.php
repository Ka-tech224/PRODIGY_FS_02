<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * List departments (paginated) with employee counts and optional search.
     */
    public function index(Request $request): View
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $departments = Department::query()
            ->withCount('employees') // one extra query for all counts, no N+1
            ->when($search !== '', function ($query) use ($search) {
                // Escape LIKE wildcards so a search for "%" or "_" is treated literally.
                // "!" is the escape character because it works on both MariaDB and SQLite.
                $term = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search).'%';

                $query->where(function ($query) use ($term) {
                    $query->whereRaw("name like ? escape '!'", [$term])
                        ->orWhereRaw("code like ? escape '!'", [$term]);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('departments.index', compact('departments', 'search'));
    }

    public function create(): View
    {
        return view('departments.create');
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $department = Department::create($request->validated());

        return redirect()
            ->route('departments.show', $department)
            ->with('status', "Department “{$department->name}” was created successfully.");
    }

    public function show(Department $department): View
    {
        // Paginate the employees with a single query instead of loading them all.
        $employees = $department->employees()
            ->select(['id', 'department_id', 'employee_code', 'first_name', 'last_name', 'email', 'job_title', 'status'])
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10);

        return view('departments.show', compact('department', 'employees'));
    }

    public function edit(Department $department): View
    {
        return view('departments.edit', compact('department'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update($request->validated());

        return redirect()
            ->route('departments.show', $department)
            ->with('status', "Department “{$department->name}” was updated successfully.");
    }

    public function destroy(Department $department): RedirectResponse
    {
        $name = $department->name;

        // The employees.department_id foreign key uses nullOnDelete(), so the database
        // keeps every employee and sets their department_id to NULL.
        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('status', "Department “{$name}” was deleted. Its employees were kept and are now unassigned.");
    }
}