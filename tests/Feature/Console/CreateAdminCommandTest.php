<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('creates an administrator with a hashed password', function () {
    $this->artisan('admin:create')
        ->expectsQuestion('Administrator name', 'Jane Admin')
        ->expectsQuestion('Email address', 'Jane@Example.com')
        ->expectsQuestion('Password', 'Str0ng!Passw0rd')
        ->expectsQuestion('Confirm password', 'Str0ng!Passw0rd')
        ->assertSuccessful();

    $user = User::where('email', 'jane@example.com')->firstOrFail();

    expect($user->password)
        ->not->toBe('Str0ng!Passw0rd')
        ->and(Hash::check('Str0ng!Passw0rd', $user->password))
        ->toBeTrue();
});

it('refuses a duplicate email', function () {
    User::factory()->create([
        'email' => 'jane@example.com',
    ]);

    $this->artisan('admin:create')
        ->expectsQuestion('Administrator name', 'Jane Two')
        ->expectsQuestion('Email address', 'jane@example.com')
        ->expectsQuestion('Password', 'Str0ng!Passw0rd')
        ->expectsQuestion('Confirm password', 'Str0ng!Passw0rd')
        ->assertFailed();

    expect(User::where('email', 'jane@example.com')->count())
        ->toBe(1);
});

it('refuses an invalid email address', function () {
    $this->artisan('admin:create')
        ->expectsQuestion('Administrator name', 'Jane Admin')
        ->expectsQuestion('Email address', 'not-an-email')
        ->expectsQuestion('Password', 'Str0ng!Passw0rd')
        ->expectsQuestion('Confirm password', 'Str0ng!Passw0rd')
        ->assertFailed();

    expect(User::count())->toBe(0);
});

it('refuses a weak password even when the confirmation matches', function () {
    $this->artisan('admin:create')
        ->expectsQuestion('Administrator name', 'Jane Admin')
        ->expectsQuestion('Email address', 'jane@example.com')
        ->expectsQuestion('Password', 'weak')
        ->expectsQuestion('Confirm password', 'weak')
        ->assertFailed();

    $this->assertDatabaseMissing('users', [
        'email' => 'jane@example.com',
    ]);
});

it('refuses a strong password when the confirmation does not match', function () {
    $this->artisan('admin:create')
        ->expectsQuestion('Administrator name', 'Jane Admin')
        ->expectsQuestion('Email address', 'jane@example.com')
        ->expectsQuestion('Password', 'Str0ng!Passw0rd')
        ->expectsQuestion('Confirm password', 'Different!Passw0rd9')
        ->assertFailed();

    $this->assertDatabaseMissing('users', [
        'email' => 'jane@example.com',
    ]);
});
