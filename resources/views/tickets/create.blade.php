@extends('layouts.frontend')

@section('title', 'Report a Problem')

@section('content')
    <div class="row">
        <div class="col s12 m8 offset-m2">
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Report a Problem</span>
                    <p class="grey-text">Tell us what happened. Operations will review and assign your ticket.</p>

                    <form method="POST" action="{{ route('tickets.store') }}">
                        @csrf

                        <div class="input-field">
                            <input id="title" type="text" name="title" value="{{ old('title') }}" maxlength="255" required>
                            <label for="title" class="active">Title</label>
                        </div>

                        <div class="input-field">
                            <textarea id="description" name="description" class="materialize-textarea" required>{{ old('description') }}</textarea>
                            <label for="description" class="active">Describe the problem</label>
                        </div>

                        <div class="input-field">
                            <select id="priority" name="priority" class="browser-default" required>
                                @foreach ($priorities as $value => $label)
                                    <option value="{{ $value }}" @selected(old('priority', 'medium') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <label for="priority" class="active select-label">Priority</label>
                        </div>

                        <button type="submit" class="btn teal">Submit Ticket</button>
                        <a href="{{ route('tickets.index') }}" class="btn-flat">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
