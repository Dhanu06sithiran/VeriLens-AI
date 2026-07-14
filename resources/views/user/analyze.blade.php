@extends('layouts.user')

@section('content')
<div class="animate-fade-in">
    <h2 class="text-cyan mb-4">Analyze News</h2>
    <p class="text-light-gray" style="margin-bottom: 30px;">Choose a method below to verify the authenticity of a news article using VeriLens AI AI.</p>

    <div class="tabs" style="display: flex; gap: 10px; margin-bottom: 20px;">
        <button class="btn-primary tab-btn" onclick="openTab('url-tab')" id="defaultOpen">URL Analysis</button>
        <button class="btn-outline tab-btn" onclick="openTab('text-tab')">Text Analysis</button>
        <button class="btn-outline tab-btn" onclick="openTab('image-tab')">Image Analysis</button>
    </div>

    <!-- URL Tab -->
    <div id="url-tab" class="tab-content glass-panel" style="padding: 30px;">
        <h3 class="text-cyan mb-4">Verify by URL</h3>
        <form id="url-form" onsubmit="submitAnalysis(event, '/user/analyze/url', 'url-form')">
            @csrf
            <div class="form-group">
                <label class="form-label">News Article URL</label>
                <input type="url" name="url" class="form-control" placeholder="https://example.com/news/article" value="{{ request()->query('url') }}" required>
            </div>
            <button type="submit" class="btn-primary">Analyze URL</button>
        </form>
    </div>

    <!-- Text Tab -->
    <div id="text-tab" class="tab-content glass-panel" style="padding: 30px; display: none;">
        <h3 class="text-cyan mb-4">Verify by Text</h3>
        <form id="text-form" onsubmit="submitAnalysis(event, '/user/analyze/text', 'text-form')">
            @csrf
            <div class="form-group">
                <label class="form-label">Paste News Content</label>
                <textarea name="text" class="form-control" rows="6" placeholder="Paste the suspicious text here..." required minlength="10"></textarea>
            </div>
            <button type="submit" class="btn-primary">Analyze Text</button>
        </form>
    </div>

    <!-- Image Tab -->
    <div id="image-tab" class="tab-content glass-panel" style="padding: 30px; display: none;">
        <h3 class="text-cyan mb-4">Verify by Image (OCR)</h3>
        <form id="image-form" onsubmit="submitAnalysis(event, '/user/analyze/image', 'image-form')" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Upload Screenshot (JPEG, PNG)</label>
                <input type="file" name="image" class="form-control" accept="image/jpeg, image/png" required>
            </div>
            <button type="submit" class="btn-primary">Extract & Analyze</button>
        </form>
    </div>

    <!-- Loading overlay -->
    <div id="loading-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(241,245,251,0.92); backdrop-filter: blur(6px); z-index: 1000; justify-content: center; align-items: center; flex-direction: column;">
        <div class="spinner" style="width: 50px; height: 50px; border: 4px solid #D1D9EF; border-top: 4px solid #2563EB; border-radius: 50%; animation: spin 1s linear infinite;"></div>
        <h3 style="color: #1E2D4E; margin-top: 20px; font-weight: 700;">AI Processing...</h3>
        <p style="color: #6B7280; margin-top: 8px;">Scanning linguistic patterns and cross-referencing...</p>
    </div>
</div>

<style>
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>

<script>
    function openTab(tabName) {
        let i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tab-content");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tab-btn");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace("btn-primary", "btn-outline");
        }
        document.getElementById(tabName).style.display = "block";
        event.currentTarget.className = event.currentTarget.className.replace("btn-outline", "btn-primary");
    }

    async function submitAnalysis(e, url, formId) {
        e.preventDefault();
        const form = document.getElementById(formId);
        const formData = new FormData(form);
        
        document.getElementById('loading-overlay').style.display = 'flex';
        
        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const data = await response.json();
            if (response.ok && data.id) {
                window.location.href = `/user/result/${data.id}`;
            } else {
                alert('Analysis failed: ' + (data.message || 'Unknown error'));
                document.getElementById('loading-overlay').style.display = 'none';
            }
        } catch (error) {
            alert('A network error occurred.');
            document.getElementById('loading-overlay').style.display = 'none';
        }
    }
</script>
@endsection