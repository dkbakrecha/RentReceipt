@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Tenants</h1><a class="btn btn-primary" href="{{ route('tenants.create') }}">Add tenant</a></div>
<div class="card table-responsive"><table class="table mb-0"><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th></th></tr></thead><tbody>
@foreach($tenants as $tenant)<tr><td>{{ $tenant->name }}</td><td>{{ $tenant->phone }}</td><td>{{ $tenant->email }}</td><td><a href="{{ route('tenants.edit',$tenant) }}">Edit</a></td></tr>@endforeach
</tbody></table></div>{{ $tenants->links() }}
@endsection
