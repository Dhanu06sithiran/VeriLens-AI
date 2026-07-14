{{-- Single news card. Expects $article (array) and optional $verifyUrl base --}}
<div class="glass-panel" style="display: flex; flex-direction: column;">
    @if(!empty($article['urlToImage']))
        <div style="height: 150px; background-image: url('{{ $article['urlToImage'] }}'); background-size: cover; background-position: center; border-top-left-radius: 16px; border-top-right-radius: 16px;"></div>
    @else
        <div style="height: 150px; background: linear-gradient(135deg, #EFF6FF, #DBEAFE); border-top-left-radius: 16px; border-top-right-radius: 16px; display: flex; align-items: center; justify-content: center;">
            <span style="color: #2563EB; font-size: 2rem;">📰</span>
        </div>
    @endif
    <div style="padding: 20px; flex: 1; display: flex; flex-direction: column;">
        <h4 style="margin-bottom: 10px; color: #1E2D4E; font-size: 1rem; line-height: 1.4; font-weight: 600;">{{ $article['title'] ?? 'No Title' }}</h4>
        <p style="color: #4B5563; font-size: 0.9rem; margin-bottom: 15px; flex: 1; line-height: 1.5;">{{ Str::limit($article['description'] ?? '', 120) }}</p>
        <div style="display: flex; justify-content: space-between; font-size: 0.8rem; color: #9CA3AF; margin-bottom: 18px;">
            <span>{{ $article['source']['name'] ?? 'Unknown' }}</span>
            <span>{{ isset($article['publishedAt']) ? \Carbon\Carbon::parse($article['publishedAt'])->format('d-m-Y') : '' }}</span>
        </div>
        <a href="/user/analyze?url={{ urlencode($article['url'] ?? '') }}" class="btn-primary" style="text-decoration: none; text-align: center; width: 100%;">Verify News</a>
    </div>
</div>
