@extends('layouts.frontend')

@section('title', auth()->user()->isOps() ? 'All Tickets' : 'My Tickets')

@section('content')
    <div class="row page-heading">
        <div class="col s12 m7">
            <h4>{{ auth()->user()->isOps() ? 'All Tickets' : 'My Tickets' }}</h4>
            <p class="grey-text">
                {{ auth()->user()->isOps()
                    ? 'Assign tickets, keep statuses current, and close the loop.'
                    : 'Track the problems you have reported.' }}
            </p>
        </div>
        <div class="col s12 m5 right-align">
            <a href="{{ route('tickets.create') }}" class="btn teal">Report a Problem</a>
        </div>
    </div>

    @if (auth()->user()->isOps() && $logSummary)
        @include('logs._summary', ['summary' => $logSummary])
    @endif

    <form method="GET" action="{{ route('tickets.index') }}" class="card-panel filter-bar">
        <div class="row">
            <div class="input-field col s12 m3">
                <select name="status" class="browser-default">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="input-field col s12 m3">
                <select name="priority" class="browser-default">
                    <option value="">All priorities</option>
                    @foreach ($priorities as $value => $label)
                        <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            @if (auth()->user()->isOps())
                <div class="input-field col s12 m3">
                    <select name="assigned" class="browser-default">
                        <option value="">Everyone</option>
                        <option value="me" @selected(request('assigned') === 'me')>Assigned to me</option>
                        <option value="unassigned" @selected(request('assigned') === 'unassigned')>Unassigned</option>
                    </select>
                </div>
            @endif

            <div class="col s12 m3">
                <button type="submit" class="btn teal">Filter</button>
                <a href="{{ route('tickets.index') }}" class="btn-flat">Reset</a>
            </div>
        </div>
    </form>

    @forelse ($tickets as $ticket)
        <div class="card ticket-card">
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

                <div class="ticket-meta grey-text">
                    <span>Reported by {{ $ticket->creator?->name ?? 'Unknown' }}</span>
                    <span>·</span>
                    <span>{{ $ticket->assignee ? 'Assigned to '.$ticket->assignee->name : 'Unassigned' }}</span>
                    <span>·</span>
                    <span>{{ $ticket->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="card-panel center-align">
            <p>No tickets found.</p>
            <a href="{{ route('tickets.create') }}" class="btn teal">Report the first problem</a>
        </div>
    @endforelse

    <div class="pagination-wrapper">
        {{ $tickets->links('pagination::bootstrap-3') }}
    </div>
@endsection
