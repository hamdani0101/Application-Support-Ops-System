@extends('layouts.frontend')

@section('title', 'User Management')

@section('content')
    <div class="row page-heading">
        <div class="col s12 m8">
            <h4>User Management</h4>
            <p class="grey-text">Manage accounts and assign roles: User, Ops, or Admin.</p>
        </div>
        <div class="col s12 m4 right-align">
            <a href="{{ route('users.create') }}" class="btn teal">Add User</a>
        </div>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="card-panel filter-bar">
        <div class="row">
            <div class="input-field col s12 m4">
                <select name="role" class="browser-default">
                    <option value="">All roles</option>
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected((string) $role === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col s12 m8 filter-actions">
                <button type="submit" class="btn teal">Filter</button>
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
