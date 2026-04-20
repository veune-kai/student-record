@extends('layouts.app')

@section('content')
    <div class="page">
        <div class="card topbar">
            <div>
                <h1>Student Record System</h1>
                <p class="muted">Logged in as {{ auth()->user()->username }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-secondary">Logout</button>
            </form>
        </div>

        <div class="page-header">
            <div>
                <h1>Add Student</h1>
                <p class="muted">Create a new student record in the system.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="error-list">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="card panel">
            <form method="POST" action="{{ route('students.store') }}">
                @include('students._form', ['submitLabel' => 'Save Student'])
            </form>
        </section>
    </div>
@endsection
