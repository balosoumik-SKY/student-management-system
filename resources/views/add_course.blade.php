@extends('layouts.app')

@section('content')

<h2>Add Course</h2>

<form action="/courses/store" method="POST">

@csrf

<label>Course Name</label>
<br><br>

<input type="text" name="course_name" required>

<br><br>

<button type="submit">Add Course</button>

</form>

<br>

<a href="/courses">Back to Course List</a>

@endsection