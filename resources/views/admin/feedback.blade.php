@extends('layouts.admin')

@section('content')
<div class="animate-fade-in">
    <h2 class="text-cyan mb-4">User Feedback</h2>
    <div class="glass-panel" style="padding: 30px;">
        @if(count($feedbacks) > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); text-align: left;">
                        <th style="padding: 15px; color: var(--light-gray);">User</th>
                        <th style="padding: 15px; color: var(--light-gray);">Rating</th>
                        <th style="padding: 15px; color: var(--light-gray);">Comments</th>
                        <th style="padding: 15px; color: var(--light-gray);">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($feedbacks as $item)
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <td style="padding: 15px;">
                            <div>{{ $item->user_name }}</div>
                            <div style="font-size: 0.8rem; color: var(--light-gray);">{{ $item->user_email }}</div>
                        </td>
                        <td style="padding: 15px;">
                            <span style="color: #facc15; font-size: 1.2rem;">
                                {{ str_repeat('★', $item->rating) }}{{ str_repeat('☆', 5 - $item->rating) }}
                            </span>
                        </td>
                        <td style="padding: 15px; color: var(--light-gray); max-width: 300px;">
                            {{ $item->comments }}
                            @if($item->suggestions)
                                <div style="font-size: 0.85rem; color: var(--cyan); margin-top: 5px;">Suggestion: {{ $item->suggestions }}</div>
                            @endif
                        </td>
                        <td style="padding: 15px; text-transform: capitalize;">
                            @if($item->status === 'reviewed')
                                <span style="background: rgba(74, 222, 128, 0.2); color: #4ade80; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem;">Reviewed</span>
                            @else
                                <span style="background: rgba(250, 204, 21, 0.2); color: #facc15; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem;">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 20px; display: flex; justify-content: center; gap: 10px;">
                @if($feedbacks->currentPage() > 1)
                    <a href="{{ $feedbacks->previousPageUrl() }}" class="btn-outline">Previous</a>
                @endif
                @if($feedbacks->hasMorePages())
                    <a href="{{ $feedbacks->nextPageUrl() }}" class="btn-outline">Next</a>
                @endif
            </div>
        @else
            <p style="color: var(--light-gray); text-align: center; padding: 40px 0;">No feedback found.</p>
        @endif
    </div>
</div>
@endsection
