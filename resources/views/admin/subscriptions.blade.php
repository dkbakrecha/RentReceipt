@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Manage subscriptions</h1>
<div class="card table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Landlord</th><th>Email</th><th>Plan</th><th>Status</th><th>Expires</th><th>Update</th></tr></thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->subscription->plan ?? 'free' }}</td>
                <td>{{ ucfirst($user->subscription->status ?? 'active') }}</td>
                <td>{{ $user->subscription?->expires_at?->format('d M Y') ?? '-' }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.subscriptions.update', $user) }}" class="d-flex gap-2">
                        @csrf @method('PATCH')
                        <select name="plan" class="form-select form-select-sm">
                            @foreach(['free','basic','pro'] as $plan)<option value="{{ $plan }}" @selected(($user->subscription->plan ?? 'free') === $plan)>{{ ucfirst($plan) }}</option>@endforeach
                        </select>
                        <select name="status" class="form-select form-select-sm">
                            @foreach(['active','cancelled','expired'] as $status)<option value="{{ $status }}" @selected(($user->subscription->status ?? 'active') === $status)>{{ ucfirst($status) }}</option>@endforeach
                        </select>
                        <input type="date" name="expires_at" class="form-control form-control-sm" value="{{ $user->subscription?->expires_at?->format('Y-m-d') }}">
                        <button class="btn btn-sm btn-outline-primary">Save</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
