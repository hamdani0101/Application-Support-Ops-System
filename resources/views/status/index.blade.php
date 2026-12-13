@extends('layouts.frontend')

@section('title', 'System Status')

@section('content')
    <div class="row page-heading">
        <div class="col s12 m8">
            <h4>System Status</h4>
            <p class="grey-text">
                Live health checks · last checked {{ $checkedAt->format('Y-m-d H:i:s') }}
            </p>
        </div>
        <div class="col s12 m4 right-align">
            <a href="{{ route('status.index') }}" class="btn-small teal">Refresh</a>
        </div>
    </div>

    <div class="status-banner {{ $allUp ? 'status-banner-up' : 'status-banner-down' }}">
        <span class="status-banner-dot"></span>
        <span>{{ $allUp ? 'All systems operational' : 'One or more systems need attention' }}</span>
    </div>

    <div class="row">
        <div class="col s12 m6 l3">
            <div class="card status-card">
                <div class="card-content">
                    <span class="status-label">API</span>
                    <span class="status-pill status-{{ $api['status'] }}">{{ $api['label'] }}</span>
                    <p class="status-message">{{ $api['message'] }}</p>
                    @if ($api['latency'] !== null)
                        <p class="status-meta">{{ $api['latency'] }} ms</p>
                    @endif
                    @if ($api['url'])
                        <p class="status-meta truncate" title="{{ $api['url'] }}">{{ $api['url'] }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col s12 m6 l3">
            <div class="card status-card">
                <div class="card-content">
                    <span class="status-label">Database</span>
                    <span class="status-pill status-{{ $database['status'] }}">{{ $database['label'] }}</span>
                    <p class="status-message">{{ $database['message'] }}</p>
                    <p class="status-meta">
                        {{ $database['driver'] }}@if ($database['database']) · {{ $database['database'] }}@endif
                    </p>
                    <p class="status-meta">{{ $database['latency'] }} ms</p>
                </div>
            </div>
        </div>

        <div class="col s12 m6 l3">
            <div class="card status-card">
                <div class="card-content">
                    <span class="status-label">Errors Today</span>
                    <span class="status-metric {{ $errorsToday > 0 ? 'status-metric-bad' : 'status-metric-good' }}">{{ $errorsToday }}</span>
                    <p class="status-message">since midnight</p>
                    <p class="status-meta">
                        Critical {{ $criticalToday }} · Error {{ $counts['error'] ?? 0 }} · Warning {{ $warningsToday }}
                    </p>
                    <a href="{{ route('logs.index', ['level' => 'error']) }}" class="status-link">Open error log &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col s12 m6 l3">
            <div class="card status-card">
                <div class="card-content">
                    <span class="status-label">Application</span>
                    <span class="status-pill status-up">UP</span>
                    <p class="status-message">Serving requests</p>
                    <p class="status-meta">Laravel {{ $app['laravel'] }} · PHP {{ $app['php'] }}</p>
                    <p class="status-meta">
                        Environment: {{ ucfirst($app['environment']) }}@if ($app['debug']) (debug)@endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <span class="card-title">Today at a glance</span>

            <table class="striped status-table">
                <thead>
                    <tr>
                        <th>Level</th>
                        <th class="right-align">Count</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (['emergency', 'alert', 'critical', 'error', 'warning', 'notice', 'info', 'debug'] as $level)
                        <tr>
                            <td><span class="log-level log-level-{{ $level }}">{{ strtoupper($level) }}</span></td>
                            <td class="right-align">{{ $counts[$level] ?? 0 }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="grey-text status-footnote">
                @if ($log['exists'])
                    Counted from the last 10 MB of <code>{{ $log['path'] }}</code>.
                @else
                    No log file found at <code>{{ $log['path'] }}</code>.
                @endif
            </p>
        </div>
    </div>
@endsection
