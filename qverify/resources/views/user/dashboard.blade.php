@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="glass p-4">
            <h2 class="mb-3">Analyze content</h2>
            <form method="post" action="{{ route('user.analyze') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Input type</label>
                    <select name="input_type" class="form-select">
                        <option value="text">Text</option>
                        <option value="image">Image</option>
                        <option value="url">URL</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" rows="6" class="form-control" placeholder="Paste article text or describe the source..."></textarea>
                </div>
                <button class="btn btn-cyber">Run analysis</button>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="glass p-4">
            <h4 class="mb-3">Latest alerts</h4>
            @foreach($breaking as $item)
                <div class="border-bottom py-2">
                    <strong>{{ $item->title }}</strong>
                    <div class="small text-light-emphasis">{{ Str::limit($item->content, 70) }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <div class="glass p-4">
            <h4 class="mb-3">Recent history</h4>
            @foreach($history as $item)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <div>
                        <strong>{{ ucfirst($item->result) }}</strong>
                        <div class="small text-light-emphasis">{{ Str::limit($item->content, 70) }}</div>
                    </div>
                    <span class="badge bg-info-subtle text-info-emphasis">{{ $item->confidence_score }}%</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-lg-5">
        <div class="glass p-4">
            <h4 class="mb-3">News feed</h4>
            @foreach($news as $item)
                <div class="border-bottom py-2">
                    <strong>{{ $item->title }}</strong>
                    <div class="small text-light-emphasis">{{ Str::limit($item->content, 90) }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
