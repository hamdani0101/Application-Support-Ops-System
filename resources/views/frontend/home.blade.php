@extends('layouts.frontend')

@section('title', 'APSOS - Report and track problems')

@section('content')
    <div class="hero">
        <h3>Report a problem. We'll take it from here.</h3>
        <p class="flow-text grey-text text-darken-1">
            APSOS is the support desk where users report issues and the operations team assigns,
            prioritises, and resolves them.
        </p>

        @auth
            <a href="{{ route('tickets.create') }}" class="btn-large teal">Report a Problem</a>
            <a href="{{ route('tickets.index') }}" class="btn-large btn-flat">View Tickets</a>
        @else
            <a href="{{ route('register') }}" class="btn-large teal">Create an Account</a>
            <a href="{{ route('login') }}" class="btn-large btn-flat">Login</a>
        @endauth
    </div>

    <div class="row">
        <div class="col s12 m4">
            <div class="card-panel">
                <h5>Report</h5>
                <p>Submit a title, description, and priority for any problem you run into.</p>
            </div>
        </div>
        <div class="col s12 m4">
            <div class="card-panel">
                <h5>Assign</h5>
                <p>Operations staff pick up tickets and assign them to the right person.</p>
            </div>
        </div>
        <div class="col s12 m4">
            <div class="card-panel">
                <h5>Resolve</h5>
                <p>Track each ticket from open to in progress to resolved.</p>
            </div>
        </div>
    </div>
@endsection
