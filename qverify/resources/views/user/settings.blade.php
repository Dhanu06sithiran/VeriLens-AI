@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="glass p-4">
            <h3 class="mb-3">Change password</h3>
            <form method="post" action="{{ route('user.password') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Current password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">New password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button class="btn btn-cyber">Update password</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="glass p-4">
            <h3 class="mb-3">Preferences</h3>
            <p class="text-light-emphasis">Adjust alerts, notification settings, and language preferences from here.</p>
        </div>
    </div>
</div>
@endsection
