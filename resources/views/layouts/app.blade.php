<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VeriLens AI - {{ __('Verify News with AI') }}</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar" style="display: flex; justify-content: space-between; align-items: center; padding: 16px 40px; position: sticky; top: 0; z-index: 100;">
        <div class="logo">
            <a href="/" style="font-size: 1.5rem; font-weight: 800; text-decoration: none; letter-spacing: 0.5px;">
                <span style="color: var(--royal-blue);">Veri</span><span style="color: var(--text-primary);">Lens AI</span>
            </a>
        </div>
        <div class="nav-links" style="display: flex; gap: 20px; align-items: center;">
            <a href="/" class="nav-item" style="text-decoration: none; transition: color 0.2s;">{{ __('Home') }}</a>
            <a href="/about" class="nav-item" style="text-decoration: none; transition: color 0.2s;">{{ __('About') }}</a>
            <a href="/user/awareness" class="nav-item" style="text-decoration: none; transition: color 0.2s;">{{ __('Awareness') }}</a>            
            <a href="/news" class="nav-item" style="text-decoration: none; transition: color 0.2s;">{{ __('Live News') }}</a>

            <div style="position: relative; display: inline-block; margin-right: 8px;">
                <select onchange="location = this.value;" style="background: #F1F5FB; color: var(--royal-blue); border: 1.5px solid #D1D9EF; padding: 6px 12px; border-radius: 7px; outline: none; cursor: pointer; font-family: var(--font-primary); font-size: 0.875rem; font-weight: 500;">
                    <option value="/language/en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>🌐 English</option>
                    <option value="/language/ta" {{ app()->getLocale() == 'ta' ? 'selected' : '' }}>🌐 தமிழ்</option>
                    <option value="/language/si" {{ app()->getLocale() == 'si' ? 'selected' : '' }}>🌐 සිංහල</option>
                </select>
            </div>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="/admin/dashboard" class="btn-primary" style="text-decoration: none; padding: 9px 20px; font-size: 0.85rem;">{{ __('Dashboard') }}</a>
                @else
                    <a href="/user/dashboard" class="btn-primary" style="text-decoration: none; padding: 9px 20px; font-size: 0.85rem;">{{ __('Dashboard') }}</a>
                @endif
            @else
                <a href="/login" class="nav-item" style="text-decoration: none;">{{ __('Login') }}</a>
                <a href="/register" class="btn-primary" style="text-decoration: none; padding: 9px 20px; font-size: 0.85rem;">{{ __('Register') }}</a>
            @endauth
        </div>
    </nav>

    <main class="container" style="max-width: 1200px; margin: 0 auto; padding: 40px 20px; min-height: calc(100vh - 80px);">
        @yield('content')
    </main>
</body>
</html>
