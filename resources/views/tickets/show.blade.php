@extends('layouts.frontend')

@section('title', 'Ticket #'.$ticket->id)

@section('content')
    <div class="row page-heading">
        <div class="col s12 m8">
            <h4>
                <span class="ticket-number">#{{ $ticket->id }}</span> {{ $ticket->title }}
            </h4>
            <p class="grey-text">
                Reported by {{ $ticket->creator?->name ?? 'Unknown' }} {{ $ticket->created_at->diffForHumans() }}
            </p>
        </div>
        <div class="col s12 m4 right-align">
            <span class="{{ $ticket->statusClass() }} status-large">{{ $ticket->statusLabel() }}</span>
            <span class="{{ $ticket->priorityClass() }} status-large">{{ $ticket->priorityLabel() }}</span>
        </div>
    </div>

    <div class="row">
        <div class="col s12 {{ auth()->user()->isOps() ? 'm7' : 'm12' }}">
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Description</span>
                    <p class="ticket-description">{!! nl2br(e($ticket->description)) !!}</p>

                    <div class="divider"></div>

                    <div class="ticket-meta grey-text">
                        <p><strong>Status:</strong> {{ $ticket->statusLabel() }}</p>
                        <p><strong>Priority:</strong> {{ $ticket->priorityLabel() }}</p>
                        <p><strong>Assignee:</strong> {{ $ticket->assignee?->name ?? 'Unassigned' }}</p>
                        <p><strong>Last updated:</strong> {{ $ticket->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('tickets.index') }}" class="btn-flat">&larr; Back to tickets</a>
        </div>

        @if (auth()->user()->isOps())
            <div class="col s12 m5">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title">Update Status</span>
                        <form method="POST" action="{{ route('tickets.status', $ticket) }}">
                            @csrf
                            @method('PATCH')

                            <div class="input-field">
                                <select name="status" class="browser-default" required>
                                    @foreach ($statuses as $value => $label)
                                        <option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn teal">Save Status</button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-content">
                        <span class="card-title">Assign Ticket</span>
                        <form method="POST" action="{{ route('tickets.assign', $ticket) }}">
                            @csrf
                            @method('PATCH')

                            <div class="input-field">
                                <select name="assigned_to" class="browser-default">
                                    <option value="">Unassigned</option>
                                    @foreach ($opsUsers as $ops)
                                        <option value="{{ $ops->id }}" @selected((int) $ticket->assigned_to === (int) $ops->id)>{{ $ops->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn teal">Save Assignee</button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
