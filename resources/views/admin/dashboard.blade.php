@extends('layouts.app')
@section('title', 'Super Admin Dashboard')
@section('content')
<h1 class="h3 mb-4">Super Admin Dashboard</h1>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100"><div class="card-body">
            <div class="text-secondary small">Landlords (Free + Pro)</div>
            <div class="stat-value">{{ $landlordCount }}</div>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card h-100"><div class="card-body">
            <div class="text-secondary small">Total receipts generated</div>
            <div class="stat-value">{{ $receiptCount }}</div>
        </div></div>
    </div>
</div>
@endsection
