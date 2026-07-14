@extends('layouts.app')

@section('content')
<div class="animate-fade-in" style="margin-bottom: 50px;">
    <h1 style="color: #1E2D4E; text-align: center; font-size: 2.4rem; font-weight: 800; margin-bottom: 10px;">Live Trending News</h1>
    <p style="text-align: center; color: #6B7280; margin-bottom: 30px; font-size: 1rem;">Stay updated with the latest news and verify any suspicious articles instantly.</p>

    <!-- Category buttons — clicking one loads ONLY that category's news -->
    <div style="display: flex; justify-content: center; gap: 10px; margin-bottom: 34px; flex-wrap: wrap;">
        @foreach($categories as $key => $meta)
            <a href="/news?category={{ $key }}"
               style="text-decoration:none; padding: 9px 18px; border-radius: 8px; font-size: 0.9rem; font-weight: 600; transition: all 0.2s;
               {{ $active === $key ? 'background:#2563EB; color:#fff; box-shadow:0 2px 8px rgba(37,99,235,0.3);' : 'background:#F1F5FB; color:#4B5563; border:1.5px solid #D1D9EF;' }}">
                {{ $meta['icon'] }} {{ $meta['label'] }}
            </a>
        @endforeach
    </div>

    <!-- Active category news grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
        @forelse($news as $article)
            @include('partials.news-card', ['article' => $article])
        @empty
            <p style="grid-column: 1 / -1; text-align: center; color: #6B7280; padding: 40px;">No news available for this category right now.</p>
        @endforelse
    </div>
</div>
@endsection
