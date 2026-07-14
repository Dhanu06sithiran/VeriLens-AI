@extends('layouts.app')

@section('content')
<div class="animate-fade-in" style="max-width: 820px; margin: 0 auto 50px auto;">

    <h1 style="color: #1E2D4E; text-align: center; font-size: 2.4rem; font-weight: 800; margin-bottom: 12px;">Cybersecurity Awareness</h1>
    <p style="text-align: center; color: #6B7280; margin-bottom: 40px; font-size: 1.05rem; line-height: 1.7;">Learn how to spot fake news and protect yourself from misinformation.</p>

    <div class="glass-panel" style="padding: 40px; margin-bottom: 28px; border-left: 5px solid #2563EB;">
        <h3 style="color: #1E2D4E; margin-bottom: 16px; font-size: 1.3rem; font-weight: 700;">📖 What is Fake News?</h3>
        <p style="color: #4B5563; line-height: 1.8; margin-bottom: 16px; font-size: 1rem;">
            Fake news is false or misleading information presented as news. It often aims to damage the reputation of a person or entity, or to generate advertising revenue by driving web traffic with sensationalist headlines.
        </p>
        <h4 style="color: #1E2D4E; margin-bottom: 12px; font-size: 1rem; font-weight: 600;">Tips to Identify Misinformation:</h4>
        <ul style="color: #4B5563; line-height: 1.9; margin-left: 20px; font-size: 0.95rem;">
            <li>Check the source: Ensure the URL looks legitimate and belongs to a credible organization.</li>
            <li>Read beyond the headline: Sensational headlines often misrepresent the actual content.</li>
            <li>Check the author and date: Old news is sometimes recirculated out of context.</li>
            <li>Consult experts: Use our AI Verification tool to analyze linguistic patterns instantly.</li>
        </ul>
    </div>

    @if($posts && count($posts) > 0)
        <h3 style="color: #1E2D4E; margin-bottom: 20px; margin-top: 36px; font-size: 1.3rem; font-weight: 700;">📚 Latest Educational Posts</h3>
        @foreach($posts as $post)
            <div class="glass-panel" style="padding: 30px; margin-bottom: 20px;">
                <h4 style="color: #1E2D4E; margin-bottom: 12px; font-size: 1.05rem; font-weight: 600;">{{ $post->title }}</h4>
                <p style="color: #4B5563; line-height: 1.7; font-size: 0.95rem;">{{ $post->content }}</p>
                <div style="font-size: 0.8rem; color: #9CA3AF; margin-top: 14px;">Published on {{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}</div>
            </div>
        @endforeach
    @endif
</div>
@endsection
