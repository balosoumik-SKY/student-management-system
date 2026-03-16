@extends('layouts.app')

@section('content')

<h2>Edit Student</h2>

<form action="/student/update/{{ $student->id }}" method="POST">
@csrf
@method('PUT')

<label>Full Name</label>
<input type="text" name="fullname" value="{{ $student->fullname }}">

<br><br>

<label>Phone</label>
<input type="text" name="phone" value="{{ $student->phone }}">

<br><br>

<label>DOB</label>
<input type="date" name="dob" value="{{ $student->dob }}">

<br><br>

<button type="submit">Update Student</button>

</form>

@endsection