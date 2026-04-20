@extends('layouts.app')

@section('content')
    <div class="auth-page">
        <div class="card auth-card">
            <h1 class="auth-title">Login</h1>
            <p class="auth-subtitle">Sign in to manage student records.</p>

            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="error-list">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>

                <div class="button-row">
                    <button type="submit">Login</button>
                    <a class="btn btn-secondary" href="{{ route('register') }}">Create Account</a>
                </div>
            </form>
        </div>
    </div>
@endsection
