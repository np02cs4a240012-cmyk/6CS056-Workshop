@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<h1>Edit Course</h1>

@include('partials.errors')

<form action="{{ route('courses.update', $course) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Course Name:</label><br>
    <input type="text" name="name" value="{{ old('name', $course->name) }}" required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description" required>{{ old('description', $course->description) }}</textarea>
    <br><br>

    <label>Duration (months):</label><br>
    <input type="number" name="duration" value="{{ old('duration', $course->duration) }}" min="1" required>
    <br><br>

    <label>Fee:</label><br>
    <input type="number" name="fee" value="{{ old('fee', $course->fee) }}" min="0" step="0.01" required>
    <br><br>

    <label>Difficulty:</label><br>
    <select name="difficulty" required>
        <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
        <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
        <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
    </select>
    <br><br>

    <label>
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1"
            {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
        Active
    </label>
    <br><br>

    <button type="submit">Update Course</button>
</form>

<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection