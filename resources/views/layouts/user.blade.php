<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VeriLens AI - {{ __('Dashboard') }}</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Simple dropdown handling */
        #lang-dropdown-btn { cursor: pointer; }
        #lang-dropdown-menu { min-width: 120px; }
    </style>
</head>
<body style="display: flex; min-height: 100vh; background: #F1F5FB;">

    <!-- Sidebar -->
    <aside style="width: 260px; background: #FFFFFF; border-right: 1px solid #E5EAF3; padding: 28px 16px; display: flex; flex-direction: column; box-shadow: 2px 0 12px rgba(30,45,78,0.05); flex-shrink: 0; position: sticky; top: 0; height: 100vh; overflow-y: auto;">
        <div class="logo" style="margin-bottom: 36px; padding: 0 6px;">
            <a href="/" style="font-size: 1.5rem; font-weight: 800; text-decoration: none; letter-spacing: 0.5px;">
                <span style="color: #2563EB;">Veri</span><span style="color: #1E2D4E;">Lens AI</span>
            </a>
        </div>

        <nav style="display: flex; flex-direction: column; gap: 4px; flex: 1;">
            <a href="/user/dashboard" class="sidebar-link {{ request()->is('user/dashboard') ? 'active' : '' }}">
                📊 {{ __('Dashboard Overview') }}
            </a>
            <a href="/user/analyze" class="sidebar-link {{ request()->is('user/analyze') ? 'active' : '' }}">
                🔍 {{ __('Analyze News') }}
            </a>
            <a href="/user/news" class="sidebar-link {{ request()->is('user/news') ? 'active' : '' }}">
                📰 {{ __('Live News Portal') }}
            </a>
            <a href="/user/history" class="sidebar-link {{ request()->is('user/history') ? 'active' : '' }}">
                📜 {{ __('Analysis History') }}
            </a>
            <a href="/user/awareness" class="sidebar-link {{ request()->is('user/awareness') ? 'active' : '' }}">
                🛡️ {{ __('Awareness') }}
            </a>
            <a href="/user/feedback" class="sidebar-link {{ request()->is('user/feedback') ? 'active' : '' }}">
                💬 {{ __('Submit Feedback') }}
            </a>
            <a href="/user/profile" class="sidebar-link {{ request()->is('user/profile') ? 'active' : '' }}">
                👤 {{ __('My Profile') }}
            </a>
        </nav>

        <!-- Language Switcher inside sidebar -->
        <div style="position: relative; margin-top: 20px;">
            <button id="lang-dropdown-btn" type="button"
                style="background:#F1F5FB; border:1.5px solid #D1D9EF; color:#2563EB; font-size:0.85rem; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:6px; padding:7px 14px; border-radius:6px; width: 100%; justify-content: space-between;">
                {{ $langNames[$lang] ?? 'English' }} <span style="font-size:0.7rem;">▾</span>
            </button>
            <div id="lang-dropdown-menu" style="display:none; position:absolute; right:0; top:100%; margin-top:4px; background:#fff; min-width:140px; box-shadow:0 6px 18px rgba(37,99,235,0.15); border:1px solid #D1D9EF; border-radius:8px; overflow:hidden; z-index:50;">
                <a href="/user/news?tab={{ $activeTab ?? 'all' }}&region={{ $navRegion ?? '' }}&lang=en"  style="display:block; padding:10px 16px; text-decoration:none; font-size:0.85rem; font-weight:500; color:{{ $lang==='en' ? '#fff' : '#4B5563' }}; background:{{ $lang==='en' ? '#2563EB' : '#fff' }};">English</a>
                <a href="/user/news?tab={{ $activeTab ?? 'all' }}&region={{ $navRegion ?? '' }}&lang=ta"  style="display:block; padding:10px 16px; text-decoration:none; font-size:0.85rem; font-weight:500; color:{{ $lang==='ta' ? '#fff' : '#4B5563' }}; background:{{ $lang==='ta' ? '#2563EB' : '#fff' }};">தமிழ்</a>
                <a href="/user/news?tab={{ $activeTab ?? 'all' }}&region={{ $navRegion ?? '' }}&lang=si"  style="display:block; padding:10px 16px; text-decoration:none; font-size:0.85rem; font-weight:500; color:{{ $lang==='si' ? '#fff' : '#4B5563' }}; background:{{ $lang==='si' ? '#2563EB' : '#fff' }};">සිංහල</a>
            </div>
        </div>

        <!-- Logout -->
        <div style="margin-top: auto; padding-top: 20px; border-top: 1px solid #E5EAF3;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        style="width: 100%; background: transparent; color: #EF4444; border: 1.5px solid #FCA5A5; padding: 9px 16px; border-radius: 8px; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: all 0.2s; font-family: var(--font-primary);"
                        onmouseover="this.style.background='rgba(239,68,68,0.06)'" onmouseout="this.style.background='transparent'">
                    🚪 {{ __('Logout') }}
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main style="flex: 1; padding: 36px 40px; overflow-y: auto; min-height: 100vh;">
        @yield('content')
    </main>

    <script>
        // Simple dropdown toggle
        const btn = document.getElementById('lang-dropdown-btn');
        const menu = document.getElementById('lang-dropdown-menu');
        if (btn && menu) {
            btn.addEventListener('click', () => {
                menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
            });
            document.addEventListener('click', (e) => {
                if (!btn.contains(e.target) && !menu.contains(e.target)) {
                    menu.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>