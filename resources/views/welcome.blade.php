@extends('layouts.app')
@section('content')
<style>
    /* Vanilla CSS Custom Styling */
    :root {
        --color-primary: #2563EB;
        --color-primary-hover: #1D4ED8;
        --color-secondary: #0ea5e9;
        --color-dark: #0f172a;
        --color-light: #f8fafc;
        --color-text: #334155;
        --color-text-muted: #64748b;
        --border-color: #e2e8f0;
        --glass-bg: rgba(255, 255, 255, 0.8);
    }
    
    body {
        margin: 0;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        background-color: var(--color-light);
        color: var(--color-text);
    }
    .hero-section {
        position: relative;
        padding: 120px 20px 80px;
        background: linear-gradient(135deg, #f0f4f8 0%, #ffffff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .hero-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 60px;
        position: relative;
        z-index: 2;
    }
    
    .hero-text {
        flex: 1;
        text-align: left;
    }
    .ai-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 16px;
        background: rgba(37, 99, 235, 0.1);
        color: var(--color-primary);
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 24px;
        border: 1px solid rgba(37, 99, 235, 0.2);
    }
    .ai-badge-dot {
        width: 8px;
        height: 8px;
        background-color: var(--color-primary);
        border-radius: 50%;
        margin-right: 8px;
        animation: pulseDot 2s infinite;
    }
    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        color: var(--color-dark);
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -1px;
    }
    .hero-title-highlight {
        background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .hero-description {
        font-size: 1.25rem;
        color: var(--color-text-muted);
        line-height: 1.6;
        margin-bottom: 40px;
        max-width: 540px;
    }
    .cta-group {
        display: flex;
        gap: 16px;
    }
    .btn-custom-primary, .btn-custom-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 16px 32px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-custom-primary {
        background-color: var(--color-primary);
        color: white;
        box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.4);
    }
    .btn-custom-primary:hover {
        background-color: var(--color-primary-hover);
        transform: translateY(-3px);
        box-shadow: 0 15px 35px -5px rgba(37, 99, 235, 0.5);
    }
    .btn-custom-outline {
        background-color: transparent;
        color: var(--color-primary);
        border: 2px solid var(--color-primary);
    }
    .btn-custom-outline:hover {
        background-color: rgba(37, 99, 235, 0.05);
        transform: translateY(-3px);
    }
    .hero-image-wrapper {
        flex: 1;
        position: relative;
    }
    .hero-image {
        width: 100%;
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        border: 4px solid white;
        transition: transform 0.5s ease;
    }
    .hero-image-wrapper:hover .hero-image {
       transform: scale(1.02);
    }

   
    /* Features Section */
    .features-section {
        padding: 100px 20px;
        background-color: white;
    }
    .section-header {
        text-align: center;
        margin-bottom: 60px;
    }
    .section-header h2 {
        font-size: 2.5rem;
        color: var(--color-dark);
        margin-bottom: 16px;
        font-weight: 800;
    }
    .section-header p {
        font-size: 1.1rem;
        color: var(--color-text-muted);
        max-width: 600px;
        margin: 0 auto;
    }
    .features-grid {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
    }
    .feature-card {
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 40px 30px;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        background: white;
    }
    .feature-card:hover::before {
        transform: scaleX(1);
    }
    .feature-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        background: rgba(37, 99, 235, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 24px;
        transition: transform 0.3s ease;
    }
    .feature-card:hover .feature-icon {
        transform: scale(1.1);
    }
    .feature-card h3 {
        font-size: 1.4rem;
        color: var(--color-dark);
        margin-bottom: 16px;
        font-weight: 700;
    }
    .feature-card p {
        color: var(--color-text-muted);
        line-height: 1.6;
        font-size: 1rem;
    }
    /* Stats Section */
    .stats-section {
        background-color: var(--color-dark);
        padding: 80px 20px;
        position: relative;
        border-top: 4px solid var(--color-primary);
    }
    .stats-grid {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
        text-align: center;
    }
    .stat-item h2 {
        font-size: 3.5rem;
        font-weight: 800;
        background: linear-gradient(90deg, #60a5fa, #22d3ee);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 0 0 8px 0;
    }
    .stat-item p {
        color: #94a3b8;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: 600;
        margin: 0;
    }
    /* Animations */
    @keyframes floatY {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }
    @keyframes pulseDot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.2); }
    }
    .animate-fade-in {
        animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    /* Responsive */
    @media (max-width: 992px) {
        .hero-container {
            flex-direction: column;
            text-align: center;
        }
        .hero-text { text-align: center; }
        .hero-title { font-size: 3rem; }
        .hero-description { margin: 0 auto 30px; }
        .cta-group { justify-content: center; }
        .trust-badge-float { left: 50%; transform: translateX(-50%); bottom: -30px; animation: none; }
        .stats-grid { grid-template-columns: 1fr; gap: 50px; }
    }
</style>
<div class="hero-section">
    <div class="hero-container animate-fade-in">
        <div class="hero-text">
            <div class="ai-badge">
                <span class="ai-badge-dot"></span>
                {{ __('AI-Powered Fact Checking') }}
            </div>
            <h1 class="hero-title">
                {!! nl2br(e(__('Verify News with AI'))) !!} <br>
                <span class="hero-title-highlight">{{ __('Before You Believe It') }}</span>
            </h1>
            <p class="hero-description">
                {{ __('Detect Fake News Instantly Using Artificial Intelligence. Protect yourself from misinformation with our enterprise-grade analysis engine.') }}
            </p>
            <div class="cta-group">
                <a href="/user/analyze" class="btn-custom-primary">{{ __('Analyze News') }}</a>
                <a href="/user/news" class="btn-custom-outline">{{ __('Explore Live News') }}</a>
            </div>
        </div>
        <div class="hero-image-wrapper">
            <img src="{{ asset('images/hero.jpg') }}" alt="AI News Detection" class="hero-image">
        </div>
    </div>
</div>
<div class="features-section">
    <div class="section-header animate-fade-in" style="animation-delay: 0.2s;">
        <h2>{{ __('Powerful AI Features') }}</h2>
        <p>{{ __('Our comprehensive suite of tools helps you navigate the modern information landscape with confidence.') }}</p>
    </div>
    <div class="features-grid">
        <div class="feature-card animate-fade-in" style="animation-delay: 0.3s;">
            <div class="feature-icon">🔗</div>
            <h3>{{ __('URL Verification') }}</h3>
            <p>{{ __('Paste any news URL and our AI will scrape, contextualize, and analyze the content instantly to determine authenticity.') }}</p>
        </div>
        <div class="feature-card animate-fade-in" style="animation-delay: 0.4s;">
            <div class="feature-icon">📝</div>
            <h3>{{ __('Text Verification') }}</h3>
            <p>{{ __('Paste suspicious text messages, WhatsApp forwards, or social media posts for immediate real-time fact-checking.') }}</p>
        </div>
        <div class="feature-card animate-fade-in" style="animation-delay: 0.5s;">
            <div class="feature-icon">🖼️</div>
            <h3>{{ __('Image Analysis (OCR)') }}</h3>
            <p>{{ __('Upload screenshots of articles or memes. We extract the embedded text and verify its original source and authenticity.') }}</p>
        </div>
    </div>
</div>
<div class="stats-section">
    <div class="stats-grid">
        <div class="stat-item animate-fade-in" style="animation-delay: 0.2s;">
            <h2>1M+</h2>
            <p>{{ __('News Verified') }}</p>
        </div>
        <div class="stat-item animate-fade-in" style="animation-delay: 0.4s;">
            <h2>98%</h2>
            <p>{{ __('Accuracy Rate') }}</p>
        </div>
        <div class="stat-item animate-fade-in" style="animation-delay: 0.6s;">
            <h2>500K+</h2>
            <p>{{ __('Fake News Detected') }}</p>
        </div>
    </div>
</div>
@endsection
