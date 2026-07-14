@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="glass p-4">
            <h5>Users</h5>
            <div class="display-6">{{ $users }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass p-4">
            <h5>Analyses</h5>
            <div class="display-6">{{ $analyses }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass p-4">
            <h5>Fake reports</h5>
            <div class="display-6">{{ $fake }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass p-4">
            <h5>Accuracy</h5>
            <div class="display-6">{{ $accuracy }}%</div>
        </div>
    </div>
</div>
<div class="row g-4 mt-1">
    <div class="col-lg-8">
        <div class="glass p-4">
            <h3 class="mb-3">Admin controls</h3>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.users') }}" class="btn btn-cyber">Manage users</a>
                <a href="{{ route('admin.news') }}" class="btn btn-outline-light">Manage news</a>
                <a href="{{ route('admin.categories') }}" class="btn btn-outline-light">Categories</a>
                <a href="{{ route('admin.feedback') }}" class="btn btn-outline-light">Feedback</a>
                <a href="{{ route('admin.notifications') }}" class="btn btn-outline-light">Notifications</a>
                <a href="{{ route('admin.breaking') }}" class="btn btn-outline-light">Breaking news</a>
                <a href="{{ route('admin.history') }}" class="btn btn-outline-light">History</a>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="glass p-4">
            <h4 class="mb-3">Reports</h4>
            <a href="{{ route('admin.reports.users') }}" class="d-block mb-2">Export users PDF</a>
            <a href="{{ route('admin.reports.analyses') }}" class="d-block">Export analyses PDF</a>
        </div>
    </div>
</div>
@endsection
