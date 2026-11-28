<?php

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create();
});

/**
 * No EmployeeFactory is assumed, so employees are created explicitly.
 * The helper name is unique so it cannot clash with helpers in other test files.
 */
function makeDepartmentEmployee(?Department $department, array $overrides = []): Employee
{
    static $counter = 0;
    $counter++;

    return Employee::create(array_merge([
        'employee_code' => sprintf('EMP-%04d', $counter),
        'first_name' => 'Test',
        'last_name' => "Person{$counter}",
        'email' => "person{$counter}@example.com",
        'department_id' => $department?->id,
        'job_title' => 'Developer',
        'employment_type' => 'full-time',
        'hire_date' => '2026-01-15',
        'salary' => 50000,
        'status' => 'active',
    ], $overrides));
}

it('blocks guests from every department route', function () {
    $department = Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    $this->get('/departments')->assertRedirect('/login');
    $this->get('/departments/create')->assertRedirect('/login');
    $this->post('/departments', ['name' => 'Hack', 'code' => 'HCK'])->assertRedirect('/login');
    $this->get("/departments/{$department->id}")->assertRedirect('/login');
    $this->get("/departments/{$department->id}/edit")->assertRedirect('/login');
    $this->put("/departments/{$department->id}", ['name' => 'Hacked', 'code' => 'HCK'])->assertRedirect('/login');
    $this->delete("/departments/{$department->id}")->assertRedirect('/login');

    $this->assertDatabaseHas('departments', ['id' => $department->id, 'name' => 'Engineering']);
    $this->assertDatabaseMissing('departments', ['code' => 'HCK']);
});

it('lets an administrator view the department list with employee counts', function () {
    $engineering = Department::create(['name' => 'Engineering', 'code' => 'ENG']);
    Department::create(['name' => 'Marketing', 'code' => 'MKT']);
    makeDepartmentEmployee($engineering);
    makeDepartmentEmployee($engineering);

    $this->actingAs($this->admin)
        ->get('/departments')
        ->assertOk()
        ->assertSee('Engineering')
        ->assertSee('Marketing')
        ->assertViewHas('departments', fn ($departments) => $departments
            ->firstWhere('code', 'ENG')->employees_count === 2);
});

it('shows an empty state when there are no departments', function () {
    $this->actingAs($this->admin)
        ->get('/departments')
        ->assertOk()
        ->assertSee('No departments yet');
});

it('shows the create form', function () {
    $this->actingAs($this->admin)
        ->get('/departments/create')
        ->assertOk()
        ->assertSee('New department');
});

it('creates a department', function () {
    $response = $this->actingAs($this->admin)->post('/departments', [
        'name' => 'Engineering',
        'code' => 'ENG',
        'description' => 'Builds the product.',
    ]);

    $department = Department::where('code', 'ENG')->firstOrFail();

    $response->assertRedirect(route('departments.show', $department))
        ->assertSessionHas('status');

    expect($department->name)->toBe('Engineering')
        ->and($department->description)->toBe('Builds the product.');
});

it('trims the name and stores the code in capitals', function () {
    $this->actingAs($this->admin)->post('/departments', [
        'name' => '  Finance  ',
        'code' => ' fin ',
    ])->assertSessionHasNoErrors();

    $this->assertDatabaseHas('departments', ['name' => 'Finance', 'code' => 'FIN']);
});

it('requires a name and a code', function () {
    $this->actingAs($this->admin)
        ->post('/departments', [])
        ->assertSessionHasErrors(['name', 'code']);

    expect(Department::count())->toBe(0);
});

it('rejects values that are too long', function () {
    $this->actingAs($this->admin)
        ->post('/departments', [
            'name' => str_repeat('a', 101),
            'code' => str_repeat('B', 21),
        ])
        ->assertSessionHasErrors(['name', 'code']);
});

it('rejects a duplicate department code', function () {
    Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    $this->actingAs($this->admin)
        ->post('/departments', ['name' => 'Another Name', 'code' => 'eng'])
        ->assertSessionHasErrors('code');

    expect(Department::count())->toBe(1);
});

it('rejects a duplicate department name', function () {
    Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    $this->actingAs($this->admin)
        ->post('/departments', ['name' => 'Engineering', 'code' => 'ENG2'])
        ->assertSessionHasErrors('name');
});

it('shows department details and its employees', function () {
    $department = Department::create(['name' => 'Engineering', 'code' => 'ENG', 'description' => 'Builds the product.']);
    makeDepartmentEmployee($department, ['first_name' => 'Ada', 'last_name' => 'Lovelace']);
    makeDepartmentEmployee(null, ['first_name' => 'Unassigned', 'last_name' => 'Person']);

    $this->actingAs($this->admin)
        ->get("/departments/{$department->id}")
        ->assertOk()
        ->assertSee('Engineering')
        ->assertSee('Builds the product.')
        ->assertSee('Ada Lovelace')
        ->assertDontSee('Unassigned Person');
});

it('paginates the employees on the department page', function () {
    $department = Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    foreach (range(1, 12) as $ignored) {
        makeDepartmentEmployee($department);
    }

    $this->actingAs($this->admin)
        ->get("/departments/{$department->id}")
        ->assertOk()
        ->assertViewHas('employees', fn ($employees) => $employees->count() === 10 && $employees->total() === 12);
});

it('returns 404 for a department that does not exist', function () {
    $this->actingAs($this->admin)->get('/departments/999')->assertNotFound();
});

it('shows the edit form with the current values', function () {
    $department = Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    $this->actingAs($this->admin)
        ->get("/departments/{$department->id}/edit")
        ->assertOk()
        ->assertSee('Edit department')
        ->assertSee('Engineering');
});

it('updates a department', function () {
    $department = Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    $this->actingAs($this->admin)
        ->put("/departments/{$department->id}", [
            'name' => 'Platform Engineering',
            'code' => 'PLT',
            'description' => 'Updated text.',
        ])
        ->assertRedirect(route('departments.show', $department))
        ->assertSessionHas('status');

    expect($department->fresh())
        ->name->toBe('Platform Engineering')
        ->code->toBe('PLT')
        ->description->toBe('Updated text.');
});

it('ignores the current department in the unique checks on update', function () {
    $department = Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    // Same name and code as itself: allowed.
    $this->actingAs($this->admin)
        ->put("/departments/{$department->id}", [
            'name' => 'Engineering',
            'code' => 'ENG',
            'description' => 'Only the description changed.',
        ])
        ->assertSessionHasNoErrors();

    expect($department->fresh()->description)->toBe('Only the description changed.');
});

it('rejects an update that uses another department\'s code or name', function () {
    Department::create(['name' => 'Marketing', 'code' => 'MKT']);
    $department = Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    $this->actingAs($this->admin)
        ->put("/departments/{$department->id}", ['name' => 'Marketing', 'code' => 'MKT'])
        ->assertSessionHasErrors(['name', 'code']);

    expect($department->fresh())->name->toBe('Engineering')->code->toBe('ENG');
});

it('deletes a department', function () {
    $department = Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    $this->actingAs($this->admin)
        ->delete("/departments/{$department->id}")
        ->assertRedirect(route('departments.index'))
        ->assertSessionHas('status');

    $this->assertDatabaseMissing('departments', ['id' => $department->id]);
});

it('keeps employees and sets their department to null when a department is deleted', function () {
    $department = Department::create(['name' => 'Engineering', 'code' => 'ENG']);
    $first = makeDepartmentEmployee($department);
    $second = makeDepartmentEmployee($department);

    $this->actingAs($this->admin)->delete("/departments/{$department->id}");

    $this->assertDatabaseHas('employees', ['id' => $first->id, 'department_id' => null]);
    $this->assertDatabaseHas('employees', ['id' => $second->id, 'department_id' => null]);
    expect(Employee::count())->toBe(2);
});

it('searches by department name or code', function () {
    Department::create(['name' => 'Engineering', 'code' => 'ENG']);
    Department::create(['name' => 'Marketing', 'code' => 'MKT']);
    Department::create(['name' => 'Finance', 'code' => 'FIN']);

    // By name (partial, case-insensitive for ASCII)
    $this->actingAs($this->admin)
        ->get('/departments?q=Engine')
        ->assertOk()
        ->assertSee('Engineering')
        ->assertDontSee('Marketing')
        ->assertDontSee('Finance');

    // By code
    $this->actingAs($this->admin)
        ->get('/departments?q=MKT')
        ->assertOk()
        ->assertSee('Marketing')
        ->assertDontSee('Engineering');
});

it('shows a no-results state when the search matches nothing', function () {
    Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    $this->actingAs($this->admin)
        ->get('/departments?q=zzz')
        ->assertOk()
        ->assertSee('No departments found');
});

it('treats percent and underscore in the search as literal characters', function () {
    Department::create(['name' => 'Engineering', 'code' => 'ENG']);

    $this->actingAs($this->admin)
        ->get('/departments?q=%25')
        ->assertOk()
        ->assertViewHas('departments', fn ($departments) => $departments->total() === 0);
});

it('paginates the department list and keeps the search term in the links', function () {
    foreach (range(1, 12) as $number) {
        Department::create([
            'name' => sprintf('Department %02d', $number),
            'code' => sprintf('D%02d', $number),
        ]);
    }

    $this->actingAs($this->admin)
        ->get('/departments')
        ->assertOk()
        ->assertSee('Department 01')
        ->assertDontSee('Department 11')
        ->assertViewHas('departments', fn ($departments) => $departments->count() === 10 && $departments->total() === 12);

    $this->actingAs($this->admin)
        ->get('/departments?page=2')
        ->assertOk()
        ->assertSee('Department 11')
        ->assertSee('Department 12')
        ->assertDontSee('Department 01');

    $this->actingAs($this->admin)
        ->get('/departments?q=Department&page=2')
        ->assertViewHas('departments', fn ($departments) => str_contains($departments->url(1), 'q=Department'));
});

it('escapes user-provided department content', function () {
    $department = Department::create([
        'name' => '<script>alert("x")</script>',
        'code' => 'XSS',
        'description' => '<b>bold</b>',
    ]);

    $this->actingAs($this->admin)
        ->get('/departments')
        ->assertDontSee('<script>alert("x")</script>', false)
        ->assertSee('&lt;script&gt;', false);

    $this->actingAs($this->admin)
        ->get("/departments/{$department->id}")
        ->assertDontSee('<b>bold</b>', false)
        ->assertSee('&lt;b&gt;bold&lt;/b&gt;', false);
});

it('links to department management from the dashboard', function () {
    $this->actingAs($this->admin)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Department management')
        ->assertSee(route('departments.index'))
        ->assertSee('Employee management')
        ->assertSee(route('employees.index'));
});