<div class="navbar">

<div class="logo">SMS</div>

<div class="nav-links">

<a href="/">Home</a>
<a href="/students">Students</a>
<a href="/courses">Courses</a>

@auth
<a href="/add_students">Add Student</a>
<a href="/add_course">Add Course</a>

<div class="profile-dropdown">

<button class="profile-btn">
{{ auth()->user()->name }} ▼
</button>

<div class="dropdown-content">

<a href="/profile">Profile</a>

<form  method="POST" action="{{ route('logout') }}" style="margin:0;">
    @csrf
    <button  type="submit">Logout</button>
</form>

</div>

</div>

@endauth


@guest
<a href="{{ route('login') }}">Login</a>
@endguest

</div>

</div>

@if(request()->is('/'))
<div class="hero">
<img src="{{ asset('images/student.jpg') }}">
</div>
@endif