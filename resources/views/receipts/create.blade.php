@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Generate rent receipt</h1>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('receipts.store') }}">@csrf
<div class="row g-3">
<div class="col-12"><label class="form-label">Tenancy agreement</label><select name="agreement_id" class="form-select" required><option value="">Select agreement</option>@foreach($agreements as $agreement)<option value="{{ $agreement->id }}">{{ $agreement->property->name }} - {{ $agreement->tenant->name }} (₹{{ number_format($agreement->rent_amount,2) }})</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Rent month</label><input type="month" name="rent_period" class="form-control" required></div>
<div class="col-md-4"><label class="form-label">Amount received</label><input type="number" step=".01" name="amount" class="form-control" required></div>
<div class="col-md-4"><label class="form-label">Payment date</label><input type="date" name="payment_date" max="{{ date('Y-m-d') }}" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Payment mode</label><select name="payment_mode" class="form-select" required>@foreach(['Cash','UPI','Bank Transfer','Cheque','Other'] as $mode)<option>{{ $mode }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Transaction reference</label><input name="transaction_reference" class="form-control"></div>
</div><button class="btn btn-primary mt-3">Generate receipt</button></form></div></div>
@endsection
