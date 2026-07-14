@extends('layouts.user')

@section('content')
@php
    $lang = $lang ?? 'en';
    $langNames = ['en' => 'English', 'ta' => 'தமிழ்', 'si' => 'සිංහල'];
@endphp

<div class="animate-fade-in" style="margin-bottom: 50px;">

    <div class="glass-panel" style="padding: 0 24px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; border-radius: 12px 12px 0 0; overflow:hidden;">
        <span style="font-size: 1.5rem; font-weight: 800; color: #2563EB; padding: 16px 0;">Live News Portal</span>

        <div style="position:relative; padding: 12px 0;" id="lang-dropdown-wrap">
            <button id="lang-dropdown-btn" type="button"
                style="background:#F1F5FB; border:1.5px solid #D1D9EF; color:#2563EB; font-size:0.85rem; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:6px; padding:7px 14px; border-radius:6px;">
                {{ $langNames[$lang] ?? 'English' }} <span style="font-size:0.7rem;">▾</span>
            </button>
            <div id="lang-dropdown-menu" style="display:none; position:absolute; right:0; top:100%; margin-top:4px; background:#fff; min-width:140px; box-shadow:0 6px 18px rgba(37,99,235,0.15); border:1px solid #D1D9EF; border-radius:8px; overflow:hidden; z-index:50;">
                <a href="/user/news?category={{ $active }}&lang=en" style="display:block; padding:10px 16px; text-decoration:none; font-size:0.85rem; font-weight:500; color:{{ $lang==='en' ? '#fff' : '#4B5563' }}; background:{{ $lang==='en' ? '#2563EB' : '#fff' }};">English</a>
                <a href="/user/news?category={{ $active }}&lang=ta" style="display:block; padding:10px 16px; text-decoration:none; font-size:0.85rem; font-weight:500; color:{{ $lang==='ta' ? '#fff' : '#4B5563' }}; background:{{ $lang==='ta' ? '#2563EB' : '#fff' }};">தமிழ்</a>
                <a href="/user/news?category={{ $active }}&lang=si" style="display:block; padding:10px 16px; text-decoration:none; font-size:0.85rem; font-weight:500; color:{{ $lang==='si' ? '#fff' : '#4B5563' }}; background:{{ $lang==='si' ? '#2563EB' : '#fff' }};">සිංහල</a>
            </div>
        </div>
    </div>

    <!-- Category buttons — clicking one loads ONLY that category's news -->
    <div style="display: flex; justify-content: center; gap: 10px; margin-bottom: 30px; flex-wrap: wrap;">
        @foreach($categories as $key => $meta)
            <a href="/user/news?category={{ $key }}&lang={{ $lang }}"
               style="text-decoration:none; padding: 9px 18px; border-radius: 8px; font-size: 0.9rem; font-weight: 600; transition: all 0.2s;
               {{ $active === $key ? 'background:#2563EB; color:#fff; box-shadow:0 2px 8px rgba(37,99,235,0.3);' : 'background:#F1F5FB; color:#4B5563; border:1.5px solid #D1D9EF;' }}">
                {{ $meta['icon'] }} {{ $meta['label'] }}
            </a>
        @endforeach
    </div>

    <!-- Active category news grid -->
    <div id="news-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin-bottom: 24px;">
        @forelse($news as $article)
            @include('partials.news-card', ['article' => $article])
        @empty
            <p style="grid-column: 1 / -1; text-align: center; color: #6B7280; padding: 40px;">No news available for this category right now.</p>
        @endforelse
    </div>

    <div style="display: flex; justify-content: center;">
        <button id="load-more-btn" type="button" class="btn-primary" style="padding: 11px 30px;">Load More</button>
        <span id="loading-indicator" style="display:none; align-items:center; gap:8px; color:#6B7280; font-size:0.9rem;">
            <span style="width:18px; height:18px; border:2.5px solid #D1D9EF; border-top-color:#2563EB; border-radius:50%; animation:spin 0.7s linear infinite; display:inline-block;"></span>
            Loading more news…
        </span>
    </div>
</div>

<style>@keyframes spin { to { transform: rotate(360deg); } }</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const langBtn = document.getElementById('lang-dropdown-btn');
    const langMenu = document.getElementById('lang-dropdown-menu');
    if (langBtn && langMenu) {
        langBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            langMenu.style.display = langMenu.style.display === 'block' ? 'none' : 'block';
        });
        document.addEventListener('click', function() { langMenu.style.display = 'none'; });
    }

    let page = 1;
    let loading = false;
    let noMore = false;
    const category = '{{ $active }}';
    const lang = '{{ $lang }}';
    const grid = document.getElementById('news-grid');
    const loadMoreBtn = document.getElementById('load-more-btn');
    const loadingIndicator = document.getElementById('loading-indicator');

    function cardHtml(article) {
        const title = article.title || 'No Title';
        const desc = article.description ? (article.description.length > 120 ? article.description.substring(0, 120) + '...' : article.description) : '';
        const source = (article.source && article.source.name) ? article.source.name : 'Unknown';
        const date = article.publishedAt ? new Date(article.publishedAt).toLocaleDateString('en-GB') : '';
        const url = article.url ? encodeURIComponent(article.url) : '';
        const img = article.urlToImage
            ? `<div style="height:150px; background-image:url('${article.urlToImage}'); background-size:cover; background-position:center; border-top-left-radius:16px; border-top-right-radius:16px;"></div>`
            : `<div style="height:150px; background:linear-gradient(135deg,#EFF6FF,#DBEAFE); border-top-left-radius:16px; border-top-right-radius:16px; display:flex; align-items:center; justify-content:center;"><span style="color:#2563EB; font-size:2rem;">📰</span></div>`;
        return `
            <div class="glass-panel" style="display:flex; flex-direction:column;">
                ${img}
                <div style="padding:20px; flex:1; display:flex; flex-direction:column;">
                    <h4 style="margin-bottom:10px; color:#1E2D4E; font-size:1rem; line-height:1.4; font-weight:600;">${title}</h4>
                    <p style="color:#4B5563; font-size:0.9rem; margin-bottom:15px; flex:1; line-height:1.5;">${desc}</p>
                    <div style="display:flex; justify-content:space-between; font-size:0.8rem; color:#9CA3AF; margin-bottom:18px;">
                        <span>${source}</span><span>${date}</span>
                    </div>
                    <a href="/user/analyze?url=${url}" class="btn-primary" style="text-decoration:none; text-align:center; width:100%;">Verify News</a>
                </div>
            </div>`;
    }

    async function loadMore() {
        if (loading || noMore) return;
        loading = true;
        page++;
        loadMoreBtn.style.display = 'none';
        loadingIndicator.style.display = 'flex';

        try {
            const res = await fetch(`/user/api/news?category=${category}&lang=${lang}&page=${page}`);
            const data = await res.json();
            if (data.news && data.news.length > 0) {
                data.news.forEach(a => grid.insertAdjacentHTML('beforeend', cardHtml(a)));
                loadMoreBtn.style.display = 'inline-block';
            } else {
                noMore = true;
                loadMoreBtn.textContent = 'No more news';
            }
        } catch (e) {
            loadMoreBtn.textContent = 'Error – Try Again';
            loadMoreBtn.style.display = 'inline-block';
        }
        loadingIndicator.style.display = 'none';
        loading = false;
    }

    if (loadMoreBtn) loadMoreBtn.addEventListener('click', loadMore);
});
</script>
@endsection
