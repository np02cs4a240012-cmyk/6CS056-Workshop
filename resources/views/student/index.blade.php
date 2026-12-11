@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Student List</h1>

<a href="{{ route('students.create') }}">Add New Student</a>

@if($students->count() > 0)
<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student->id }}</td>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->phone }}</td>
        <td>
            <a href="{{ route('students.show', $student) }}">View</a> |
            <a href="{{ route('students.edit', $student) }}">Edit</a> |

            <form action="{{ route('students.destroy', $student) }}"
                  method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit"
                    onclick="return confirm('Delete this student?')">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@else
    <p>No students found.</p>
@endif

@endsection