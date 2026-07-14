@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="glass p-4">
            <h3 class="mb-3">Add category</h3>
            <form method="post" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <button class="btn btn-cyber">Save</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="glass p-4">
            <h3 class="mb-3">Categories</h3>
            @foreach($categories as $category)
                <div class="border-bottom py-2">{{ $category->name }}</div>
            @endforeach
        </div>
    </div>
</div>
@endsection
