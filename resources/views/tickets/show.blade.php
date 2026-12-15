@extends('layouts.frontend')

@section('title', 'Tiket #'.$ticket->id)

@section('content')
    <div class="page-heading">
        <div class="page-heading-left">
            <p class="eyebrow"><span class="eyebrow-dot"></span>Detail tiket</p>
            <h1 class="page-title"><span class="ticket-number">#{{ $ticket->id }}</span> {{ $ticket->title }}</h1>
            <p class="page-subtitle">Dilaporkan oleh {{ $ticket->creator?->name ?? 'Unknown' }} · {{ $ticket->created_at->diffForHumans() }}</p>
        </div>
        <div class="page-heading-actions ticket-pills">
            <span class="{{ $ticket->statusClass() }} status-large">{{ $ticket->statusLabel() }}</span>
            <span class="{{ $ticket->priorityClass() }} status-large">{{ $ticket->priorityLabel() }}</span>
        </div>
    </div>

    <div class="row">
        <div class="col s12 {{ auth()->user()->isOps() ? 'm7' : 'm12' }}">
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Deskripsi masalah</span>
                    <p class="ticket-description">{!! nl2br(e($ticket->description)) !!}</p>

                    <div class="divider"></div>

                    <div class="detail-list" style="margin-top:16px;">
                        <p><strong>Status:</strong> {{ $ticket->statusLabel() }}</p>
                        <p><strong>Prioritas:</strong> {{ $ticket->priorityLabel() }}</p>
                        <p><strong>Ditugaskan ke:</strong> {{ $ticket->assignee?->name ?? 'Belum ditugaskan' }}</p>
                        <p><strong>Terakhir diperbarui:</strong> {{ $ticket->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('tickets.index') }}" class="btn-flat back-link">&larr; Kembali ke daftar tiket</a>
        </div>

        @if (auth()->user()->isOps())
            <div class="col s12 m5">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title">Perbarui Status</span>
                        <p class="muted small" style="margin-bottom:16px;">Ubah status sesuai progres penanganan.</p>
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

                            <button type="submit" class="btn teal waves-effect waves-light">Simpan Status</button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-content">
                        <span class="card-title">Tugaskan Tiket</span>
                        <p class="muted small" style="margin-bottom:16px;">Tentukan siapa yang bertanggung jawab.</p>
                        <form method="POST" action="{{ route('tickets.assign', $ticket) }}">
                            @csrf
                            @method('PATCH')

                            <div class="input-field">
                                <select name="assigned_to" class="browser-default">
                                    <option value="">Belum ditugaskan</option>
                                    @foreach ($opsUsers as $ops)
                                        <option value="{{ $ops->id }}" @selected((int) $ticket->assigned_to === (int) $ops->id)>{{ $ops->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn teal waves-effect waves-light">Simpan Penugasan</button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
