<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Student | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="container">
        <p><a href="/">Home</a> · <a href="/students">Students</a> · <a href="/courses">Courses</a></p>
        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        <h1>Edit Student</h1>
        <form action="/students/{{ $student->id }}" method="POST" class="record-form">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" maxlength="255">
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}" maxlength="255">
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}" maxlength="20">
                @error('phone')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="4" maxlength="500">{{ old('address', $student->address) }}</textarea>
                @error('address')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="date_of_birth">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth) }}" >
                @error('date_of_birth')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Update Student</button>
                <a href="/students/{{ $student->id }}">Cancel</a>
            </div>
        </form>
    </main>
</body>
</html>
