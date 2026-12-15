@extends('layouts.frontend')

@section('title', 'User Management')

@section('content')
    <div class="page-heading">
        <div class="page-heading-left">
            <p class="eyebrow"><span class="eyebrow-dot"></span>Administrasi</p>
            <h1 class="page-title">Manajemen User</h1>
            <p class="page-subtitle">Kelola akun dan tetapkan peran: User, Ops, atau Admin.</p>
        </div>
        <div class="page-heading-actions">
            <a href="{{ route('users.create') }}" class="btn-brand waves-effect waves-light"><span>Tambah User</span><span class="material-icons-round btn-icon">add</span></a>
        </div>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="card-panel filter-bar">
        <div class="filter-grid">
            <div class="filter-field" style="max-width: 320px;">
                <label for="filter-role">Peran</label>
                <select id="filter-role" name="role" class="browser-default">
                    <option value="">Semua peran</option>
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected((string) $role === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-actions-row">
                <button type="submit" class="btn teal waves-effect waves-light">Terapkan</button>
                <a href="{{ route('users.index') }}" class="btn-flat">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-content">
            <table class="striped responsive-table users-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th class="right-align">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                {{ $user->name }}
                                @if ($user->is(auth()->user()))
                                    <span class="grey-text">(you)</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td><span class="{{ $user->roleClass() }}">{{ $user->roleLabel() }}</span></td>
                            <td class="grey-text">{{ $user->created_at?->format('Y-m-d') }}</td>
                            <td class="right-align users-actions">
                                <a href="{{ route('users.edit', $user) }}" class="btn-small teal">Edit</a>

                                @unless ($user->is(auth()->user()))
                                    @php
                                        $deleteMessage = 'Delete '.$user->name.'?';
                                        if ($user->created_tickets_count > 0) {
                                            $deleteMessage .= ' Their '.$user->created_tickets_count.' ticket(s) will also be deleted.';
                                        }
                                        $deleteMessage .= ' This cannot be undone.';
                                    @endphp
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline-form"
                                          onsubmit='return confirm(@js($deleteMessage));'>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-small red">Delete</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="center-align grey-text">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination-wrapper">
        {{ $users->links('pagination::bootstrap-3') }}
    </div>
@endsection
