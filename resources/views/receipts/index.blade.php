@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Rent receipts</h1><a class="btn btn-primary" href="{{ route('receipts.create') }}">Generate receipt</a></div>
<form method="POST" action="{{ route('receipts.bulk-print') }}">
@csrf
<div class="card table-responsive"><table class="table mb-0"><thead><tr><th><input type="checkbox" id="select-all"></th><th>Receipt</th><th>Tenant</th><th>Property</th><th>Period</th><th>Amount</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($receipts as $receipt)<tr><td><input type="checkbox" name="receipt_ids[]" value="{{ $receipt->id }}" @disabled($receipt->status !== 'issued')></td><td>{{ $receipt->receipt_number }}</td><td>{{ $receipt->agreement->tenant->name }}</td><td>{{ $receipt->agreement->property->name }}</td><td>{{ $receipt->rent_period->format('F Y') }}</td><td>₹{{ number_format($receipt->amount,2) }}</td><td>{{ ucfirst($receipt->status) }}</td><td><a href="{{ route('receipts.show',$receipt) }}">View</a></td></tr>@endforeach
</tbody></table></div>
<button class="btn btn-outline-primary mt-3">Print selected receipts</button>
</form>
{{ $receipts->links() }}
<script>document.getElementById('select-all').addEventListener('change', function () { document.querySelectorAll('[name="receipt_ids[]"]:not(:disabled)').forEach(x => x.checked = this.checked); });</script>
@endsection
