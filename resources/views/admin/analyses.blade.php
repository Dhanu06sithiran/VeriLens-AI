@extends('layouts.admin')

@section('header_title', 'Analysis History')

@section('content')
<div class="animate-fade-in">

    @if(session('success'))
        <div style="background:#DCFCE7; color:#166534; padding:12px 20px; border-radius:8px; margin-bottom:16px; font-size:0.9rem; font-weight:500;">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-card">
        <div style="padding: 24px; border-bottom: 1px solid var(--admin-border);">
            <h3 style="margin: 0; font-size: 1.1rem; color: var(--admin-dark);">Global Analysis History</h3>
            <p style="margin: 4px 0 0 0; font-size: 0.85rem; color: #64748b;">View all news fact-check requests submitted by users across the platform.</p>
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Type</th>
                    <th>Result</th>
                    <th>Confidence</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($analyses as $analysis)
                <tr>
                    <td>
                        <div style="font-weight: 600;">{{ $analysis->user_name }}</div>
                        <div style="font-size: 0.8rem; color: #64748b;">{{ $analysis->user_email }}</div>
                    </td>
                    <td style="text-transform: capitalize;">{{ $analysis->input_type }}</td>
                    <td>
                        @if($analysis->result_status === 'real')
                            <span class="badge badge-success">Real</span>
                        @elseif($analysis->result_status === 'fake')
                            <span class="badge badge-danger">Fake</span>
                        @else
                            <span class="badge badge-warning">Uncertain</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="flex: 1; height: 6px; background: #e2e8f0; border-radius: 4px; overflow: hidden; width: 60px;">
                                <div style="height: 100%; width: {{ $analysis->confidence_level }}%; background: var(--admin-primary);"></div>
                            </div>
                            <span style="font-size: 0.8rem; font-weight: 600; color: #475569;">{{ $analysis->confidence_level }}%</span>
                        </div>
                    </td>
                    <td style="color: #64748b; font-size: 0.85rem;">{{ \Carbon\Carbon::parse($analysis->created_at)->format('M d, Y H:i') }}</td>
                    <td>
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <a href="{{ route('admin.analysis.show', $analysis->id) }}" style="color: var(--admin-primary); text-decoration: none; font-weight: 600; font-size: 0.85rem;">View</a>

                            <form action="{{ route('admin.analysis.delete', $analysis->id) }}" method="POST" onsubmit="return confirm('இந்த analysis record-ஐ நிரந்தரமா delete பண்ணணுமா?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:none; border:none; color:#EF4444; font-weight:600; font-size:0.85rem; cursor:pointer; padding:0; font-family:inherit;">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div style="padding: 16px 24px; border-top: 1px solid var(--admin-border);">
            {{ $analyses->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<style>
    .pagination {
        list-style: none;
        display: flex;
        gap: 6px;
        padding: 0;
        margin: 0;
        justify-content: flex-end;
    }
    .pagination li {
        list-style: none;
    }
    .pagination li a,
    .pagination li span {
        display: inline-block;
        padding: 6px 12px;
        border: 1px solid var(--admin-border);
        border-radius: 6px;
        color: var(--admin-primary);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .pagination li.active span {
        background: var(--admin-primary);
        color: #fff;
        border-color: var(--admin-primary);
    }
    .pagination li.disabled span {
        color: #94a3b8;
        border-color: #e2e8f0;
    }
</style>
@endsection