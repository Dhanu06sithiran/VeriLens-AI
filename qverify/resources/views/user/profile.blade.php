@extends('layouts.app')

@section('content')
<div class="glass p-4">
    <h2 class="mb-3">Profile</h2>
    <form method="post" action="{{ route('user.profile.update') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ optional($profile)->phone ?? '' }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Country</label>
                <input type="text" name="country" class="form-control" value="{{ optional($profile)->country ?? '' }}">
            </div>
            <div class="col-12">
                <label class="form-label">Bio</label>
                <textarea name="bio" rows="4" class="form-control">{{ optional($profile)->bio ?? '' }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="address" rows="3" class="form-control">{{ optional($profile)->address ?? '' }}</textarea>
            </div>
        </div>
        <button class="btn btn-cyber mt-3">Save profile</button>
    </form>
</div>
@endsection
