@extends('layouts.app')

@section('content')
<style>
body{
    background:linear-gradient(135deg,#06121f,#0a2238,#0d2d50);
    min-height:100vh;
    color:#fff;
}

.login-wrapper{
    min-height:85vh;
    display:flex;
    align-items:center;
}

.login-card{
    background:rgba(255,255,255,.06);
    backdrop-filter:blur(18px);
    border:1px solid rgba(0,255,255,.15);
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 0 30px rgba(0,255,255,.12);
}

.left-side{
    padding:60px;
}

.right-side{
    padding:50px;
    background:rgba(0,0,0,.15);
}

.brand{
    font-size:42px;
    font-weight:800;
    color:#00e5ff;
    letter-spacing:1px;
}

.subtitle{
    color:#7fffd4;
    font-size:20px;
    font-weight:600;
    margin-bottom:20px;
}

.desc{
    color:#d7e8ff;
    line-height:1.8;
}

.feature{
    margin-top:20px;
    padding-left:18px;
}

.feature li{
    margin-bottom:12px;
    color:#b8d8ff;
}

.nav-tabs{
    border:none;
}

.nav-tabs .nav-link{
    color:white;
    border:none;
    background:transparent;
}

.nav-tabs .nav-link.active{
    background:#00d4ff;
    color:#000;
    border-radius:8px;
    font-weight:bold;
}

.form-control{
    background:#10253d;
    border:1px solid #284a73;
    color:white;
}

.form-control:focus{
    background:#10253d;
    color:white;
    border-color:#00d4ff;
    box-shadow:0 0 10px rgba(0,212,255,.3);
}

.btn-login{
    background:#00d4ff;
    color:black;
    font-weight:bold;
    border:none;
    border-radius:8px;
    padding:12px;
}

.btn-login:hover{
    background:#00b8df;
}

a{
    color:#7fdcff;
    text-decoration:none;
}

a:hover{
    color:#fff;
}

.logo-circle{
    width:90px;
    height:90px;
    border-radius:50%;
    background:#00d4ff22;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:40px;
    margin-bottom:20px;
    border:2px solid #00d4ff;
}
</style>

<div class="container login-wrapper">

<div class="row w-100 justify-content-center">

<div class="col-lg-11">

<div class="login-card">

<div class="row g-0">

<!-- LEFT SIDE -->

<div class="col-lg-6 left-side">

<div class="logo-circle">
🛡️
</div>

<div class="brand">
VeriLens AI
</div>

<div class="subtitle">
AI Powered Fake News Detection Platform
</div>

<p class="desc">
Verify, Analyze, Stay Informed
</p>

</div>

<!-- RIGHT SIDE -->

<div class="col-lg-6 right-side">

<ul class="nav nav-tabs mb-4">

<li class="nav-item">
<a class="nav-link active" href="#">User Login</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Admin Login</a>
</li>

</ul>

<h3 class="mb-4">
Welcome Back
</h3>

<form method="POST" action="{{ route('login') }}">

@csrf

<div class="mb-3">

<label>Email Address</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter your email"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Enter your password"
required>

</div>

<div class="d-flex justify-content-between mb-4">

<div>

<input type="checkbox">

Remember Me

</div>

<div>

<a href="{{ route('password.request') }}">
Forgot Password?
</a>

</div>

</div>

<button class="btn btn-login w-100">

Login

</button>

<div class="text-center mt-4">

Don't have an account?

<a href="{{ route('register') }}">

Register

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</div>

@endsection