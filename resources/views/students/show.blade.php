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
                <h1>Student Details</h1>
                <p class="muted">Review the selected student record.</p>
            </div>

            <div class="button-row">
                <a class="btn" href="{{ route('students.edit', $student) }}">Edit Student</a>
                <a class="btn btn-secondary" href="{{ route('students.index') }}">Back to List</a>
            </div>
        </div>

        <section class="card panel">
            <div class="detail-list">
                <div class="detail-item">
                    <strong>ID</strong>
                    <span>{{ $student->id }}</span>
                </div>

                <div class="detail-item">
                    <strong>Name</strong>
                    <span>{{ $student->name }}</span>
                </div>

                <div class="detail-item">
                    <strong>Course</strong>
                    <span>{{ $student->course }}</span>
                </div>

                <div class="detail-item">
                    <strong>Year Level</strong>
                    <span>{{ $student->year_level }}</span>
                </div>

                <div class="detail-item">
                    <strong>Email</strong>
                    <span>{{ $student->email }}</span>
                </div>
            </div>
        </section>
    </div>
@endsection
