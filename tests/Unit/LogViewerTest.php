<?php

use App\Services\LogViewer;

test('it parses log entries newest first and keeps stack traces', function () {
    $path = tempnam(sys_get_temp_dir(), 'apsos-log-');

    file_put_contents($path, implode("\n", [
        '[2026-12-13 10:00:00] local.ERROR: Boom happened',
        '[stacktrace]',
        '#0 {main}',
        '[2026-12-13 10:01:00] local.WARNING: Watch out',
        '[2026-12-13 10:02:00] local.INFO: All good',
    ]));

    $logs = new LogViewer($path);

    expect($logs->exists())->toBeTrue();

    $all = $logs->all();

    expect($all)->toHaveCount(3)
        ->and($all[0]['level'])->toBe('info')
        ->and($all[2]['message'])->toBe('Boom happened')
        ->and($all[2]['detail'])->toContain('#0 {main}');

    unlink($path);
});

test('it filters entries by level', function () {
    $path = tempnam(sys_get_temp_dir(), 'apsos-log-');

    file_put_contents($path, implode("\n", [
        '[2026-12-13 10:00:00] local.ERROR: Boom happened',
        '[2026-12-13 10:01:00] local.WARNING: Watch out',
        '[2026-12-13 10:02:00] local.INFO: All good',
    ]));

    $logs = new LogViewer($path);

    $errors = $logs->entries('error');
    $warnings = $logs->entries('warning');

    expect($errors)->toHaveCount(1)
        ->and($errors[0]['message'])->toBe('Boom happened')
        ->and($warnings)->toHaveCount(1)
        ->and($warnings[0]['message'])->toBe('Watch out');

    $summary = $logs->summary();

    expect($summary['error'])->toBe(1)
        ->and($summary['warning'])->toBe(1)
        ->and($summary['total'])->toBe(3)
        ->and($summary['latest'])->toHaveCount(2);

    unlink($path);
});

test('it returns empty results when the log file is missing', function () {
    $logs = new LogViewer(sys_get_temp_dir().'/definitely-missing-apsos.log');

    expect($logs->exists())->toBeFalse()
        ->and($logs->all())->toBe([])
        ->and($logs->entries())->toBe([])
        ->and($logs->summary()['total'])->toBe(0);
});

test('it counts only the requested day per level', function () {
    $path = tempnam(sys_get_temp_dir(), 'apsos-log-');
    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    file_put_contents($path, implode("\n", [
        "[{$today} 00:00:01] local.ERROR: first today",
        "[{$today} 00:00:02] local.ERROR: second today",
        "[{$today} 00:00:03] local.WARNING: a warning",
        "[{$today} 00:00:04] local.INFO: just info",
        "[{$yesterday} 23:59:59] local.ERROR: yesterday",
    ]));

    $counts = (new LogViewer($path))->todayCounts();

    expect($counts['error'])->toBe(2)
        ->and($counts['warning'])->toBe(1)
        ->and($counts['info'])->toBe(1)
        ->and($counts['critical'])->toBe(0);

    unlink($path);
});
