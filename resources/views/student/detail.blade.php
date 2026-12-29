<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Details | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="container">
        <p><a href="/">Home</a> · <a href="/students">Students</a> · <a href="/courses">Courses</a></p>
        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        <h1>Student Details</h1>
        <dl class="details">
            <div><dt>ID</dt><dd>{{ $student->id }}</dd></div>
            <div><dt>Name</dt><dd>{{ $student->name }}</dd></div>
            <div><dt>Email</dt><dd>{{ $student->email }}</dd></div>
            <div><dt>Phone</dt><dd>{{ $student->phone }}</dd></div>
            <div><dt>Address</dt><dd>{{ $student->address ?? 'Not available' }}</dd></div>
            <div><dt>Date of Birth</dt><dd>{{ $student->date_of_birth ?? 'Not available' }}</dd></div>
        </dl>
        <div class="form-actions">
            <a href="/students/{{ $student->id }}/edit" class="btn">Edit Student</a>
            <a href="/students">Back to Students</a>
        </div>
    </main>
</body>
</html>
