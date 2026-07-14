@extends('layouts.user')
@section('content')
<div class="animate-fade-in">
    <h2 style="color: #1E2D4E; margin-bottom: 16px; font-size: 1.6rem; font-weight: 700;">Dashboard Overview</h2>
    <p style="color: #4B5563; margin-bottom: 30px;">Welcome back, <strong>{{ auth()->user()->name }}</strong>! Here is a summary of your recent analysis activity.</p>
    <div class="d-flex justify-between" style="gap: 20px; flex-wrap: wrap; margin-bottom: 40px;">
        <div class="glass-panel" style="flex: 1; min-width: 200px; padding: 25px; text-align: center; border-bottom: 4px solid var(--cyan);">
            <h1 style="font-size: 2.5rem; margin-bottom: 10px;">{{ $total }}</h1>
            <p style="color: var(--light-gray); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;">Total Analyses</p>
        </div>
        <div class="glass-panel" style="flex: 1; min-width: 200px; padding: 25px; text-align: center; border-bottom: 4px solid #4ade80;">
            <h1 style="font-size: 2.5rem; margin-bottom: 10px; color: #4ade80;">{{ $real }}</h1>
            <p style="color: var(--light-gray); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;">Real News</p>
        </div>
        <div class="glass-panel" style="flex: 1; min-width: 200px; padding: 25px; text-align: center; border-bottom: 4px solid #ff6b6b;">
            <h1 style="font-size: 2.5rem; margin-bottom: 10px; color: #ff6b6b;">{{ $fake }}</h1>
            <p style="color: var(--light-gray); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;">Fake News</p>
        </div>
        <div class="glass-panel" style="flex: 1; min-width: 200px; padding: 25px; text-align: center; border-bottom: 4px solid #facc15;">
            <h1 style="font-size: 2.5rem; margin-bottom: 10px; color: #facc15;">{{ $uncertain }}</h1>
            <p style="color: var(--light-gray); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;">Uncertain</p>
        </div>
    </div>
    <div class="glass-panel" style="padding: 30px;">
        <div class="d-flex justify-between align-center mb-4">
            <h3 class="text-cyan">Recent Activity</h3>
            <a href="/user/history" class="btn-outline" style="padding: 8px 16px; font-size: 0.9rem; text-decoration: none;">View All</a>
        </div>
        
        @if(count($recent) > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid #E5EAF3; text-align: left;">
                        <th style="padding: 15px; color: #6B7280; font-size: 0.82rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Method</th>
                        <th style="padding: 15px; color: #6B7280; font-size: 0.82rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Date</th>
                        <th style="padding: 15px; color: #6B7280; font-size: 0.82rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Result</th>
                        <th style="padding: 15px; color: #6B7280; font-size: 0.82rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recent as $item)
                    <tr style="border-bottom: 1px solid #F1F5FB;">
                        <td style="padding: 15px; text-transform: capitalize; color: #1E2D4E; font-weight: 500;">{{ $item->input_type }}</td>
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
                            <a href="/user/result/{{ $item->id }}" class="text-cyan" style="text-decoration: none; font-size: 0.9rem;">View Details</a>
                            <form action="/user/history/{{ $item->id }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; padding: 0; font-size: 0.9rem; cursor: pointer; color: #ff6b6b; font-family: inherit;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #6B7280; text-align: center; padding: 40px 0;">No recent activity found. Start analyzing news to see your history here.</p>
        @endif
    </div>
</div>
@endsection
