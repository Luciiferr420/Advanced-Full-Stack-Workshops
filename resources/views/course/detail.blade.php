<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Course Details | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="container">
        <p><a href="/">Home</a> · <a href="/students">Students</a> · <a href="/courses">Courses</a></p>
        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        <h1>Course Details</h1>
        <dl class="details">
            <div><dt>ID</dt><dd>{{ $course->id }}</dd></div>
            <div><dt>Name</dt><dd>{{ $course->name }}</dd></div>
            <div><dt>Description</dt><dd>{{ $course->description ?? 'Not available' }}</dd></div>
            <div><dt>Duration</dt><dd>{{ $course->duration . ' weeks' }}</dd></div>
            <div><dt>Fee</dt><dd>{{ number_format($course->fee, 2) }}</dd></div>
            <div><dt>Difficulty</dt><dd>{{ $course->difficulty }}</dd></div>
            <div><dt>Active</dt><dd>{{ $course->is_active ? 'Yes' : 'No' }}</dd></div>
        </dl>
        <div class="form-actions">
            <a href="/courses/{{ $course->id }}/edit" class="btn">Edit Course</a>
            <a href="/courses">Back to Courses</a>
        </div>
    </main>
</body>
</html>
