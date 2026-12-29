@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1">Welcome, {{ auth()->user()->name }}</h1><p class="text-secondary mb-0">Rent management made simple.</p></div>
    <a href="{{ route('receipts.create') }}" class="btn btn-primary">Generate Rent Receipt</a>
</div>
<div class="row g-3 mb-4">
    @foreach(['Active properties' => $activeProperties, 'Active tenants' => $activeTenants, 'Receipts this month' => $receiptsThisMonth, 'Rent this month' => '₹'.number_format($rentThisMonth, 2)] as $label => $value)
    <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-secondary small">{{ $label }}</div><div class="stat-value">{{ $value }}</div></div></div></div>
    @endforeach
</div>
<div class="card"><div class="card-header bg-white d-flex justify-content-between"><strong>Recent receipts</strong><a href="{{ route('receipts.index') }}">View all</a></div>
<div class="table-responsive"><table class="table mb-0"><thead><tr><th>Receipt</th><th>Tenant</th><th>Property</th><th>Amount</th><th>Status</th></tr></thead><tbody>
@forelse($recentReceipts as $receipt)<tr><td>{{ $receipt->receipt_number }}</td><td>{{ $receipt->agreement->tenant->name }}</td><td>{{ $receipt->agreement->property->name }}</td><td>₹{{ number_format($receipt->amount, 2) }}</td><td>{{ ucfirst($receipt->status) }}</td></tr>
@empty<tr><td colspan="5" class="text-center py-4 text-secondary">No receipts yet. Generate your first receipt.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
