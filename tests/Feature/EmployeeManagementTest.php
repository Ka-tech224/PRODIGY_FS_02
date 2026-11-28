<?php

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create();
});

/*
|--------------------------------------------------------------------------
| Helpers (names are unique so they cannot clash with other test files)
|--------------------------------------------------------------------------
| No EmployeeFactory or DepartmentFactory is assumed, so records are
| created explicitly.
*/

function createStaffMember(array $overrides = []): Employee
{
    static $counter = 0;
    $counter++;

    return Employee::create(array_merge([
        'employee_code' => sprintf('STF-%04d', $counter),
        'first_name' => 'Staff',
        'last_name' => "Member{$counter}",
        'email' => "staff.member{$counter}@example.com",
        'phone' => null,
        'department_id' => null,
        'job_title' => 'Developer',
        'employment_type' => 'full-time',
        'hire_date' => '2026-01-15',
        'salary' => 50000,
        'status' => 'active',
        'address' => null,
    ], $overrides));
}

function createStaffDepartment(string $name, string $code): Department
{
    return Department::create(['name' => $name, 'code' => $code]);
}

/** A valid request body for store/update. Each call gets a unique code and email. */
function staffPayload(array $overrides = []): array
{
    static $counter = 0;
    $counter++;

    return array_merge([
        'employee_code' => sprintf('NEW-%04d', $counter),
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => "new.hire{$counter}@example.com",
        'phone' => '+251 911 000 000',
        'department_id' => null,
        'job_title' => 'Software Engineer',
        'employment_type' => 'full-time',
        'hire_date' => '2026-03-01',
        'salary' => '55000.50',
        'status' => 'active',
        'address' => '12 Bole Road, Addis Ababa',
    ], $overrides);
}

/** Employee codes shown on the index page, sorted for easy comparison. */
function listedStaffCodes(TestResponse $response): array
{
    $codes = $response->assertOk()->viewData('employees')->pluck('employee_code')->all();
    sort($codes);

    return $codes;
}

/*
|--------------------------------------------------------------------------
| 1. Guests
|--------------------------------------------------------------------------
*/

it('redirects guests from every employee route', function () {
    $employee = createStaffMember();

    $this->get('/employees')->assertRedirect('/login');
    $this->get('/employees/create')->assertRedirect('/login');
    $this->post('/employees', staffPayload(['employee_code' => 'HACK-1']))->assertRedirect('/login');
    $this->get("/employees/{$employee->id}")->assertRedirect('/login');
    $this->get("/employees/{$employee->id}/edit")->assertRedirect('/login');
    $this->put("/employees/{$employee->id}", staffPayload(['first_name' => 'Hacked']))->assertRedirect('/login');
    $this->delete("/employees/{$employee->id}")->assertRedirect('/login');

    $this->assertDatabaseHas('employees', ['id' => $employee->id, 'first_name' => 'Staff']);
    $this->assertDatabaseMissing('employees', ['employee_code' => 'HACK-1']);
});

/*
|--------------------------------------------------------------------------
| 2-3. Index and empty state
|--------------------------------------------------------------------------
*/

it('lets an administrator view the employee list', function () {
    $department = createStaffDepartment('Engineering', 'ENG');
    createStaffMember(['first_name' => 'Ada', 'last_name' => 'Lovelace', 'department_id' => $department->id]);
    createStaffMember(['first_name' => 'Grace', 'last_name' => 'Hopper']);

    $response = $this->actingAs($this->admin)
        ->get('/employees')
        ->assertOk()
        ->assertSee('Ada Lovelace')
        ->assertSee('Grace Hopper');

    // The department is eager-loaded, not lazy-loaded row by row.
    expect($response->viewData('employees')->every(fn ($e) => $e->relationLoaded('department')))->toBeTrue();
});

it('shows an empty state when there are no employees', function () {
    $this->actingAs($this->admin)
        ->get('/employees')
        ->assertOk()
        ->assertSee('No employees yet')
        ->assertSee(route('employees.create'));
});

it('shows a no-results state when filters match nothing', function () {
    createStaffMember();

    $this->actingAs($this->admin)
        ->get('/employees?q=zzzznomatch')
        ->assertOk()
        ->assertSee('No employees found')
        ->assertSee('Clear filters');
});

it('orders the list by newest record first', function () {
    $older = createStaffMember();
    $newer = createStaffMember();

    $ids = $this->actingAs($this->admin)->get('/employees')->viewData('employees')->pluck('id')->all();

    expect($ids)->toBe([$newer->id, $older->id]);
});

/*
|--------------------------------------------------------------------------
| 4. Create and store
|--------------------------------------------------------------------------
*/

it('shows the create form', function () {
    createStaffDepartment('Engineering', 'ENG');

    $this->actingAs($this->admin)
        ->get('/employees/create')
        ->assertOk()
        ->assertSee('New employee')
        ->assertSee('Engineering');
});

it('creates an employee with valid data', function () {
    $department = createStaffDepartment('Engineering', 'ENG');
    $payload = staffPayload([
        'employee_code' => 'EMP-1001',
        'email' => 'jane.doe@example.com',
        'department_id' => $department->id,
    ]);

    $response = $this->actingAs($this->admin)->post('/employees', $payload);

    $employee = Employee::where('employee_code', 'EMP-1001')->firstOrFail();

    $response->assertRedirect(route('employees.show', $employee))
        ->assertSessionHas('status')
        ->assertSessionHasNoErrors();

    expect($employee->first_name)->toBe('Jane');
    expect($employee->last_name)->toBe('Doe');
    expect($employee->email)->toBe('jane.doe@example.com');
    expect($employee->phone)->toBe('+251 911 000 000');
    expect($employee->department_id)->toBe($department->id);
    expect($employee->job_title)->toBe('Software Engineer');
    expect($employee->employment_type)->toBe('full-time');
    expect($employee->status)->toBe('active');
    expect($employee->address)->toBe('12 Bole Road, Addis Ababa');
    expect($employee->hire_date->format('Y-m-d'))->toBe('2026-03-01');
    expect($employee->salary)->toBe('55000.50');
});

it('normalises the employee code, email and whitespace before saving', function () {
    $this->actingAs($this->admin)->post('/employees', staffPayload([
        'employee_code' => '  emp-2002  ',
        'email' => '  Mixed.Case@Example.COM ',
        'first_name' => '  Jane  ',
        'job_title' => '  Analyst ',
    ]))->assertSessionHasNoErrors();

    $this->assertDatabaseHas('employees', [
        'employee_code' => 'EMP-2002',
        'email' => 'mixed.case@example.com',
        'first_name' => 'Jane',
        'job_title' => 'Analyst',
    ]);
});

it('accepts every allowed employment type and status', function () {
    foreach (['full-time', 'part-time', 'contract'] as $type) {
        foreach (['active', 'inactive', 'terminated'] as $status) {
            $this->actingAs($this->admin)
                ->post('/employees', staffPayload(['employment_type' => $type, 'status' => $status]))
                ->assertSessionHasNoErrors();
        }
    }

    expect(Employee::count())->toBe(9);
});

it('accepts the lowest and highest allowed salary', function () {
    $this->actingAs($this->admin)
        ->post('/employees', staffPayload(['employee_code' => 'SAL-MIN', 'salary' => '0']))
        ->assertSessionHasNoErrors();

    $this->actingAs($this->admin)
        ->post('/employees', staffPayload(['employee_code' => 'SAL-MAX', 'salary' => '9999999999.99']))
        ->assertSessionHasNoErrors();

    expect(Employee::count())->toBe(2);
});

/*
|--------------------------------------------------------------------------
| 5-6. Validation
|--------------------------------------------------------------------------
*/

it('requires the mandatory fields', function () {
    $this->actingAs($this->admin)
        ->post('/employees', [])
        ->assertSessionHasErrors([
            'employee_code', 'first_name', 'last_name', 'email',
            'job_title', 'employment_type', 'hire_date', 'salary', 'status',
        ]);

    // The optional fields must NOT have errors. (assertSessionHasNoErrors() with no
    // arguments would fail here, because the required fields do have errors.)
    $errors = session('errors');

    expect($errors->has('department_id'))->toBeFalse();
    expect($errors->has('phone'))->toBeFalse();
    expect($errors->has('address'))->toBeFalse();
    expect(Employee::count())->toBe(0);
});

it('rejects invalid values', function (string $field, string $value) {
    $this->actingAs($this->admin)
        ->post('/employees', staffPayload([$field => $value]))
        ->assertSessionHasErrors($field);

    expect(Employee::count())->toBe(0);
})->with([
    'malformed email' => ['email', 'not-an-email'],
    'email without domain' => ['email', 'jane@'],
    'unknown employment type' => ['employment_type', 'freelance'],
    'unknown status' => ['status', 'retired'],
    'text instead of a date' => ['hire_date', 'not-a-date'],
    'impossible date' => ['hire_date', '2026-02-30'],
    'wrong date format' => ['hire_date', '15/01/2026'],
    'date before 1900' => ['hire_date', '1899-12-31'],
    'text salary' => ['salary', 'abc'],
    'negative salary' => ['salary', '-1'],
    'salary above column limit' => ['salary', '10000000000'],
    'three decimal places' => ['salary', '100.123'],
    'department that does not exist' => ['department_id', '9999'],
    'non-numeric department' => ['department_id', 'abc'],
    'employee code over 30 characters' => ['employee_code', 'ABCDEFGHIJKLMNOPQRSTUVWXYZ-12345'],
    'first name over 100 characters' => ['first_name', str_repeat('a', 101)],
    'last name over 100 characters' => ['last_name', str_repeat('a', 101)],
    'job title over 100 characters' => ['job_title', str_repeat('a', 101)],
    'phone over 30 characters' => ['phone', str_repeat('1', 31)],
]);

/*
|--------------------------------------------------------------------------
| 7. Duplicates on create
|--------------------------------------------------------------------------
*/

it('rejects a duplicate employee code', function () {
    createStaffMember(['employee_code' => 'EMP-0001']);

    $this->actingAs($this->admin)
        ->post('/employees', staffPayload(['employee_code' => 'EMP-0001']))
        ->assertSessionHasErrors('employee_code');

    expect(Employee::count())->toBe(1);
});

it('treats employee codes case-insensitively when checking for duplicates', function () {
    createStaffMember(['employee_code' => 'EMP-0001']);

    $this->actingAs($this->admin)
        ->post('/employees', staffPayload(['employee_code' => 'emp-0001']))
        ->assertSessionHasErrors('employee_code');
});

it('rejects a duplicate email', function () {
    createStaffMember(['email' => 'taken@example.com']);

    $this->actingAs($this->admin)
        ->post('/employees', staffPayload(['email' => 'taken@example.com']))
        ->assertSessionHasErrors('email');

    expect(Employee::count())->toBe(1);
});

it('treats emails case-insensitively when checking for duplicates', function () {
    createStaffMember(['email' => 'taken@example.com']);

    $this->actingAs($this->admin)
        ->post('/employees', staffPayload(['email' => 'TAKEN@Example.com']))
        ->assertSessionHasErrors('email');
});

/*
|--------------------------------------------------------------------------
| 8. Optional department and nullable fields
|--------------------------------------------------------------------------
*/

it('creates an employee without a department, phone or address', function () {
    $this->actingAs($this->admin)->post('/employees', staffPayload([
        'employee_code' => 'OPT-0001',
        'department_id' => '',
        'phone' => '',
        'address' => '   ',
    ]))->assertSessionHasNoErrors();

    $employee = Employee::where('employee_code', 'OPT-0001')->firstOrFail();

    expect($employee->department_id)->toBeNull();
    expect($employee->phone)->toBeNull();
    expect($employee->address)->toBeNull();
});

it('creates an employee when the optional keys are missing entirely', function () {
    $payload = staffPayload(['employee_code' => 'OPT-0002']);
    unset($payload['department_id'], $payload['phone'], $payload['address']);

    $this->actingAs($this->admin)->post('/employees', $payload)->assertSessionHasNoErrors();

    $this->assertDatabaseHas('employees', ['employee_code' => 'OPT-0002', 'department_id' => null]);
});

/*
|--------------------------------------------------------------------------
| 9. Show
|--------------------------------------------------------------------------
*/

it('shows the employee details with their department', function () {
    $department = createStaffDepartment('Engineering', 'ENG');
    $employee = createStaffMember([
        'employee_code' => 'EMP-7001',
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+251 900 111 222',
        'department_id' => $department->id,
        'job_title' => 'Mathematician',
        'employment_type' => 'contract',
        'status' => 'inactive',
        'salary' => 55000,
        'address' => '1 Analytical Way',
    ]);

    $this->actingAs($this->admin)
        ->get("/employees/{$employee->id}")
        ->assertOk()
        ->assertSee('Ada Lovelace')
        ->assertSee('EMP-7001')
        ->assertSee('ada@example.com')
        ->assertSee('+251 900 111 222')
        ->assertSee('Engineering')
        ->assertSee(route('departments.show', $department))
        ->assertSee('Mathematician')
        ->assertSee('contract')
        ->assertSee('inactive')
        ->assertSee('55,000.00')
        ->assertSee('1 Analytical Way')
        ->assertSee(route('employees.edit', $employee))
        ->assertSee(route('employees.index'));
});

it('shows "No department" for an unassigned employee', function () {
    $employee = createStaffMember();

    $this->actingAs($this->admin)
        ->get("/employees/{$employee->id}")
        ->assertOk()
        ->assertSee('No department');
});

it('returns 404 for an employee that does not exist', function () {
    $this->actingAs($this->admin)->get('/employees/999')->assertNotFound();
    $this->actingAs($this->admin)->get('/employees/999/edit')->assertNotFound();
    $this->actingAs($this->admin)->put('/employees/999', staffPayload())->assertNotFound();
    $this->actingAs($this->admin)->delete('/employees/999')->assertNotFound();
});

/*
|--------------------------------------------------------------------------
| 10-13. Edit and update
|--------------------------------------------------------------------------
*/

it('shows the edit form with the current values', function () {
    $department = createStaffDepartment('Engineering', 'ENG');
    $employee = createStaffMember([
        'employee_code' => 'EMP-8001',
        'email' => 'edit.me@example.com',
        'department_id' => $department->id,
    ]);

    $response = $this->actingAs($this->admin)
        ->get("/employees/{$employee->id}/edit")
        ->assertOk()
        ->assertSee('Edit employee')
        ->assertSee('EMP-8001')
        ->assertSee('edit.me@example.com')
        ->assertSee('Engineering');

    expect($response->viewData('employee')->is($employee))->toBeTrue();
});

it('updates an employee', function () {
    $department = createStaffDepartment('Engineering', 'ENG');
    $employee = createStaffMember();

    $this->actingAs($this->admin)
        ->put("/employees/{$employee->id}", staffPayload([
            'employee_code' => 'UPD-0001',
            'first_name' => 'Updated',
            'last_name' => 'Person',
            'email' => 'updated@example.com',
            'department_id' => $department->id,
            'job_title' => 'Lead Engineer',
            'employment_type' => 'part-time',
            'status' => 'inactive',
            'salary' => '72000.00',
            'hire_date' => '2025-06-30',
        ]))
        ->assertRedirect(route('employees.show', $employee))
        ->assertSessionHas('status')
        ->assertSessionHasNoErrors();

    $updated = $employee->fresh();

    expect($updated->employee_code)->toBe('UPD-0001');
    expect($updated->first_name)->toBe('Updated');
    expect($updated->last_name)->toBe('Person');
    expect($updated->email)->toBe('updated@example.com');
    expect($updated->department_id)->toBe($department->id);
    expect($updated->job_title)->toBe('Lead Engineer');
    expect($updated->employment_type)->toBe('part-time');
    expect($updated->status)->toBe('inactive');
    expect($updated->salary)->toBe('72000.00');
    expect($updated->hire_date->format('Y-m-d'))->toBe('2025-06-30');
});

it('can remove the department and clear optional fields on update', function () {
    $department = createStaffDepartment('Engineering', 'ENG');
    $employee = createStaffMember([
        'department_id' => $department->id,
        'phone' => '123456',
        'address' => 'Somewhere',
    ]);

    $this->actingAs($this->admin)
        ->put("/employees/{$employee->id}", staffPayload([
            'employee_code' => $employee->employee_code,
            'email' => $employee->email,
            'department_id' => '',
            'phone' => '',
            'address' => '',
        ]))
        ->assertSessionHasNoErrors();

    $updated = $employee->fresh();

    expect($updated->department_id)->toBeNull();
    expect($updated->phone)->toBeNull();
    expect($updated->address)->toBeNull();
});

it('ignores the current employee in the unique checks on update', function () {
    $employee = createStaffMember(['employee_code' => 'EMP-0001', 'email' => 'same@example.com']);

    $this->actingAs($this->admin)
        ->put("/employees/{$employee->id}", staffPayload([
            'employee_code' => 'EMP-0001',
            'email' => 'same@example.com',
            'job_title' => 'Only the title changed',
        ]))
        ->assertSessionHasNoErrors();

    expect($employee->fresh()->job_title)->toBe('Only the title changed');
});

it("rejects an update that uses another employee's code or email", function () {
    createStaffMember(['employee_code' => 'EMP-0001', 'email' => 'first@example.com']);
    $second = createStaffMember(['employee_code' => 'EMP-0002', 'email' => 'second@example.com']);

    $this->actingAs($this->admin)
        ->put("/employees/{$second->id}", staffPayload([
            'employee_code' => 'EMP-0001',
            'email' => 'first@example.com',
        ]))
        ->assertSessionHasErrors(['employee_code', 'email']);

    $unchanged = $second->fresh();

    expect($unchanged->employee_code)->toBe('EMP-0002');
    expect($unchanged->email)->toBe('second@example.com');
});

it('applies the same validation rules on update', function () {
    $employee = createStaffMember();

    $this->actingAs($this->admin)
        ->put("/employees/{$employee->id}", staffPayload([
            'email' => 'nope',
            'status' => 'retired',
            'salary' => '-5',
        ]))
        ->assertSessionHasErrors(['email', 'status', 'salary']);
});

/*
|--------------------------------------------------------------------------
| 14. Delete
|--------------------------------------------------------------------------
*/

it('deletes an employee', function () {
    $employee = createStaffMember();
    $other = createStaffMember();

    $this->actingAs($this->admin)
        ->delete("/employees/{$employee->id}")
        ->assertRedirect(route('employees.index'))
        ->assertSessionHas('status');

    $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    $this->assertDatabaseHas('employees', ['id' => $other->id]);
});

it("does not delete the employee's department when deleting an employee", function () {
    $department = createStaffDepartment('Engineering', 'ENG');
    $employee = createStaffMember(['department_id' => $department->id]);

    $this->actingAs($this->admin)->delete("/employees/{$employee->id}");

    $this->assertDatabaseHas('departments', ['id' => $department->id]);
});

/*
|--------------------------------------------------------------------------
| 15. Search
|--------------------------------------------------------------------------
*/

it('searches by code, first name, last name, email and job title', function (string $term, string $expectedCode) {
    createStaffMember([
        'employee_code' => 'ENG-001', 'first_name' => 'Ada', 'last_name' => 'Lovelace',
        'email' => 'ada@analytical.test', 'job_title' => 'Mathematician',
    ]);
    createStaffMember([
        'employee_code' => 'OPS-002', 'first_name' => 'Grace', 'last_name' => 'Hopper',
        'email' => 'grace@navy.test', 'job_title' => 'Rear Admiral',
    ]);
    createStaffMember([
        'employee_code' => 'RES-003', 'first_name' => 'Alan', 'last_name' => 'Turing',
        'email' => 'alan@bletchley.test', 'job_title' => 'Cryptanalyst',
    ]);

    $response = $this->actingAs($this->admin)->get('/employees?'.http_build_query(['q' => $term]));

    expect(listedStaffCodes($response))->toBe([$expectedCode]);
})->with([
    'employee code' => ['ENG-001', 'ENG-001'],
    'partial employee code' => ['OPS-', 'OPS-002'],
    'first name' => ['Grace', 'OPS-002'],
    'last name' => ['Turing', 'RES-003'],
    'email' => ['bletchley', 'RES-003'],
    'job title' => ['Mathematician', 'ENG-001'],
    'partial job title' => ['Admiral', 'OPS-002'],
    'case-insensitive' => ['lovelace', 'ENG-001'],
    'surrounding whitespace' => ['  Turing  ', 'RES-003'],
]);

it('returns every employee when the search is empty', function () {
    createStaffMember(['employee_code' => 'AAA-001']);
    createStaffMember(['employee_code' => 'BBB-002']);

    expect(listedStaffCodes($this->actingAs($this->admin)->get('/employees?q=')))
        ->toBe(['AAA-001', 'BBB-002']);
});

/*
|--------------------------------------------------------------------------
| 16-17. Filters
|--------------------------------------------------------------------------
*/

it('filters by department', function () {
    $engineering = createStaffDepartment('Engineering', 'ENG');
    $marketing = createStaffDepartment('Marketing', 'MKT');
    createStaffMember(['employee_code' => 'ENG-001', 'department_id' => $engineering->id]);
    createStaffMember(['employee_code' => 'MKT-001', 'department_id' => $marketing->id]);
    createStaffMember(['employee_code' => 'NON-001']);

    expect(listedStaffCodes($this->actingAs($this->admin)->get("/employees?department={$engineering->id}")))
        ->toBe(['ENG-001']);
});

it('filters by employment type', function () {
    createStaffMember(['employee_code' => 'FT-001', 'employment_type' => 'full-time']);
    createStaffMember(['employee_code' => 'PT-001', 'employment_type' => 'part-time']);
    createStaffMember(['employee_code' => 'CT-001', 'employment_type' => 'contract']);

    expect(listedStaffCodes($this->actingAs($this->admin)->get('/employees?type=part-time')))->toBe(['PT-001']);
    expect(listedStaffCodes($this->actingAs($this->admin)->get('/employees?type=contract')))->toBe(['CT-001']);
});

it('filters by status', function () {
    createStaffMember(['employee_code' => 'ACT-001', 'status' => 'active']);
    createStaffMember(['employee_code' => 'INA-001', 'status' => 'inactive']);
    createStaffMember(['employee_code' => 'TER-001', 'status' => 'terminated']);

    expect(listedStaffCodes($this->actingAs($this->admin)->get('/employees?status=inactive')))->toBe(['INA-001']);
    expect(listedStaffCodes($this->actingAs($this->admin)->get('/employees?status=terminated')))->toBe(['TER-001']);
});

it('filters to employees without a department', function () {
    $department = createStaffDepartment('Engineering', 'ENG');
    createStaffMember(['employee_code' => 'ENG-001', 'department_id' => $department->id]);
    createStaffMember(['employee_code' => 'NON-001']);
    createStaffMember(['employee_code' => 'NON-002']);

    expect(listedStaffCodes($this->actingAs($this->admin)->get('/employees?department=none')))
        ->toBe(['NON-001', 'NON-002']);
});

it('combines search with every filter', function () {
    $engineering = createStaffDepartment('Engineering', 'ENG');

    createStaffMember([
        'employee_code' => 'MATCH-1', 'first_name' => 'Target', 'department_id' => $engineering->id,
        'employment_type' => 'contract', 'status' => 'active',
    ]);
    createStaffMember([
        'employee_code' => 'WRONG-STATUS', 'first_name' => 'Target', 'department_id' => $engineering->id,
        'employment_type' => 'contract', 'status' => 'inactive',
    ]);
    createStaffMember([
        'employee_code' => 'WRONG-TYPE', 'first_name' => 'Target', 'department_id' => $engineering->id,
        'employment_type' => 'full-time', 'status' => 'active',
    ]);
    createStaffMember([
        'employee_code' => 'WRONG-NAME', 'first_name' => 'Other', 'department_id' => $engineering->id,
        'employment_type' => 'contract', 'status' => 'active',
    ]);

    $query = http_build_query([
        'q' => 'Target', 'department' => $engineering->id, 'type' => 'contract', 'status' => 'active',
    ]);

    expect(listedStaffCodes($this->actingAs($this->admin)->get("/employees?{$query}")))->toBe(['MATCH-1']);
});

it('ignores invalid filter values instead of failing', function () {
    createStaffMember(['employee_code' => 'AAA-001']);
    createStaffMember(['employee_code' => 'BBB-002']);

    $query = http_build_query(['status' => 'bogus', 'type' => 'bogus', 'department' => 'abc']);

    expect(listedStaffCodes($this->actingAs($this->admin)->get("/employees?{$query}")))
        ->toBe(['AAA-001', 'BBB-002']);
});

it('marks the selected filters in the rendered form', function () {
    $department = createStaffDepartment('Engineering', 'ENG');

    $response = $this->actingAs($this->admin)
        ->get("/employees?department={$department->id}&status=active&type=contract")
        ->assertOk();

    expect($response->viewData('filters'))->toBe([
        'department' => $department->id,
        'status' => 'active',
        'type' => 'contract',
    ]);
    expect($response->viewData('hasActiveFilters'))->toBeTrue();
});

/*
|--------------------------------------------------------------------------
| 18. Pagination
|--------------------------------------------------------------------------
*/

it('paginates the employee list ten per page, newest first', function () {
    foreach (range(1, 12) as $number) {
        createStaffMember(['employee_code' => sprintf('PAG-%02d', $number)]);
    }

    $first = $this->actingAs($this->admin)->get('/employees')->assertOk();

    expect($first->viewData('employees')->count())->toBe(10);
    expect($first->viewData('employees')->total())->toBe(12);
    expect($first->viewData('employees')->first()->employee_code)->toBe('PAG-12');

    $second = $this->actingAs($this->admin)->get('/employees?page=2')->assertOk();

    expect(listedStaffCodes($second))->toBe(['PAG-01', 'PAG-02']);
});

it('keeps the search and filters in the pagination links', function () {
    $department = createStaffDepartment('Engineering', 'ENG');

    foreach (range(1, 12) as $ignored) {
        createStaffMember([
            'department_id' => $department->id,
            'job_title' => 'Paginated Role',
            'employment_type' => 'contract',
        ]);
    }
    createStaffMember(['job_title' => 'Paginated Role', 'status' => 'inactive']);

    $query = http_build_query([
        'q' => 'Paginated', 'department' => $department->id, 'status' => 'active', 'type' => 'contract',
    ]);

    $response = $this->actingAs($this->admin)->get("/employees?{$query}&page=2")->assertOk();
    $employees = $response->viewData('employees');

    expect($employees->total())->toBe(12);
    expect($employees->count())->toBe(2);

    $link = $employees->url(1);

    expect($link)->toContain('q=Paginated');
    expect($link)->toContain("department={$department->id}");
    expect($link)->toContain('status=active');
    expect($link)->toContain('type=contract');
});

/*
|--------------------------------------------------------------------------
| 19. Literal % and _ in search
|--------------------------------------------------------------------------
*/

it('treats percent, underscore and exclamation marks in the search literally', function (string $term, array $expected) {
    createStaffMember(['employee_code' => 'PCT-001', 'job_title' => '100% Remote']);
    createStaffMember(['employee_code' => 'UND-001', 'job_title' => 'Back_end Developer']);
    createStaffMember(['employee_code' => 'BNG-001', 'job_title' => 'Wow! Specialist']);
    createStaffMember(['employee_code' => 'PLN-001', 'job_title' => 'Plain Role']);

    $response = $this->actingAs($this->admin)->get('/employees?'.http_build_query(['q' => $term]));

    expect(listedStaffCodes($response))->toBe($expected);
})->with([
    'percent sign' => ['%', ['PCT-001']],
    'percent in context' => ['100%', ['PCT-001']],
    'underscore' => ['_', ['UND-001']],
    'underscore in context' => ['Back_end', ['UND-001']],
    'exclamation mark' => ['!', ['BNG-001']],
    'underscore is not a single-character wildcard' => ['Back_nd', []],
    'percent is not a match-anything wildcard' => ['%Plain', []],
]);

/*
|--------------------------------------------------------------------------
| 20. Escaping
|--------------------------------------------------------------------------
*/

it('escapes employee content on every page', function () {
    $department = createStaffDepartment('<i>Dept</i>', 'XSS');
    $employee = createStaffMember([
        'first_name' => '<script>alert(1)</script>',
        'last_name' => 'Tester',
        'job_title' => '<b>Boss</b>',
        'department_id' => $department->id,
        'address' => '<img src=x onerror=alert(1)>',
    ]);

    foreach (['/employees', "/employees/{$employee->id}", "/employees/{$employee->id}/edit"] as $url) {
        $this->actingAs($this->admin)
            ->get($url)
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<b>Boss</b>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
});

it('escapes the search term when it is echoed back', function () {
    $this->actingAs($this->admin)
        ->get('/employees?'.http_build_query(['q' => '"><script>alert(2)</script>']))
        ->assertOk()
        ->assertDontSee('<script>alert(2)</script>', false);
});

it('links to employee management from the dashboard', function () {
    $this->actingAs($this->admin)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Employee management')
        ->assertSee(route('employees.index'));
});