@extends('layouts.app')

@section('content')

<h2>Edit Course</h2>

<form action="/courses/update/{{ $course->id }}" method="POST">

@csrf
@method('PUT')

<label>Course Name</label>
<br><br>

<input type="text" name="course_name" value="{{ $course->course_name }}" required>

<br><br>

<button type="submit">Update Course</button>

</form>

<br>

<a href="/courses">Back to Course List</a>

@endsection