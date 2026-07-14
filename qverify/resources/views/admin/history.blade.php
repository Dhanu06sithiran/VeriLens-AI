@extends('layouts.app')

@section('content')
<div class="glass p-4">
    <h2 class="mb-3">Analysis history</h2>
    @foreach($history as $item)
        <div class="border-bottom py-3">
            <div class="d-flex justify-content-between">
                <strong>{{ $item->user->name ?? 'User' }}</strong>
                <span class="small text-light-emphasis">{{ $item->created_at->format('M d') }}</span>
            </div>
            <div class="small">{{ $item->result }} - {{ $item->confidence_score }}%</div>
            <div class="text-light-emphasis">{{ Str::limit($item->content, 120) }}</div>
            <form action="{{ route('admin.history.delete', $item) }}" method="post" class="mt-2">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
