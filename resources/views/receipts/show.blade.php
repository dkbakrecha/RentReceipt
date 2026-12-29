@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">{{ $receipt->receipt_number }}</h1>
<div>@if($receipt->status==='issued')<a class="btn btn-primary" href="{{ route('receipts.download',$receipt) }}">Download PDF</a>@endif</div></div>
<div class="card"><div class="card-body">
<dl class="row mb-0"><dt class="col-sm-3">Tenant</dt><dd class="col-sm-9">{{ $receipt->agreement->tenant->name }}</dd><dt class="col-sm-3">Property</dt><dd class="col-sm-9">{{ $receipt->agreement->property->name }}</dd><dt class="col-sm-3">Rent period</dt><dd class="col-sm-9">{{ $receipt->rent_period->format('F Y') }}</dd><dt class="col-sm-3">Amount</dt><dd class="col-sm-9">₹{{ number_format($receipt->amount,2) }}</dd><dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ ucfirst($receipt->status) }}</dd></dl>
@if($receipt->status==='issued')<form method="POST" action="{{ route('receipts.cancel',$receipt) }}" class="mt-4">@csrf<label class="form-label">Cancellation reason</label><textarea name="cancellation_reason" class="form-control" required></textarea><button class="btn btn-danger mt-2">Cancel receipt</button></form>@endif
</div></div>
@endsection
