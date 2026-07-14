@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="glass p-4">
            <h3 class="mb-3">Create breaking item</h3>
            <form method="post" action="{{ route('admin.breaking.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" rows="4" class="form-control" required></textarea>
                </div>
                <button class="btn btn-cyber">Save</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="glass p-4">
            <h3 class="mb-3">Breaking news</h3>
            @foreach($breaking as $item)
                <div class="border-bottom py-2">
                    <strong>{{ $item->title }}</strong>
                    <div class="small text-light-emphasis">{{ $item->content }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
