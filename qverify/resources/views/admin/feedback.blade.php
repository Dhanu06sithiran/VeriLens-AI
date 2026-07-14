@extends('layouts.app')

@section('content')
<div class="glass p-4">
    <h2 class="mb-3">Feedback moderation</h2>
    @foreach($feedback as $item)
        <div class="border-bottom py-3">
            <div class="d-flex justify-content-between">
                <strong>{{ $item->user->name ?? 'Anonymous' }}</strong>
                <span class="small text-light-emphasis">{{ $item->created_at->format('M d') }}</span>
            </div>
            <div class="small">Rating: {{ $item->rating }}/5</div>
            <div class="text-light-emphasis">{{ $item->comment }}</div>
            <form action="{{ route('admin.feedback.delete', $item) }}" method="post" class="mt-2">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
