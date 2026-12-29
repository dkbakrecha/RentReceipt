@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Landlord profile</h1>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('landlord-profile.update') }}">@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Full name</label><input name="name" class="form-control" value="{{ old('name',$profile->name ?? auth()->user()->name) }}" required></div>
<div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone',$profile->phone ?? '') }}"></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email',$profile->email ?? auth()->user()->email) }}" required></div>
<div class="col-md-6"><label class="form-label">PAN</label><input name="pan" class="form-control" value="{{ old('pan',$profile->pan ?? '') }}"></div>
<div class="col-12"><label class="form-label">Residential address</label><textarea name="address" class="form-control" required>{{ old('address',$profile->address ?? '') }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save profile</button></form></div></div>
@endsection
