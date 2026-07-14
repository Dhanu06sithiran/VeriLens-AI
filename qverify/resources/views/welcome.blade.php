<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>VeriLens AI | Fake News Detection</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#eef5fb;
overflow-x:hidden;
}

.sidebar{

position:fixed;

left:0;

top:0;

width:270px;

height:100vh;

background:linear-gradient(180deg,#001c40,#003c78,#0066cc);

padding:30px;

color:white;

box-shadow:5px 0 20px rgba(0,0,0,.2);

}

.logo{

text-align:center;

margin-bottom:40px;

}

.logo i{

font-size:55px;

color:#00e1ff;

margin-bottom:10px;

}

.logo h2{

font-weight:700;

}

.logo p{

font-size:14px;

color:#d6ecff;

}

.menu{

list-style:none;

padding:0;

}

.menu li{

margin:15px 0;

}

.menu li a{

color:white;

text-decoration:none;

display:block;

padding:12px 18px;

border-radius:10px;

transition:.3s;

font-size:16px;

}

.menu li a:hover{

background:#00cfff;

color:#000;

transform:translateX(5px);

}

.content{

margin-left:270px;

padding:50px;

}


.top-login{
display:flex;
justify-content:flex-end;
margin-bottom:20px;
}


.hero{

background:white;

border-radius:20px;

padding:50px;

display:flex;

align-items:center;

justify-content:space-between;

box-shadow:0 5px 20px rgba(0,0,0,.08);

}

.hero-text{

width:55%;

}

.hero-text h1{

font-size:48px;

font-weight:700;

color:#002d62;

}

.hero-text h1 span{

color:#0077ff;

}

.hero-text p{

font-size:18px;

margin:20px 0;

line-height:1.8;

color:#555;

}

.hero-btn{

margin-top:20px;

}

.btn-primary{

background:#007bff;

border:none;

padding:12px 30px;

border-radius:30px;

font-weight:bold;

}

.btn-outline-primary{

border-radius:30px;

padding:12px 30px;

margin-left:15px;

}

.hero-image{

width:40%;

text-align:center;

}

.hero-image img{

width:100%;

max-width:400px;

}

.features{
margin-top:60px;
}

.section-title{
text-align:center;
font-size:36px;
margin-bottom:30px;
color:#002d62;
}

.features-grid{
display:grid;
grid-template-columns:repeat(3, 1fr);
gap:25px;
padding:20px;
}

/* responsive */
@media (max-width: 992px){
.features-grid{
grid-template-columns:repeat(2, 1fr);
}
}

@media (max-width: 600px){
.features-grid{
grid-template-columns:1fr;
}
}

.feature-card{
background:white;
padding:25px;
border-radius:15px;
text-align:center;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
transition:0.3s;
border:1px solid transparent;
}

.feature-card i{
font-size:40px;
color:#0077ff;
margin-bottom:15px;
}

.feature-card:hover{
transform:translateY(-10px);
border:1px solid #0077ff;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.feature-card h3{
margin-bottom:10px;
color:#002d62;
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">

<i class="fas fa-shield-alt"></i>

<h2>VeriLens AI</h2>

<p>Fake News Detection</p>

</div>

<ul class="menu">

<li><a href="{{ route('home') }}">Home</a></li>

<li><a href="{{ route('dashboard') }}">Dashboard</a></li>

<li><a href="{{ route('analyze news') }}">analyze news</a></li>

<li><a href="{{ route('history') }}">History</a></li>

<li><a href="{{ route('news') }}">News Portal</a></li>

<li><a href="{{ route('awareness') }}">Awareness</a></li>

<li><a href="{{ route('feedback') }}">Feedback</a></li>

<li><a href="{{ route('profile') }}">Profile</a></li>

</ul>

</div>

<div class="content">

<div class="d-flex justify-content-end mb-3">

    @guest
        <a href="{{ route('login') }}" class="btn btn-primary">
            <i class="fas fa-sign-in-alt"></i> Login
        </a>
    @else
        <a href="{{ route('dashboard') }}" class="btn btn-success">
            Dashboard
        </a>
    @endguest

</div>

<div class="hero">

<div class="hero-text">

<h1>

Stay Informed,

<span>Stay Protected</span>

</h1>

<p>

Detect Fake News, Verify Facts, and Stay Ahead in the Fight Against Misinformation.

VeriLens AI uses Artificial Intelligence and Machine Learning technologies to identify misleading news, verify credibility, and help users make informed decisions in a secure digital environment.

</p>

<div class="hero-btn">

@guest
    <a href="{{ route('login') }}" class="btn btn-primary">
        Get Started
    </a>
@else
    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        Get Started
    </a>
@endguest

<a href="#" class="btn btn-outline-primary">

Learn More

</a>

</div>

</div>

<div class="hero-image">

<img src="https://undraw.co/api/illustrations/security.svg" alt="Cyber Security">

</div>

</div>

<!-- Features Section -->
<section class="features">

<h2 class="section-title">Our Features</h2>

<div class="features-grid">

<div class="feature-card">
<i class="fas fa-robot"></i>
<h3>AI Detection</h3>
<p>Real-time fake news detection using AI models.</p>
</div>

<div class="feature-card">
<i class="fas fa-shield-virus"></i>
<h3>Fake News Protection</h3>
<p>Blocks misleading and false information instantly.</p>
</div>

<div class="feature-card">
<i class="fas fa-chart-line"></i>
<h3>Analytics</h3>
<p>Visual reports and credibility scoring system.</p>
</div>

<div class="feature-card">
<i class="fas fa-lock"></i>
<h3>Secure System</h3>
<p>End-to-end encrypted safe platform.</p>
</div>

<div class="feature-card">
<i class="fas fa-globe"></i>
<h3>Global Verification</h3>
<p>Checks news from multiple global sources.</p>
</div>

<div class="feature-card">
<i class="fas fa-bolt"></i>
<h3>Fast Results</h3>
<p>Instant analysis within seconds.</p>
</div>

</div>

</section>

</div>

</body>

</html>                                                                                                   <?php
