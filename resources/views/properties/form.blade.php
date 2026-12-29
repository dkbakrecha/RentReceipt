@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">{{ isset($property) ? 'Edit' : 'Add' }} property</h1>
<div class="card"><div class="card-body">
<form method="POST" action="{{ isset($property) ? route('properties.update',$property) : route('properties.store') }}">@csrf @if(isset($property)) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name',$property->name ?? '') }}" required></div>
<div class="col-md-6"><label class="form-label">Type</label><select name="property_type" class="form-select" required>@foreach(['Residential','Commercial'] as $type)<option @selected(old('property_type',$property->property_type ?? '')==$type)>{{ $type }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" required>{{ old('address',$property->address ?? '') }}</textarea></div>
<div class="col-md-4"><label class="form-label">City</label><input name="city" class="form-control" value="{{ old('city',$property->city ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">State</label><input name="state" class="form-control" value="{{ old('state',$property->state ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">PIN code</label><input name="pincode" class="form-control" value="{{ old('pincode',$property->pincode ?? '') }}" required></div>
</div><button class="btn btn-primary mt-3">Save</button></form></div></div>
@endsection
