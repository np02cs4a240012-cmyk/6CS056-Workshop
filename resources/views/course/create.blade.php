
@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<h1>Add New Course</h1>

@include('partials.errors')

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    <label>Course Name:</label><br>
    <input type="text" name="name" value="{{ old('name') }}" required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description" required>{{ old('description') }}</textarea>
    <br><br>

    <label>Duration (months):</label><br>
    <input type="number" name="duration" value="{{ old('duration') }}" min="1" required>
    <br><br>

    <label>Fee:</label><br>
    <input type="number" name="fee" value="{{ old('fee') }}" min="0" step="0.01" required>
    <br><br>

    <label>Difficulty:</label><br>
    <select name="difficulty" required>
        <option value="">Select Difficulty</option>
        <option value="Easy">Easy</option>
        <option value="Medium">Medium</option>
        <option value="Hard">Hard</option>
    </select>
    <br><br>

    <label>
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1">
        Active
    </label>
    <br><br>

    <button type="submit">Create Course</button>
</form>

<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection
