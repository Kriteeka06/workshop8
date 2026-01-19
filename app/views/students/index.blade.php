@extends('layouts.master')

@section('content')
<a href="index.php?page=create" class="add-student">➕ Add Student</a>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student['name'] }}</td>
        <td>{{ $student['email'] }}</td>
        <td>{{ $student['course'] }}</td>
        <td>
            <a href="index.php?page=edit&id={{ $student['id'] }}" class="edit">Edit</a>
            <a href="index.php?page=delete&id={{ $student['id'] }}"
               class="delete"
               onclick="return confirm('Delete student?')">Delete</a>
        </td>
    </tr>
    @endforeach
</table>
@endsection
