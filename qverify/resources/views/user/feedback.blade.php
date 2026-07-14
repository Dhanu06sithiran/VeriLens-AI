@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="glass p-4">
            <h2 class="mb-3">Leave feedback</h2>
            <form method="post" action="{{ route('user.feedback.submit') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Rating</label>
                    <select name="rating" class="form-select">
                        <option value="5">5 - Excellent</option>
                        <option value="4">4 - Good</option>
                        <option value="3">3 - Okay</option>
                        <option value="2">2 - Poor</option>
                        <option value="1">1 - Bad</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Comment</label>
                    <textarea name="comment" rows="5" class="form-control" required></textarea>
                </div>
                <button class="btn btn-cyber">Submit</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="glass p-4">
            <h3 class="mb-3">Your submissions</h3>
            @foreach($feedback as $item)
                <div class="border-bottom py-2">
                    <div class="d-flex justify-content-between">
                        <strong>{{ str_repeat('★', $item->rating) }}</strong>
                        <span class="small text-light-emphasis">{{ $item->created_at->format('M d') }}</span>
                    </div>
                    <div class="small text-light-emphasis">{{ $item->comment }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
