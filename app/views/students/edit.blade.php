@extends('layouts.master')

@section('content')
<form method="POST" action="index.php?page=update&id={{ $student['id'] }}">
    <p>Name: <input type="text" name="name" value="{{ $student['name'] }}"></p>
    <p>Email: <input type="email" name="email" value="{{ $student['email'] }}"></p>
    <p>Course: <input type="text" name="course" value="{{ $student['course'] }}"></p>
    <button type="submit">Update</button>
</form>
@endsection
