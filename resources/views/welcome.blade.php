<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="container">
        <p><a href="/">Home</a> · <a href="/students">Students</a> · <a href="/courses">Courses</a></p>
        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        <h1>Training Institute Management System</h1>
        <p>Manage student records and training courses.</p>
        <div class="home-grid">
            <section class="home-card">
                <h2>Students</h2>
                <p>Create, view, edit and delete student records.</p>
                <a href="/students" class="btn">Manage Students</a>
            </section>
            <section class="home-card">
                <h2>Courses</h2>
                <p>Manage course details, fees and availability.</p>
                <a href="/courses" class="btn">Manage Courses</a>
            </section>
        </div>
    </main>
</body>
</html>
