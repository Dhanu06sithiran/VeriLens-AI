@extends('layouts.user')

@section('content')
<div class="animate-fade-in">
    <h2 class="text-cyan mb-4">My Profile</h2>
    <div class="glass-panel" style="padding: 40px; max-width: 600px;">
        @if(session('success'))
            <div style="background: rgba(74, 222, 128, 0.1); border: 1px solid #4ade80; padding: 10px; border-radius: 8px; margin-bottom: 20px; color: #4ade80;">
                {{ session('success') }}
            </div>
        @endif

        <form action="/user/profile" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
            </div>
            
            <h4 class="text-cyan mt-4 mb-4">Change Password</h4>
            <div class="form-group">
                <label class="form-label">New Password (leave blank to keep current)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button type="submit" class="btn-primary" style="margin-top: 20px;">Save Changes</button>
        </form>
    </div>
</div>
@endsection
