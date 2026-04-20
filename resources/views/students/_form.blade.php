@csrf

@if (isset($student))
    @method('PUT')
@endif

<div class="form-grid">
    <div>
        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $student->name ?? '') }}" required>
    </div>

    <div>
        <label for="course">Course</label>
        <input id="course" type="text" name="course" value="{{ old('course', $student->course ?? '') }}" required>
    </div>

    <div>
        <label for="year_level">Year Level</label>
        <input id="year_level" type="text" name="year_level" value="{{ old('year_level', $student->year_level ?? '') }}" required>
    </div>

    <div>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $student->email ?? '') }}" required>
    </div>
</div>

<div class="button-row">
    <button type="submit">{{ $submitLabel }}</button>
    <a class="btn btn-secondary" href="{{ route('students.index') }}">Back to List</a>
</div>
