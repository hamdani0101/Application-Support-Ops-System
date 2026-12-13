<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->logPath = tempnam(sys_get_temp_dir(), 'apsos-status-log-');
    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    file_put_contents($this->logPath, implode("\n", [
        "[{$today} 00:00:01] local.ERROR: first error today",
        "[{$today} 00:00:02] local.ERROR: second error today",
        "[{$today} 00:00:03] local.WARNING: a warning today",
        "[{$yesterday} 23:59:59] local.ERROR: yesterday error",
    ]));

    config([
        'logging.channels.single.path' => $this->logPath,
        'services.status.api_url' => null,
    ]);
});

afterEach(function () {
    if (isset($this->logPath) && is_file($this->logPath)) {
        unlink($this->logPath);
    }
});

test('guests are redirected away from the status page', function () {
    $this->get(route('status.index'))->assertRedirect(route('login'));
});

test('regular users cannot open the status page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('status.index'))
        ->assertForbidden();
});

test('ops can see the system status dashboard', function () {
    $ops = User::factory()->create(['role' => User::ROLE_OPS]);

    $this->actingAs($ops)
        ->get(route('status.index'))
        ->assertOk()
        ->assertSee('System Status')
        ->assertSee('API')
        ->assertSee('Database')
        ->assertSee('Errors Today')
        ->assertSee('All systems operational')
        ->assertSee('Application is responding (no external API configured)')
        ->assertSee('Connection established')
        ->assertSee('<span class="status-metric status-metric-bad">2</span>', false)
        ->assertSee('Error 2')
        ->assertSee('Warning 1');
});
