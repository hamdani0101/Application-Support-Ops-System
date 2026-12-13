<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->logPath = tempnam(sys_get_temp_dir(), 'apsos-feature-log-');

    file_put_contents($this->logPath, implode("\n", [
        '[2026-12-13 10:00:00] local.ERROR: Boom happened',
        '[2026-12-13 10:01:00] local.WARNING: Watch out',
        '[2026-12-13 10:02:00] local.INFO: All good',
    ]));

    config(['logging.channels.single.path' => $this->logPath]);
});

afterEach(function () {
    if (isset($this->logPath) && is_file($this->logPath)) {
        unlink($this->logPath);
    }
});

test('guests are redirected away from the log viewer', function () {
    $this->get(route('logs.index'))->assertRedirect(route('login'));
});

test('regular users cannot open the log viewer', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('logs.index'))
        ->assertForbidden();
});

test('ops can open the log viewer', function () {
    $ops = User::factory()->create(['role' => User::ROLE_OPS]);

    $this->actingAs($ops)
        ->get(route('logs.index'))
        ->assertOk()
        ->assertSee('Monitoring Log Viewer')
        ->assertSee('Boom happened')
        ->assertSee('Watch out')
        ->assertSee('All good');
});

test('the log viewer filters by level', function () {
    $ops = User::factory()->create(['role' => User::ROLE_OPS]);

    $this->actingAs($ops)
        ->get(route('logs.index', ['level' => 'error']))
        ->assertOk()
        ->assertSee('Boom happened')
        ->assertDontSee('Watch out');
});

test('the ops dashboard shows the monitoring summary', function () {
    $ops = User::factory()->create(['role' => User::ROLE_OPS]);

    $this->actingAs($ops)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('System Monitoring')
        ->assertSee('Boom happened');
});

test('regular users do not see the monitoring summary', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('System Monitoring');
});
