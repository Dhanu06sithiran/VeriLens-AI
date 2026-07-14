@extends('layouts.user')

@section('content')
<div class="animate-fade-in">
    <h2 class="text-cyan mb-4">Submit Feedback</h2>
    <div class="glass-panel" style="padding: 40px; max-width: 600px;">
        @if(session('success'))
            <div style="background: rgba(74, 222, 128, 0.1); border: 1px solid #4ade80; padding: 10px; border-radius: 8px; margin-bottom: 20px; color: #4ade80;">
                {{ session('success') }}
            </div>
        @endif

        <form action="/user/feedback" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Rating (1-5)</label>
                <input type="number" name="rating" class="form-control" min="1" max="5" required>
            </div>
            <div class="form-group">
                <label class="form-label">Suggestions (Optional)</label>
                <input type="text" name="suggestions" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Comments</label>
                <textarea name="comments" class="form-control" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn-primary" style="margin-top: 10px;">Submit Feedback</button>
        </form>
    </div>
</div>
@endsection
