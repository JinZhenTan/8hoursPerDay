@extends('layouts.app')
@section('title', 'Overview')
@section('content')
    <div class="page-head">
        <div>
            <h1>Good day, {{ $user->name }}</h1>
            @php
                $line = match ($user->role) {
                    'student' => 'Student, '.$user->student?->identityLine(),
                    'admin'   => 'Student Affairs administrator, '.$user->staff?->identityLine(),
                    default   => $user->staff?->identityLine(),
                };
            @endphp
            <p>{{ $line }}.@if ($committee) {{ ucfirst($committee->position) }} of {{ $committee->club->name }}.@endif</p>
        </div>
    </div>
    <section class="panel">
        <div class="panel-head"><h2>Your menu</h2></div>
        <div class="panel-body">
            <p style="margin: 0">The menu on the left shows what your account can do. Pages for each module are added as they are built.</p>
        </div>
    </section>
@endsection
