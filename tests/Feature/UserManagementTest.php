<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected away from user management', function () {
    $this->get(route('users.index'))->assertRedirect(route('login'));
});

test('regular users cannot access user management', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('users.index'))->assertForbidden();
    $this->actingAs($user)->get(route('users.create'))->assertForbidden();
});

test('ops users cannot access user management', function () {
    $ops = User::factory()->create(['role' => User::ROLE_OPS]);

    $this->actingAs($ops)->get(route('users.index'))->assertForbidden();
});

test('admins can see the user list', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $other = User::factory()->create(['name' => 'jane-doe', 'role' => User::ROLE_OPS]);

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee('User Management')
        ->assertSee('jane-doe')
        ->assertSee('Admin')
        ->assertSee('Ops');
});

test('admins can create a user with a role', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'new-ops',
            'email' => 'new-ops@example.com',
            'role' => User::ROLE_OPS,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('users.index'));

    $created = User::where('email', 'new-ops@example.com')->firstOrFail();

    expect((int) $created->role)->toBe(User::ROLE_OPS);
});

test('creating a user requires a unique email and matching password', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    User::factory()->create(['email' => 'taken@example.com']);

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'dupe',
            'email' => 'taken@example.com',
            'role' => User::ROLE_USER,
            'password' => 'password123',
            'password_confirmation' => 'different',
        ])
        ->assertSessionHasErrors(['email', 'password']);
});

test('admins can update another user role', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->actingAs($admin)
        ->patch(route('users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'role' => User::ROLE_ADMIN,
        ])
        ->assertRedirect(route('users.index'));

    expect((int) $user->fresh()->role)->toBe(User::ROLE_ADMIN);
});

test('admins cannot remove their own administrator role', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)
        ->from(route('users.edit', $admin))
        ->patch(route('users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => User::ROLE_USER,
        ])
        ->assertSessionHasErrors('role');

    expect((int) $admin->fresh()->role)->toBe(User::ROLE_ADMIN);
});

test('admins cannot delete their own account', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)
        ->from(route('users.index'))
        ->delete(route('users.destroy', $admin))
        ->assertSessionHasErrors('user');

    expect(User::find($admin->id))->not->toBeNull();
});

test('admins can delete other users', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $user = User::factory()->create();

    $this->actingAs($admin)
        ->delete(route('users.destroy', $user))
        ->assertRedirect(route('users.index'));

    expect(User::find($user->id))->toBeNull();
});
