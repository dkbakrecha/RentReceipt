@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Tenancy agreements</h1><a class="btn btn-primary" href="{{ route('agreements.create') }}">New agreement</a></div>
<div class="card table-responsive"><table class="table mb-0"><thead><tr><th>Property</th><th>Tenant</th><th>Rent</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($agreements as $agreement)<tr><td>{{ $agreement->property->name }}</td><td>{{ $agreement->tenant->name }}</td><td>₹{{ number_format($agreement->rent_amount,2) }}</td><td>{{ ucfirst($agreement->status) }}</td><td><a href="{{ route('agreements.edit',$agreement) }}">Edit</a></td></tr>@endforeach
</tbody></table></div>{{ $agreements->links() }}
@endsection
