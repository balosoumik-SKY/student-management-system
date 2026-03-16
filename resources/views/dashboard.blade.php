@extends('layouts.app')

@section('content')

<h1>Dashboard</h1>

<div style="background:white;padding:20px;border-radius:6px;margin-bottom:30px;box-shadow:0 2px 5px rgba(0,0,0,0.1);">

<h3>Welcome, {{ auth()->user()->name }}</h3>

<p>User Email: {{ auth()->user()->email }}</p>

<p>You're logged in!</p>

</div>


<h2>Statistics</h2>

<div style="display:flex;gap:20px;justify-content:center;margin-bottom:30px;">

<div style="background:#2c5cc5;color:white;padding:20px;border-radius:6px;width:200px;">
<h3>Total Students</h3>
<p style="font-size:22px;">{{ $totalStudents }}</p>
</div>

<div style="background:#1e3f91;color:white;padding:20px;border-radius:6px;width:200px;">
<h3>Total Courses</h3>
<p style="font-size:22px;">{{ $totalCourses }}</p>
</div>

</div>


<h2>Latest Students</h2>

<ul style="list-style:none;padding:0;">

@foreach($latestStudents as $student)

<li style="padding:10px;border-bottom:1px solid #ddd;">
{{ $student->fullname }}
</li>

@endforeach

</ul>

@endsection