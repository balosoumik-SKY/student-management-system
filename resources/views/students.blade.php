@extends('layouts.app')

@section('content')

<h2>STUDENT LIST</h2>

<table border="1" cellpadding="10">

<tr>
<th>Name</th>
<th>Phone</th>
<th>DOB</th>

@auth
<th>Action</th>
@endauth

</tr>

@foreach($students as $student)

<tr>

<td>{{ $student->fullname }}</td>
<td>{{ $student->phone }}</td>
<td>{{ $student->dob }}</td>
@auth
<td>

<a href="{{ url('student/edit/'.$student->id) }}">Edit</a>

<form action="{{ url('student/delete/'.$student->id) }}" method="POST" style="display:inline;">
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