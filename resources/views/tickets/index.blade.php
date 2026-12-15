@extends('layouts.frontend')

@section('title', auth()->user()->isOps() ? 'All Tickets' : 'My Tickets')

@section('content')
    <div class="page-heading">
        <div class="page-heading-left">
            <p class="eyebrow"><span class="eyebrow-dot"></span>Support desk</p>
            <h1 class="page-title">{{ auth()->user()->isOps() ? 'Semua Tiket' : 'Tiket Saya' }}</h1>
            <p class="page-subtitle">
                {{ auth()->user()->isOps()
                    ? 'Tugaskan tiket, perbarui status, dan pastikan masalah terselesaikan.'
                    : 'Pantau perkembangan masalah yang sudah Anda laporkan.' }}
            </p>
        </div>
        <div class="page-heading-actions">
            <a href="{{ route('tickets.create') }}" class="btn-brand waves-effect waves-light"><span>Lapor Masalah</span><span class="material-icons-round btn-icon">add</span></a>
        </div>
    </div>

    @if (auth()->user()->isOps() && $logSummary)
        @include('logs._summary', ['summary' => $logSummary])
    @endif

    <form method="GET" action="{{ route('tickets.index') }}" class="card-panel filter-bar">
        <div class="filter-grid">
            <div class="filter-field">
                <label for="filter-status">Status</label>
                <select id="filter-status" name="status" class="browser-default">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="filter-priority">Prioritas</label>
                <select id="filter-priority" name="priority" class="browser-default">
                    <option value="">Semua prioritas</option>
                    @foreach ($priorities as $value => $label)
                        <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            @if (auth()->user()->isOps())
                <div class="filter-field">
                    <label for="filter-assigned">Penugasan</label>
                    <select id="filter-assigned" name="assigned" class="browser-default">
                        <option value="">Semua orang</option>
                        <option value="me" @selected(request('assigned') === 'me')>Ditugaskan ke saya</option>
                        <option value="unassigned" @selected(request('assigned') === 'unassigned')>Belum ditugaskan</option>
                    </select>
                </div>
            @endif

            <div class="filter-actions-row">
                <button type="submit" class="btn teal waves-effect waves-light">Terapkan</button>
                <a href="{{ route('tickets.index') }}" class="btn-flat">Reset</a>
            </div>
        </div>
    </form>

    @forelse ($tickets as $ticket)
        <div class="card ticket-card hoverable">
            <div class="card-content">
                <div class="ticket-card-head">
                    <a href="{{ route('tickets.show', $ticket) }}" class="ticket-title">
                        <span class="ticket-number">#{{ $ticket->id }}</span> {{ $ticket->title }}
                    </a>
                    <div class="ticket-pills">
                        <span class="{{ $ticket->statusClass() }}">{{ $ticket->statusLabel() }}</span>
                        <span class="{{ $ticket->priorityClass() }}">{{ $ticket->priorityLabel() }}</span>
                    </div>
                </div>

                <p class="ticket-excerpt">{{ \Illuminate\Support\Str::limit($ticket->description, 160) }}</p>

                <div class="ticket-meta">
                    <span>Dilaporkan oleh {{ $ticket->creator?->name ?? 'Unknown' }}</span>
                    <span class="meta-dot">·</span>
                    <span>{{ $ticket->assignee ? 'Ditugaskan ke '.$ticket->assignee->name : 'Belum ditugaskan' }}</span>
                    <span class="meta-dot">·</span>
                    <span>{{ $ticket->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <div class="empty-icon"><span class="material-icons-round">inbox</span></div>
            <h3>Belum ada tiket</h3>
            <p>Tiket yang Anda buat atau yang perlu ditangani akan muncul di sini.</p>
            <a href="{{ route('tickets.create') }}" class="btn-brand">Buat Tiket Pertama</a>
        </div>
    @endforelse

    <div class="pagination-wrapper">
        {{ $tickets->links('pagination::bootstrap-3') }}
    </div>
@endsection
