<!DOCTYPE html>
<html>
<head>

<title>Student Management System</title>

<style>

body{
margin:0;
font-family:Arial;
}

/* Page layout */

.page-wrapper{
min-height:120vh;
display:flex;
flex-direction:column;
}

/* Hero Image */

.hero img{
width:100%;
height:100%;
object-fit:cover;
}

/* Main content */

.container{
flex:1;
padding:40px;
text-align:center;
}

/* Buttons */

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

/* Form buttons */

button{
background:#2c5cc5;
color:white;
border:none;
padding:8px 15px;
border-radius:5px;
cursor:pointer;
}

.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 40px;
background:white;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.nav-links{
display:flex;
align-items:center;
gap:20px;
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

.nav-links button{
margin-left:20px;
background:#2c5cc5;
color:white;
border:none;
padding:8px 15px;
border-radius:5px;
cursor:pointer;
}

.profile-dropdown{
position:relative;
display:inline-block;
margin-left:20px;
}

.profile-btn{
background:#2c5cc5;
color:white;
border:none;
padding:8px 15px;
border-radius:5px;
cursor:pointer;
}

.dropdown-content form{
margin:0;
}

.dropdown-content{
display:none;
position:absolute;
background:white;
min-width:140px;
box-shadow:0px 4px 8px rgba(0,0,0,0.2);
z-index:1;
}

.dropdown-content a,
.dropdown-content button{
display:block;
width:100%;
padding:10px 15px;
text-decoration:none;
color:black;
background:white;
border:none;
text-align:left;
cursor:pointer;
font-size:14px;
}

.dropdown-content a:hover,
.dropdown-content button:hover{
background:#f0f0f0;
}
.profile-dropdown:hover .dropdown-content{
display:block;
}

.dropdown-content a,
.dropdown-link{
display:block;
width:100%;
padding:10px;
text-decoration:none;
color:black;
background:none;
border:none;
text-align:left;
cursor:pointer;
}

.dropdown-content a:hover,
.dropdown-link:hover{
background:#f0f0f0;
}

table{
width:80%;
margin:30px auto;
border-collapse:collapse;
background:white;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
border-radius:6px;
overflow:hidden;
}

table thead{
background:#2c5cc5;
color:white;
}

table th, table td{
padding:12px 15px;
text-align:center;
border-bottom:1px solid #ddd;
}

table tbody tr:nth-child(even){
background:#f5f7fb;
}

table tbody tr:hover{
background:#e9efff;
}

.action-btn{
padding:6px 12px;
border:none;
border-radius:4px;
cursor:pointer;
color:white;
}

.edit-btn{
background:#28a745;
}

.delete-btn{
background:#dc3545;
}

/* Footer */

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

<div class="page-wrapper">

@include('layouts.header')

<div class="container">

@yield('content')

</div>

@include('layouts.footer')

</div>

</body>
</html>