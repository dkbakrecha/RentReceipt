@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Properties</h1><a class="btn btn-primary" href="{{ route('properties.create') }}">Add property</a></div>
<div class="card table-responsive"><table class="table mb-0"><thead><tr><th>Name</th><th>Type</th><th>Location</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($properties as $property)<tr><td>{{ $property->name }}</td><td>{{ $property->property_type }}</td><td>{{ $property->city }}, {{ $property->state }}</td><td>{{ $property->is_active ? 'Active' : 'Inactive' }}</td><td><a href="{{ route('properties.edit',$property) }}">Edit</a></td></tr>@endforeach
</tbody></table></div>{{ $properties->links() }}
@endsection
