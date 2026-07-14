@extends('layouts.user')

@section('content')
<div class="animate-fade-in">
    <h2 class="text-cyan mb-4">Analysis History</h2>
    
    @if(session('success'))
        <div style="background: rgba(22,163,74,0.08); border-left: 4px solid #16a34a; color: #16a34a; padding: 14px 18px; margin-bottom: 20px; border-radius: 8px; font-weight: 500;">
            {{ session('success') }}
        </div>
    @endif

    <div class="glass-panel" style="padding: 30px;">
        @if(count($history) > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid #E5EAF3; text-align: left;">
                        <th style="padding: 15px; color: #6B7280; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Method</th>
                        <th style="padding: 15px; color: #6B7280; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Content Sample</th>
                        <th style="padding: 15px; color: #6B7280; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Date</th>
                        <th style="padding: 15px; color: #6B7280; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Result</th>
                        <th style="padding: 15px; color: #6B7280; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($history as $item)
                    <tr style="border-bottom: 1px solid #F1F5FB;">
                        <td style="padding: 15px; text-transform: capitalize; color: #1E2D4E; font-weight: 500;">{{ $item->input_type }}</td>
                        <td style="padding: 15px; color: #4B5563; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->input_content }}</td>
                        <td style="padding: 15px; color: #6B7280;">{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y h:i A') }}</td>
                        <td style="padding: 15px;">
                            @if($item->result_status === 'real')
                                <span style="background: rgba(74, 222, 128, 0.2); color: #4ade80; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem;">Real</span>
                            @elseif($item->result_status === 'fake')
                                <span style="background: rgba(255, 107, 107, 0.2); color: #ff6b6b; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem;">Fake</span>
                            @else
                                <span style="background: rgba(250, 204, 21, 0.2); color: #facc15; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem;">Uncertain</span>
                            @endif
                        </td>
                        <td style="padding: 15px; display: flex; gap: 10px; align-items: center;">
                            <a href="/user/result/{{ $item->id }}" class="btn-outline" style="text-decoration: none; font-size: 0.8rem; padding: 5px 10px;">View</a>
                            <form action="/user/history/{{ $item->id }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-outline" style="border-color: #ff6b6b; color: #ff6b6b; font-size: 0.8rem; padding: 5px 10px; cursor: pointer;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 20px; display: flex; justify-content: center; gap: 10px;">
                <!-- Manual basic pagination as Laravel default needs tailwind setup -->
                @if($history->currentPage() > 1)
                    <a href="{{ $history->previousPageUrl() }}" class="btn-outline">Previous</a>
                @endif
                @if($history->hasMorePages())
                    <a href="{{ $history->nextPageUrl() }}" class="btn-outline">Next</a>
                @endif
            </div>
        @else
            <p style="color: #6B7280; text-align: center; padding: 40px 0;">No history found.</p>
        @endif
    </div>
</div>
@endsection
