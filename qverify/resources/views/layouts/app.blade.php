<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VeriLens AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #07111f, #0d2340); color: #f4f8ff; font-family: 'Segoe UI', sans-serif; }
        .glass { background: rgba(255,255,255,0.12); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.2); border-radius: 18px; }
        .btn-cyber { background: linear-gradient(90deg, #2a8cff, #00d0ff); color: white; box-shadow: 0 0 20px rgba(42,140,255,0.3); }
        .nav-link { color: #dcecff !important; }
        .nav-link:hover { color: white !important; }
        .hero { padding: 80px 0; }
        .card { border: none; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark glass mx-3 mt-3">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="fa-solid fa-shield-halved me-2"></i>VeriLens AI</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('user.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('user.history') }}">History</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('user.feedback') }}">Feedback</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('user.profile') }}">Profile</a></li>
                    <li class="nav-item"><form action="{{ route('logout') }}" method="post">@csrf<button class="btn btn-sm btn-cyber">Logout</button></form></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
<div class="container py-4">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
