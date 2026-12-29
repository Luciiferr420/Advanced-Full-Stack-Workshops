<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Course | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="container">
        <p><a href="/">Home</a> · <a href="/students">Students</a> · <a href="/courses">Courses</a></p>
        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        <h1>Create Course</h1>
        <form action="/courses" method="POST" class="record-form">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', '') }}" maxlength="255">
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" >{{ old('description', '') }}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="duration">Duration (weeks)</label>
                <input type="number" id="duration" name="duration" value="{{ old('duration', '') }}" min="1" step="1">
                @error('duration')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="fee">Fee</label>
                <input type="number" id="fee" name="fee" value="{{ old('fee', '') }}" min="0" step="0.01">
                @error('fee')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="difficulty">Difficulty</label>
                <select name="difficulty" id="difficulty">
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" @selected(old('difficulty', 'Easy') === $level)>{{ $level }}</option>
                    @endforeach
                </select>
                @error('difficulty')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group checkbox">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', true))>
                <label for="is_active">Active</label>
                @error('is_active')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Create Course</button>
                <a href="/courses">Cancel</a>
            </div>
        </form>
    </main>
</body>
</html>
