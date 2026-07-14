@extends('layouts.app')

@section('content')
<div class="animate-fade-in" style="max-width: 900px; margin: 0 auto 50px auto;">

    <!-- Hero -->
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="color: #1E2D4E; font-size: 2.4rem; font-weight: 800; margin-bottom: 12px;">About VeriLens AI</h1>
        <p style="color: #6B7280; font-size: 1.05rem; line-height: 1.7; max-width: 640px; margin: 0 auto;">
            VeriLens AI is an AI-powered platform built to help everyday readers tell real news from fake news — instantly, and in the exact format they actually receive it in.
        </p>
    </div>

    <!-- Mission -->
    <div class="glass-panel" style="padding: 36px; margin-bottom: 26px; border-left: 5px solid #2563EB;">
        <h3 style="color: #1E2D4E; margin-bottom: 14px; font-size: 1.3rem; font-weight: 700;">🎯 Our Mission</h3>
        <p style="color: #4B5563; line-height: 1.8; font-size: 1rem;">
            Misinformation spreads faster than the truth, often through forwarded links, screenshots, and copied text rather than through verified news sources. Our mission is to remove the effort barrier from fact-checking &mdash; giving anyone the ability to paste a link, paste text, or upload a screenshot, and get a clear, AI-backed answer to the question: <em>"Is this news real?"</em>
        </p>
    </div>

    <!-- How it works -->
    <div class="glass-panel" style="padding: 36px; margin-bottom: 26px;">
        <h3 style="color: #1E2D4E; margin-bottom: 20px; font-size: 1.3rem; font-weight: 700;">⚙️ How VeriLens AI Works</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
            <div style="text-align: center; padding: 18px;">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: #EFF4FF; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; font-size: 1.4rem;">1️⃣</div>
                <h4 style="color: #1E2D4E; font-size: 1rem; font-weight: 700; margin-bottom: 8px;">Submit</h4>
                <p style="color: #6B7280; font-size: 0.9rem; line-height: 1.6;">Paste a news URL, paste text directly, or upload a screenshot of a news post.</p>
            </div>
            <div style="text-align: center; padding: 18px;">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: #EFF4FF; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; font-size: 1.4rem;">2️⃣</div>
                <h4 style="color: #1E2D4E; font-size: 1rem; font-weight: 700; margin-bottom: 8px;">AI Analyzes</h4>
                <p style="color: #6B7280; font-size: 0.9rem; line-height: 1.6;">Our AI engine reads the content (using OCR for images) and evaluates it for signs of misinformation.</p>
            </div>
            <div style="text-align: center; padding: 18px;">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: #EFF4FF; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; font-size: 1.4rem;">3️⃣</div>
                <h4 style="color: #1E2D4E; font-size: 1rem; font-weight: 700; margin-bottom: 8px;">Get Your Verdict</h4>
                <p style="color: #6B7280; font-size: 0.9rem; line-height: 1.6;">Receive a Real/Fake verdict with a confidence score and explanation, saved to your history.</p>
            </div>
        </div>
    </div>

    <!-- Key features -->
    <div class="glass-panel" style="padding: 36px; margin-bottom: 26px;">
        <h3 style="color: #1E2D4E; margin-bottom: 20px; font-size: 1.3rem; font-weight: 700;">✨ What VeriLens AI Offers</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
            @php
                $features = [
                    ['🔗', 'URL Verification', 'Paste a news article link and we scrape and analyze its content automatically.'],
                    ['📝', 'Text Verification', 'Paste raw text copied from a message or social media post for instant analysis.'],
                    ['🖼️', 'Image Verification', 'Upload a screenshot; our OCR engine extracts the text before AI analysis.'],
                    ['📰', 'Live News Portal', 'Browse trending, categorized news — Latest, Top Stories, Local, Sports, World, and Business.'],
                    ['🌐', 'Multilingual', 'Fully usable in English, Tamil, and Sinhala.'],
                    ['🛡️', 'Admin Oversight', 'An administrator can review registered users and submitted news, and remove entries when necessary.'],
                ];
            @endphp
            @foreach($features as [$icon, $title, $desc])
                <div style="padding: 18px; border: 1px solid #EEF2FA; border-radius: 12px;">
                    <div style="font-size: 1.5rem; margin-bottom: 10px;">{{ $icon }}</div>
                    <h4 style="color: #1E2D4E; font-size: 0.98rem; font-weight: 700; margin-bottom: 6px;">{{ $title }}</h4>
                    <p style="color: #6B7280; font-size: 0.88rem; line-height: 1.6;">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Technology -->
    <div class="glass-panel" style="padding: 36px; margin-bottom: 26px;">
        <h3 style="color: #1E2D4E; margin-bottom: 18px; font-size: 1.3rem; font-weight: 700;">🧰 Built With</h3>
        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
            @foreach(['Laravel (PHP)', 'MySQL', 'AI Language Models', 'OCR', 'JavaScript'] as $tech)
                <span style="background: #EFF4FF; color: #2563EB; padding: 7px 16px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">{{ $tech }}</span>
            @endforeach
        </div>
    </div>

    <!-- CTA -->
    <div class="glass-panel" style="padding: 36px; text-align: center; background: linear-gradient(135deg, #2563EB, #1E40AF);">
        <h3 style="color: #fff; font-size: 1.3rem; font-weight: 700; margin-bottom: 10px;">Ready to check a news article?</h3>
        <p style="color: #DBEAFE; font-size: 0.95rem; margin-bottom: 20px;">Create a free account and start verifying news in seconds.</p>
        <a href="/register" class="btn-primary" style="text-decoration: none; padding: 12px 30px; background: #fff; color: #2563EB; display: inline-block; font-weight: 700;">Get Started</a>
    </div>

</div>
@endsection
