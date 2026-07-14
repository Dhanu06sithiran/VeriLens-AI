@extends('layouts.admin')

@section('header_title', 'Analysis Details')

@section('content')
<div class="animate-fade-in">
    <div class="admin-card" style="padding: 24px;">
        <h3 style="margin: 0; font-size: 1.2rem; color: var(--admin-dark);">Analysis Result</h3>
        <p style="margin-top: 4px; color: #64748b;">Details of the selected analysis.</p>
        <table class="admin-table" style="margin-top: 16px;">
            <tr><th>User</th><td>{{ $analysis->user_name }} ({{ $analysis->user_email }})</td></tr>
            <tr><th>Type</th><td style="text-transform: capitalize;">{{ $analysis->input_type }}</td></tr>
            <tr><th>Result</th><td>
                @if($analysis->result_status === 'real')
                    <span class="badge badge-success">Real</span>
                @elseif($analysis->result_status === 'fake')
                    <span class="badge badge-danger">Fake</span>
                @else
                    <span class="badge badge-warning">Uncertain</span>
                @endif
            </td></tr>
            <tr><th>Confidence</th><td>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div style="flex: 1; height: 6px; background: #e2e8f0; border-radius: 4px; overflow: hidden; width: 60px;">
                        <div style="height: 100%; width: {{ $analysis->confidence_level }}%; background: var(--admin-primary);"></div>
                    </div>
                    <span style="font-size: 0.8rem; font-weight: 600; color: #475569;">{{ $analysis->confidence_level }}%</span>
                </div>
            </td></tr>
            <tr><th>Created At</th><td>{{ \Carbon\Carbon::parse($analysis->created_at)->format('M d, Y H:i') }}</td></tr>
            <tr><th>Input</th><td>{{ $analysis->input ?? 'N/A' }}</td></tr>
        </table>
        <div style="margin-top: 24px;">
            <a href="{{ route('admin.analyses') }}" style="color: var(--admin-primary); text-decoration: none; font-weight: 600;">← Back to Analyses</a>
        </div>
    </div>
</div>
@endsection
