@extends('layouts.app')

@section('content')
    <div class="page">
        <div class="card topbar">
            <div>
                <h1>Student Record System</h1>
                <p class="muted">Logged in as {{ auth()->user()->username }}</p>
            </div>

            <div class="button-row">
                <a class="btn" href="{{ route('students.create') }}">Add Student</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-secondary">Logout</button>
                </form>
            </div>
        </div>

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

        <section class="card panel">
            <h2 class="section-title">Student List</h2>
            <p class="muted">Manage all stored student records from one place.</p>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year Level</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->course }}</td>
                            <td>{{ $student->year_level }}</td>
                            <td>{{ $student->email }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="link" href="{{ route('students.show', $student) }}">View</a>
                                    <a class="link" href="{{ route('students.edit', $student) }}">Edit</a>
                                    <form class="inline-form" method="POST" action="{{ route('students.destroy', $student) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger" onclick="return confirm('Delete this student?');">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">No students found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
@endsection
