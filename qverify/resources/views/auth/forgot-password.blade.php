@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="glass p-4">
            <h2 class="mb-3">Reset password</h2>
            <p class="text-light-emphasis">A reset link can be sent to your email address.</p>
            <form method="post" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <button class="btn btn-cyber w-100">Send link</button>
            </form>
        </div>
    </div>
</div>
@endsection
