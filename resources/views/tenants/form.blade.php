@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">{{ isset($tenant) ? 'Edit' : 'Add' }} tenant</h1>
<div class="card"><div class="card-body"><form method="POST" action="{{ isset($tenant) ? route('tenants.update',$tenant) : route('tenants.store') }}">@csrf @if(isset($tenant)) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Full name</label><input name="name" class="form-control" value="{{ old('name',$tenant->name ?? '') }}" required></div>
<div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone',$tenant->phone ?? '') }}"></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email',$tenant->email ?? '') }}"></div>
<div class="col-md-6"><label class="form-label">PAN</label><input name="pan" class="form-control" value="{{ old('pan',$tenant->pan ?? '') }}"></div>
<div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control">{{ old('address',$tenant->address ?? '') }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save</button></form></div></div>
@endsection
