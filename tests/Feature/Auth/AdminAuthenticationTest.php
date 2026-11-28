<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

const ADMIN_PASSWORD = 'Str0ng!Passw0rd';

function makeAdmin(array $attributes = []): User
{
    // The User model's hashed cast automatically hashes the password.
    return User::factory()->create(array_merge([
        'password' => ADMIN_PASSWORD,
    ], $attributes));
}

it('shows the login page to guests', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Administrator sign in');
});

it('logs in an administrator with valid credentials', function () {
    $admin = makeAdmin();

    $this->post('/login', [
        'email' => $admin->email,
        'password' => ADMIN_PASSWORD,
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($admin);
});

it('normalises the email before authenticating', function () {
    $admin = makeAdmin([
        'email' => 'boss@example.com',
    ]);

    $this->post('/login', [
        'email' => '  BOSS@Example.com ',
        'password' => ADMIN_PASSWORD,
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($admin);
});

it('rejects a wrong password with a generic message', function () {
    $admin = makeAdmin();

    $this->post('/login', [
        'email' => $admin->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors([
        'email' => 'These credentials do not match our records.',
    ]);

    $this->assertGuest();
});

it('gives the same error for an unknown email', function () {
    $this->post('/login', [
        'email' => 'nobody@example.com',
        'password' => 'whatever1!',
    ])->assertSessionHasErrors([
        'email' => 'These credentials do not match our records.',
    ]);

    $this->assertGuest();
});

it('validates required login fields', function () {
    $this->post('/login', [])
        ->assertSessionHasErrors(['email', 'password']);
});

it('regenerates the session id after login', function () {
    $admin = makeAdmin();

    $this->startSession();
    $before = session()->getId();

    $this->post('/login', [
        'email' => $admin->email,
        'password' => ADMIN_PASSWORD,
    ]);

    expect(session()->getId())->not->toBe($before);
});

it('sets a remember cookie when remember me is selected', function () {
    $admin = makeAdmin();

    $recaller = Auth::guard('web')->getRecallerName();

    $this->post('/login', [
        'email' => $admin->email,
        'password' => ADMIN_PASSWORD,
        'remember' => '1',
    ])->assertCookie($recaller);

    expect($admin->fresh()->remember_token)->not->toBeNull();
});

it('does not set a remember cookie by default', function () {
    $admin = makeAdmin([
        'remember_token' => null,
    ]);

    $this->post('/login', [
        'email' => $admin->email,
        'password' => ADMIN_PASSWORD,
    ])->assertCookieMissing(
        Auth::guard('web')->getRecallerName()
    );

    expect($admin->fresh()->remember_token)->toBeNull();
});

it('logs out, invalidates the session and regenerates the csrf token', function () {
    $admin = makeAdmin();

    $this->startSession();
    $this->actingAs($admin);

    session()->put('secret', 'value');

    $idBefore = session()->getId();
    $tokenBefore = csrf_token();

    $this->post('/logout')
        ->assertRedirect('/login')
        ->assertSessionHas(
            'status',
            'You have been signed out successfully.'
        );

    $this->assertGuest();

    expect(session()->has('secret'))->toBeFalse()
        ->and(session()->getId())->not->toBe($idBefore)
        ->and(csrf_token())->not->toBe($tokenBefore);
});

it('requires authentication to log out', function () {
    $this->post('/logout')
        ->assertRedirect('/login');
});

it('redirects guests away from the dashboard', function () {
    $this->get('/dashboard')
        ->assertRedirect('/login');
});

it('lets an administrator open the dashboard', function () {
    $admin = makeAdmin([
        'name' => 'Jane Admin',
    ]);

    $this->actingAs($admin)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Jane')
        ->assertSee('Log out');
});

it('redirects signed-in administrators away from the login page', function () {
    $this->actingAs(makeAdmin())
        ->get('/login')
        ->assertRedirect('/dashboard');
});

it('redirects guests from the home page to the login page', function () {
    $this->followingRedirects()
        ->get('/')
        ->assertOk()
        ->assertSee('Administrator sign in');
});

it('redirects authenticated administrators from the home page to the dashboard', function () {
    $this->actingAs(makeAdmin())
        ->get('/')
        ->assertRedirect('/dashboard');
});

it('has no public registration route', function () {
    expect(Route::has('register'))->toBeFalse();

    $this->get('/register')
        ->assertNotFound();

    $this->post('/register', [
        'name' => 'Intruder',
        'email' => 'intruder@example.com',
        'password' => ADMIN_PASSWORD,
        'password_confirmation' => ADMIN_PASSWORD,
    ])->assertNotFound();

    $this->assertDatabaseMissing('users', [
        'email' => 'intruder@example.com',
    ]);
});

it('locks out login after repeated failed attempts', function () {
    $admin = makeAdmin();

    foreach (range(1, 5) as $attempt) {
        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ]);
    }

    // Even the correct password is refused while locked out.
    $this->post('/login', [
        'email' => $admin->email,
        'password' => ADMIN_PASSWORD,
    ])->assertSessionHasErrors('email');

    expect(session('errors')->first('email'))
        ->toContain('Too many sign-in attempts');

    $this->assertGuest();
});
