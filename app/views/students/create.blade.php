@extends('layouts.master')

@section('content')
<form method="POST" action="index.php?page=store">
    <p>Name: <input type="text" name="name" required></p>
    <p>Email: <input type="email" name="email" required></p>
    <p>Course: <input type="text" name="course" required></p>
    <button type="submit">Save</button>
</form>
@endsection
