@extends('layouts.app')

@section('content')
    <div class="auth-page">
        <div class="card auth-card">
            <h1 class="auth-title">Register</h1>
            <p class="auth-subtitle">Create a new account for the student record system.</p>

            @if ($errors->any())
                <div class="error-list">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>

                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>

                <div class="button-row">
                    <button type="submit">Register</button>
                    <a class="btn btn-secondary" href="{{ route('login') }}">Back to Login</a>
                </div>
            </form>
        </div>
    </div>
@endsection
