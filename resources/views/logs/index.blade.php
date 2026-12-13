@extends('layouts.frontend')

@section('title', 'Monitoring Log Viewer')

@section('content')
    <div class="row page-heading">
        <div class="col s12 m8">
            <h4>Monitoring Log Viewer</h4>
            <p class="grey-text log-source">
                <code>{{ $path }}</code>
                @if ($exists)
                    · {{ number_format($fileSize / 1024, 1) }} KB
                    @if ($updatedAt)
                        · updated {{ date('Y-m-d H:i:s', $updatedAt) }}
                    @endif
                @endif
            </p>
        </div>
        <div class="col s12 m4 right-align">
            <a href="{{ route('logs.index', ['level' => $level]) }}" class="btn-small teal">Refresh</a>
        </div>
    </div>

    <div class="monitoring-counts">
        <span class="pill pill-error-count">Errors: {{ $summary['error'] }}</span>
        <span class="pill pill-warning-count">Warnings: {{ $summary['warning'] }}</span>
        @if ($summary['critical'] > 0)
            <span class="pill pill-critical">Critical: {{ $summary['critical'] }}</span>
        @endif
        <span class="grey-text">last {{ $summary['total'] }} entries scanned</span>
    </div>

    <form method="GET" action="{{ route('logs.index') }}" class="card-panel filter-bar">
        <div class="row">
            <div class="input-field col s12 m4">
                <select name="level" class="browser-default">
                    @foreach ($levels as $value => $label)
                        <option value="{{ $value }}" @selected($level === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col s12 m8 filter-actions">
                <button type="submit" class="btn teal">Filter</button>
                <a href="{{ route('logs.index') }}" class="btn-flat">Reset</a>
            </div>
        </div>
    </form>

    @if (! $exists)
        <div class="card-panel grey lighten-4">No log file found at this path yet.</div>
    @elseif (empty($entries))
        <div class="card-panel grey lighten-4">No entries match this filter.</div>
    @else
        <p class="grey-text">
            Showing {{ count($entries) }} most recent
            {{ $level === 'all' ? '' : $level }} entries (newest first).
        </p>

        @foreach ($entries as $entry)
            <div class="log-entry log-entry-{{ $entry['level'] }}">
                <div class="log-entry-head">
                    <span class="log-level log-level-{{ $entry['level'] }}">{{ strtoupper($entry['level']) }}</span>
                    <span class="log-time">{{ $entry['timestamp'] }}</span>
                    <span class="log-channel">{{ $entry['channel'] }}</span>
                </div>

                <div class="log-message">{{ $entry['message'] }}</div>

                @if ($entry['detail'] !== '')
                    <details class="log-details">
                        <summary>Stack trace / context</summary>
                        <pre class="log-detail">{{ $entry['detail'] }}</pre>
                    </details>
                @endif
            </div>
        @endforeach
    @endif
@endsection
