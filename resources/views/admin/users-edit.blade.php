@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Edit landlord</h1>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PATCH')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Contact number</label>
                <input name="phone" class="form-control" value="{{ old('phone', $user->landlordProfile->phone ?? '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Plan</label>
                <select name="plan" class="form-select">
                    @foreach(['free', 'basic', 'pro'] as $plan)
                        <option value="{{ $plan }}" @selected(old('plan', $user->subscription->plan ?? 'free') === $plan)>{{ ucfirst($plan) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @foreach(['active', 'cancelled', 'expired'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $user->subscription->status ?? 'active') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Expiry date</label>
                <input type="date" name="expires_at" class="form-control" value="{{ old('expires_at', $user->subscription?->expires_at?->format('Y-m-d')) }}">
            </div>
        </div>
        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary">Save changes</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.users') }}">Cancel</a>
        </div>
    </form>
</div></div>
@endsection
