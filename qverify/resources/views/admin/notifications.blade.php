@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="glass p-4">
            <h3 class="mb-3">Create notification</h3>
            <form method="post" action="{{ route('admin.notifications.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" rows="4" class="form-control" required></textarea>
                </div>
                <button class="btn btn-cyber">Save</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="glass p-4">
            <h3 class="mb-3">Notifications</h3>
            @foreach($notifications as $item)
                <div class="border-bottom py-2">
                    <strong>{{ $item->title }}</strong>
                    <div class="small text-light-emphasis">{{ $item->message }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
