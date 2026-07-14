@extends('layouts.app')

@section('content')
<div class="glass p-4">
    <h2 class="mb-3">Categories</h2>
    <div class="row g-3">
        @foreach($categories as $category)
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <h5>{{ $category->name }}</h5>
                    <p class="small text-light-emphasis mb-0">Curated topic group for content verification.</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
