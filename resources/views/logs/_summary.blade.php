<div class="card monitoring-card">
    <div class="card-content">
        <div class="monitoring-head">
            <span class="card-title">System Monitoring</span>
            <a href="{{ route('logs.index') }}" class="btn-small teal">Open Log Viewer</a>
        </div>

        @if (! $summary['exists'])
            <p class="grey-text monitoring-empty">No log file found yet.</p>
        @else
            <div class="monitoring-counts">
                <span class="pill pill-error-count">Errors: {{ $summary['error'] }}</span>
                <span class="pill pill-warning-count">Warnings: {{ $summary['warning'] }}</span>
                @if ($summary['critical'] > 0)
                    <span class="pill pill-critical">Critical: {{ $summary['critical'] }}</span>
                @endif
                <span class="grey-text">last {{ $summary['total'] }} entries scanned</span>
            </div>

            @if (! empty($summary['latest']))
                <ul class="monitoring-list">
                    @foreach ($summary['latest'] as $entry)
                        <li>
                            <span class="log-level log-level-{{ $entry['level'] }}">{{ strtoupper($entry['level']) }}</span>
                            <span class="log-time">{{ $entry['timestamp'] }}</span>
                            <span class="monitoring-message">{{ \Illuminate\Support\Str::limit($entry['message'], 110) }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="grey-text monitoring-empty">No recent errors or warnings.</p>
            @endif
        @endif
    </div>
</div>
