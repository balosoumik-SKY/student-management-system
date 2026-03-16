@extends('layouts.app')

@section('content')

<h1>Profile Settings</h1>

<div style="max-width:700px;margin:auto;">

<div style="background:white;padding:20px;border-radius:6px;margin-bottom:30px;box-shadow:0 2px 5px rgba(0,0,0,0.1);">



@include('profile.partials.update-profile-information-form')

</div>


<div style="background:white;padding:20px;border-radius:6px;margin-bottom:30px;box-shadow:0 2px 5px rgba(0,0,0,0.1);">



@include('profile.partials.update-password-form')

</div>


<div style="background:white;padding:20px;border-radius:6px;margin-bottom:30px;box-shadow:0 2px 5px rgba(0,0,0,0.1);">



@include('profile.partials.delete-user-form')

</div>

</div>

@endsection