@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">{{ isset($agreement) ? 'Edit' : 'Create' }} agreement</h1>
<div class="card"><div class="card-body"><form method="POST" action="{{ isset($agreement) ? route('agreements.update',$agreement) : route('agreements.store') }}">@csrf @if(isset($agreement)) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Property</label><select name="property_id" class="form-select" required>@foreach($properties as $property)<option value="{{ $property->id }}" @selected(old('property_id',$agreement->property_id ?? '')==$property->id)>{{ $property->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Tenant</label><select name="tenant_id" class="form-select" required>@foreach($tenants as $tenant)<option value="{{ $tenant->id }}" @selected(old('tenant_id',$agreement->tenant_id ?? '')==$tenant->id)>{{ $tenant->name }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Monthly rent</label><input type="number" step=".01" name="rent_amount" class="form-control" value="{{ old('rent_amount',$agreement->rent_amount ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">Start date</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date',$agreement->start_date ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">End date</label><input type="date" name="end_date" class="form-control" value="{{ old('end_date',$agreement->end_date ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Rent due day</label><input type="number" min="1" max="31" name="rent_due_day" class="form-control" value="{{ old('rent_due_day',$agreement->rent_due_day ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['active','completed','cancelled'] as $status)<option value="{{ $status }}" @selected(old('status',$agreement->status ?? '')==$status)> {{ ucfirst($status) }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control">{{ old('notes',$agreement->notes ?? '') }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save agreement</button></form></div></div>
@endsection
