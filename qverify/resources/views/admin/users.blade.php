@extends('layouts.app')

@section('content')
<div class="glass p-4">
    <h2 class="mb-3">User management</h2>
    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Joined</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                        <td>
                            <form action="{{ route('admin.users.delete', $user) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>
@endsection
