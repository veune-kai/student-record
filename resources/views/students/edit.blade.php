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
                <h1>Edit Student</h1>
                <p class="muted">Update the selected student record.</p>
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
            <form method="POST" action="{{ route('students.update', $student) }}">
                @include('students._form', ['student' => $student, 'submitLabel' => 'Update Student'])
            </form>
        </section>
    </div>
@endsection
