@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Manage landlords</h1>
<div class="card table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Name</th><th>Email</th><th>Contact number</th><th>Current plan</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->landlordProfile->phone ?? '-' }}</td>
                <td>{{ ucfirst($user->subscription->plan ?? 'free') }}</td>
                <td>{{ ucfirst($user->subscription->status ?? 'active') }}</td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                    <form method="GET" action="{{ route('admin.users.receipts.print', $user) }}" class="d-inline-flex gap-1 ms-2">
                        <input type="month" name="month" class="form-control form-control-sm" required>
                        <button class="btn btn-sm btn-outline-secondary">Print month</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-4">No landlords found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
