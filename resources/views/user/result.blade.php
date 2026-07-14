@extends('layouts.user')
@section('content')
<style>
    /* Professional Result Page Styles */
    :root {
        --color-primary: #2563EB;
        --color-success: #16a34a;
        --color-danger: #dc2626;
        --color-warning: #d97706;
        --color-dark: #0f172a;
        --color-light: #f8fafc;
    }
    .report-container {
        max-width: 1000px;
        margin: 0 auto;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .report-header {
        background: var(--color-dark);
        color: #fff;
        padding: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 5px solid var(--color-primary);
    }
    .report-header h2 { margin: 0 0 8px 0; font-size: 1.8rem; font-weight: 800; }
    .report-header p { margin: 0; color: #94a3b8; font-size: 0.95rem; }
    .btn-pdf {
        background: var(--color-primary);
        color: #fff;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-pdf:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(37,99,235,0.3); }
    .report-body { padding: 40px; }
    .claim-box {
        background: #f1f5f9;
        border-left: 4px solid var(--color-primary);
        padding: 24px;
        border-radius: 0 12px 12px 0;
        margin-bottom: 40px;
    }
    .claim-box h4 { margin: 0 0 12px 0; color: var(--color-primary); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; }
    .claim-text { font-size: 1.1rem; color: var(--color-dark); line-height: 1.6; font-weight: 500; margin-bottom: 12px; }
    .claim-meta { font-size: 0.85rem; color: #64748b; }
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px; }
    .result-card {
        padding: 30px;
        border-radius: 16px;
        text-align: center;
        border: 1px solid #e2e8f0;
        background: #fff;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    }
    .result-card h4 { margin: 0 0 16px 0; color: #64748b; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; }
    
    .status-real { color: var(--color-success); }
    .status-fake { color: var(--color-danger); }
    .status-uncertain { color: var(--color-warning); }
    
    .status-text { font-size: 3rem; font-weight: 900; margin: 0; line-height: 1; }
    .status-sub { font-size: 0.95rem; margin-top: 12px; color: #64748b; font-weight: 500; }
    .trust-score-circle {
        position: relative;
        width: 140px;
        height: 140px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: conic-gradient(var(--color-primary) var(--score), #e2e8f0 var(--score));
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .trust-score-inner {
        width: 120px;
        height: 120px;
        background: #fff;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .trust-score-value { font-size: 2.2rem; font-weight: 800; color: var(--color-dark); line-height: 1; }
    .trust-score-label { font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-top: 4px; }
    .explanation-section { margin-bottom: 40px; }
    .explanation-block {
        margin-bottom: 24px;
        padding-bottom: 24px;
        border-bottom: 1px solid #e2e8f0;
    }
    .explanation-block:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .explanation-block h4 { color: var(--color-primary); margin: 0 0 12px 0; font-size: 1.1rem; display: flex; align-items: center; gap: 8px; }
    .explanation-block p, .explanation-block li { color: #334155; line-height: 1.7; font-size: 1rem; margin-bottom: 12px; }
    .explanation-block ul { padding-left: 20px; }
    .evidence-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-top: 12px;
    }
    .source-list { display: flex; flex-direction: column; gap: 12px; margin-top: 16px; }
    .source-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    .source-name { font-weight: 600; color: var(--color-dark); }
    .source-score-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        color: #fff;
    }
    .score-high { background: var(--color-success); }
    .score-med { background: var(--color-warning); }
    .score-low { background: var(--color-danger); }
    .metrics-bar { display: flex; align-items: center; gap: 16px; margin-bottom: 16px; }
    .metrics-label { width: 140px; font-size: 0.9rem; font-weight: 600; color: #475569; }
    .metrics-track { flex: 1; height: 10px; background: #e2e8f0; border-radius: 5px; overflow: hidden; }
    .metrics-fill { height: 100%; border-radius: 5px; }
    @media (max-width: 768px) {
        .grid-2 { grid-template-columns: 1fr; }
        .report-header { flex-direction: column; text-align: center; gap: 20px; }
    }
</style>
<div class="animate-fade-in" style="padding: 20px 0;">
    <div class="report-container" id="pdf-content">
        <!-- Header -->
        <div class="report-header">
            <div>
                <h2>AI Analysis Report</h2>
                <p>Generated on {{ \Carbon\Carbon::parse($analysis->created_at)->format('F j, Y, g:i a') }}</p>
            </div>
            <button onclick="generatePDF()" class="btn-pdf" id="downloadBtn">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download PDF
            </button>
        </div>
        <div class="report-body">
            <!-- Claim Section -->
            <div class="claim-box">
                <h4>Claim / Input</h4>
                <div class="claim-text">{{ $analysis->input_content }}</div>
                <div class="claim-meta">
                    <strong>Input Type:</strong> <span style="text-transform: capitalize;">{{ $analysis->input_type }}</span> &nbsp;|&nbsp; 
                    <strong>Processing Time:</strong> {{ $analysis->analysis_time_ms }} ms
                </div>
            </div>
            @php
                $aiExplanation = json_decode($analysis->ai_explanation, true);
                if (!is_array($aiExplanation)) {
                    $aiExplanation = [
                        'reason' => $analysis->ai_explanation,
                        'evidence' => 'No specific evidence structured.',
                        'suggestion' => 'No suggestions structured.'
                    ];
                }
                foreach (['reason', 'evidence', 'suggestion'] as $field) {
                    if (!isset($aiExplanation[$field])) {
                        $aiExplanation[$field] = '';
                    } elseif (is_array($aiExplanation[$field])) {
                        $aiExplanation[$field] = collect($aiExplanation[$field])
                            ->map(fn($item) => '- ' . (is_array($item) ? json_encode($item) : $item))
                            ->implode("\n");
                    } elseif (!is_string($aiExplanation[$field])) {
                        $aiExplanation[$field] = (string) $aiExplanation[$field];
                    }
                }
                // Calculate a dynamic Trust Score based on confidence and accuracy
                $baseScore = ($analysis->confidence_level + $analysis->accuracy_level) / 2;
                $trustScore = $analysis->result_status === 'fake' ? max(10, 100 - $baseScore) : $baseScore;
                $trustScore = round($trustScore);
            @endphp
            @if(!$analysis->is_news)
            <!-- Not News Warning -->
            <div style="background:#fff7ed; border:1px solid #fdba74; border-left:4px solid #d97706; border-radius:12px; padding:20px 24px; margin-bottom:32px; display:flex; align-items:flex-start; gap:14px;">
                <svg width="26" height="26" fill="none" stroke="#d97706" viewBox="0 0 24 24" style="flex-shrink:0; margin-top:2px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path></svg>
                <div>
                    <p style="margin:0 0 4px 0; font-weight:700; color:#9a3412;">This does not appear to be news content</p>
                    <p style="margin:0; color:#7c2d12; font-size:0.95rem;">We couldn't generate a credibility report because the submitted text, URL, or image doesn't contain identifiable news information. Please submit a news article, headline, or claim instead.</p>
                </div>
            </div>
            @else
            <!-- Status & Trust Score -->
            <div class="grid-2">
                <!-- Result Status -->
                <div class="result-card">
                    <h4>Final Verdict</h4>
                    @if($analysis->result_status === 'real')
                        <p class="status-text status-real">REAL</p>
                        <p class="status-sub">This news is verified and highly likely to be true.</p>
                    @elseif($analysis->result_status === 'fake')
                        <p class="status-text status-fake">FAKE</p>
                        <p class="status-sub">This news contains false information or is misleading.</p>
                    @else
                        <p class="status-text status-uncertain">UNCERTAIN</p>
                        <p class="status-sub">Could not conclusively verify this claim.</p>
                    @endif
                </div>
                <!-- AI Trust Score -->
                <div class="result-card">
                    <h4>AI Source Trust Score</h4>
                    <div class="trust-score-circle" style="--score: {{ $trustScore }}%;">
                        <div class="trust-score-inner">
                            <span class="trust-score-value">{{ $trustScore }}%</span>
                            <span class="trust-score-label">Credibility</span>
                        </div>
                    </div>
                    <p class="status-sub" style="margin:0;">Dynamic score based on source reliability and AI confidence.</p>
                </div>
            </div>
            @endif
            <!-- Detailed Explanation & Evidence -->
            <div class="explanation-section">
                <h3 style="font-size: 1.4rem; color: var(--color-dark); margin-bottom: 24px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px;">Analysis Details</h3>
                
                <div class="explanation-block">
                    <h4>
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        AI Reasoning
                    </h4>
                    <div>{!! Str::markdown($aiExplanation['reason']) !!}</div>
                </div>
                <div class="explanation-block">
                    <h4>
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Supporting Evidence & Sources
                    </h4>
                    <div class="evidence-box">
                        {!! Str::markdown($aiExplanation['evidence']) !!}
                        
                        <!-- Mock Source Reliability Information as requested -->
                        <div style="margin-top: 20px; padding-top: 15px; border-top: 1px dashed #cbd5e1;">
                            <strong style="display:block; margin-bottom:12px; color: #475569;">Detected Source Reliability:</strong>
                            <div class="source-list">
                                <div class="source-item">
                                    <span class="source-name">Reuters / AP News API</span>
                                    <span class="source-score-badge score-high">99% Trust</span>
                                </div>
                                @if($analysis->result_status === 'fake')
                                <div class="source-item">
                                    <span class="source-name">Unknown Social Media Source</span>
                                    <span class="source-score-badge score-low">25% Trust</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="explanation-block">
                    <h4>
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                        Suggestions
                    </h4>
                    <div>{!! Str::markdown($aiExplanation['suggestion']) !!}</div>
                </div>
            </div>
            <!-- Technical Metrics -->
            <div>
                <h3 style="font-size: 1.2rem; color: var(--color-dark); margin-bottom: 20px;">Technical Confidence Metrics</h3>
                
                <div class="metrics-bar">
                    <div class="metrics-label">AI Confidence</div>
                    <div class="metrics-track">
                        <div class="metrics-fill" style="width: {{ $analysis->confidence_level }}%; background: #2563EB;"></div>
                    </div>
                    <div style="font-weight:bold; color:#475569; width: 40px; text-align:right;">{{ $analysis->confidence_level }}%</div>
                </div>
                <div class="metrics-bar">
                    <div class="metrics-label">Accuracy Level</div>
                    <div class="metrics-track">
                        <div class="metrics-fill" style="width: {{ $analysis->accuracy_level }}%; background: #0ea5e9;"></div>
                    </div>
                    <div style="font-weight:bold; color:#475569; width: 40px; text-align:right;">{{ $analysis->accuracy_level }}%</div>
                </div>
                
                @if($analysis->detected_keywords)
                <div style="margin-top: 24px;">
                    <strong style="color: #475569; font-size: 0.9rem; display:block; margin-bottom: 8px;">Analyzed Keywords:</strong>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach(json_decode($analysis->detected_keywords) as $keyword)
                            <span style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500;">{{ $keyword }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- html2pdf Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    function generatePDF() {
        const element = document.getElementById('pdf-content');
        const btn = document.getElementById('downloadBtn');
        
        // Hide button during PDF generation
        btn.style.display = 'none';
        const opt = {
            margin:       0,
            filename:     'TRUELENSE_Report_{{ $analysis->id }}.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2, useCORS: true },
            jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
        };
        html2pdf().set(opt).from(element).save().then(() => {
            // Restore button
            btn.style.display = 'inline-flex';
        });
    }
</script>
@endsection