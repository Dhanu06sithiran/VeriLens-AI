@extends('layouts.admin')

@section('header_title', 'User Management')

@section('content')
<div class="animate-fade-in">
    <div class="admin-card">
        <div style="padding: 24px; border-bottom: 1px solid var(--admin-border);">
            <h3 style="margin: 0; font-size: 1.1rem; color: var(--admin-dark);">Registered Users</h3>
            <p style="margin: 4px 0 0 0; font-size: 0.85rem; color: #64748b;">Manage and view all registered users in the platform.</p>
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 36px; height: 36px; background: #e0e7ff; color: #4f46e5; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div style="font-weight: 600;">{{ $user->name }}</div>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge badge-danger">Admin</span>
                        @else
                            <span class="badge badge-primary">User</span>
                        @endif
                    </td>
                    <td style="color: #64748b; font-size: 0.85rem;">{{ \Carbon\Carbon::parse($user->created_at)->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div style="padding: 16px 24px; border-top: 1px solid var(--admin-border);">
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
