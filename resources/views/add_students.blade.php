@extends('layouts.app')

@section('content')

<h2>Add Student</h2>

<form action="/students/store" method="POST">

@csrf

<label>Full Name</label>
<input type="text" name="fullname">

<br><br>

<label>Phone</label>
<input type="text" name="phone">

<br><br>

<label>Date of Birth</label>
<input type="date" name="dob">

<br><br>

<button type="submit">Save Student</button>

</form>

@endsection