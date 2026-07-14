@extends('layouts.app')

@section('content')
<div class="glass p-4">
    <h2 class="mb-3">News stream</h2>
    <div class="row g-3">
        @foreach($news as $item)
            <div class="col-md-6 col-xl-4">
                <div class="border rounded p-3 h-100">
                    <h5>{{ $item->title }}</h5>
                    <p class="small text-light-emphasis mb-2">{{ Str::limit($item->content, 120) }}</p>
                    <span class="badge bg-info-subtle text-info-emphasis">{{ optional($item->category)->name ?? 'General' }}</span>
                </div>
            </div>
        @endforeach
    </div>
    {{ $news->links() }}
</div>
@endsection
