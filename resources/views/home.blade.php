<!DOCTYPE html>
<html>
<head>
<title>Student Management System</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f4f4f4;
}

.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 40px;
background:white;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.logo{
font-size:24px;
font-weight:bold;
color:#2c5cc5;
}

.nav-links a{
margin-left:20px;
text-decoration:none;
color:black;
font-weight:500;
}

.hero img{
width:100%;
height:350px;
object-fit:cover;
}

.container{
text-align:center;
padding:50px;
}

.container h1{
font-size:34px;
margin-bottom:20px;
}

.buttons a{
display:inline-block;
margin:10px;
padding:12px 25px;
background:#2c5cc5;
color:white;
text-decoration:none;
border-radius:5px;
}

.buttons a:hover{
background:#1e3f91;
}

.footer{
background:#0d1b2a;
color:white;
text-align:center;
padding:20px;
margin-top:40px;
}

</style>

</head>

<body>

@extends('layouts.app')

@section('content')

<h1>Welcome to Student Management System</h1>


@endsection



</body>
</html>