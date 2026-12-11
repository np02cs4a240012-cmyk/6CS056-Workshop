@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h1>Course List</h1>

<a href="{{ route('courses.create') }}">Add New Course</a>

@include('partials.errors')

@if($courses->count() > 0)

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($courses as $course)
        <tr>
            <td>{{ $course->id }}</td>
            <td>{{ $course->name }}</td>
            <td>{{ $course->duration }}</td>
            <td>{{ $course->fee }}</td>
            <td>{{ $course->difficulty }}</td>
            <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
            <td>
                <a href="{{ route('courses.show', $course) }}">View</a> |
                <a href="{{ route('courses.edit', $course) }}">Edit</a> |

                <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this course?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@else
    <p>No courses found.</p>
@endif

@endsection