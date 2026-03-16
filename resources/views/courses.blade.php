@extends('layouts.app')

@section('content')


<h2>COURSE LIST</h2>
@auth
<a href="/courses/create">Add Course</a>
@endauth
<br><br>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Course Name</th>
@auth
<th>Action</th>
@endauth
</tr>

@foreach($courses as $course)

<tr>

<td>{{ $course->id }}</td>
<td>{{ $course->course_name }}</td>
@auth
<td>

<a href="/courses/edit/{{ $course->id }}">Edit</a>

<form action="/courses/delete/{{ $course->id }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button type="submit">Delete</button>
</form>

</td>
@endauth

</tr>

@endforeach

</table>

@endsection