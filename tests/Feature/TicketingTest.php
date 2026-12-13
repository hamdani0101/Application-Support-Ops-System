<?php

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login', function () {
    $this->get(route('tickets.index'))->assertRedirect(route('login'));
});

test('a user can report a problem', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('tickets.store'), [
        'title' => 'Printer is down',
        'description' => 'The office printer is not responding.',
        'priority' => Ticket::PRIORITY_HIGH,
    ]);

    $ticket = Ticket::firstOrFail();

    $response->assertRedirect(route('tickets.show', $ticket));

    expect($ticket->title)->toBe('Printer is down')
        ->and($ticket->status)->toBe(Ticket::STATUS_OPEN)
        ->and($ticket->priority)->toBe(Ticket::PRIORITY_HIGH)
        ->and($ticket->created_by)->toBe($user->id);
});

test('regular users only see their own tickets', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $otherTicket = Ticket::factory()->for($other, 'creator')->create(['title' => 'Not mine']);

    $this->actingAs($owner)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertDontSee('Not mine');

    $this->actingAs($owner)
        ->get(route('tickets.show', $otherTicket))
        ->assertForbidden();
});

test('ops can see every ticket', function () {
    $ops = User::factory()->create(['role' => User::ROLE_OPS]);
    $ticket = Ticket::factory()->create(['title' => 'Visible to ops']);

    $this->actingAs($ops)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Visible to ops');
});

test('ops can change status and assign a ticket', function () {
    $ops = User::factory()->create(['role' => User::ROLE_OPS]);
    $ticket = Ticket::factory()->create();

    $this->actingAs($ops)
        ->patch(route('tickets.status', $ticket), ['status' => Ticket::STATUS_PROGRESS])
        ->assertRedirect();

    expect($ticket->fresh()->status)->toBe(Ticket::STATUS_PROGRESS);

    $this->actingAs($ops)
        ->patch(route('tickets.assign', $ticket), ['assigned_to' => $ops->id])
        ->assertRedirect();

    expect($ticket->fresh()->assigned_to)->toBe($ops->id);
});

test('regular users cannot change a ticket', function () {
    $user = User::factory()->create();
    $ticket = Ticket::factory()->for($user, 'creator')->create();

    $this->actingAs($user)
        ->patch(route('tickets.status', $ticket), ['status' => Ticket::STATUS_RESOLVED])
        ->assertForbidden();

    $this->actingAs($user)
        ->patch(route('tickets.assign', $ticket), ['assigned_to' => $user->id])
        ->assertForbidden();
});

test('a new account can register and is logged in', function () {
    $response = $this->post(route('register'), [
        'name' => 'newuser',
        'email' => 'newuser@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
    expect(User::where('name', 'newuser')->exists())->toBeTrue();
});

test('a user can log in with their username', function () {
    $user = User::factory()->create(['name' => 'agent']);

    $this->post(route('login'), [
        'account' => 'agent',
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('ticket pages render for their owner', function () {
    $user = User::factory()->create();
    $ticket = Ticket::factory()->for($user, 'creator')->create(['title' => 'Broken monitor']);

    $this->actingAs($user)
        ->get(route('tickets.create'))
        ->assertOk()
        ->assertSee('Report a Problem');

    $this->actingAs($user)
        ->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Broken monitor');
});

test('ops ticket detail renders the management controls', function () {
    $ops = User::factory()->create(['role' => User::ROLE_OPS]);
    $ticket = Ticket::factory()->create();

    $this->actingAs($ops)
        ->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Update Status')
        ->assertSee('Assign Ticket');
});
