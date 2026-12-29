<!doctype html>
<html><head><meta charset="utf-8"><style>
@page { size:A4 portrait; margin:10mm }
* { box-sizing:border-box }
body { margin:0; font-family:DejaVu Sans,Arial,sans-serif; font-size:10pt; color:#000 }
.page { height:277mm; page-break-after:always; display:flex; flex-direction:column }
.page:last-child { page-break-after:auto }
.receipt { position:relative; height:135mm; padding:8mm 9mm; overflow:hidden }
.receipt + .receipt { border-top:1px dashed #333 }
.receipt.empty { color:#777 }
.brand { font-size:15pt; font-weight:bold }
.title { font-size:13pt; font-weight:bold; letter-spacing:1px; margin:2mm 0 5mm }
.header { width:100%; border-collapse:collapse; margin-bottom:3mm }
.header td { width:50%; vertical-align:top }
.header td:last-child { text-align:right }
.label { font-size:8pt; font-weight:bold; text-transform:uppercase }
.value { margin:1mm 0 3mm }
.rule { border-top:1px solid #000; margin:3mm 0 }
.grid { display:table; width:100%; table-layout:fixed }
.cell { display:table-cell; width:50%; vertical-align:top; padding-right:4mm }
.amount { font-size:17pt; font-weight:bold }
.small { font-size:8pt }
.landlord-footer { position:absolute; right:9mm; bottom:8mm; width:75mm; text-align:right }
.signature { margin-top:8mm; border-top:1px solid #000; padding-top:1mm }
</style></head><body>
@foreach($pages as $page)
<section class="page">
@foreach($page as $receipt)
<div class="receipt {{ $receipt ? '' : 'empty' }}">
@if($receipt)
<div class="center">
    <div class="brand">RentReceipt</div>
    <div class="title">RENT RECEIPT</div>
</div>
<table class="header">
    <tr>
        <td><div class="label">Receipt number</div><strong>{{ $receipt->receipt_number }}</strong></td>
        <td><div class="label">Payment date</div><strong>{{ $receipt->payment_date->format('d M Y') }}</strong></td>
    </tr>
</table>
<div class="rule"></div>
<div class="grid">
    <div class="cell"><div class="label">Tenant</div><div class="value">{{ $receipt->tenant_snapshot['name'] ?? '' }}<br>PAN: {{ $receipt->tenant_snapshot['pan'] ?? '-' }}</div></div>
    <div class="cell"><div class="label">Rent period</div><div class="value">{{ $receipt->rent_period->format('F Y') }}</div></div>
</div>
<div class="label">Rental property</div><div class="value">{{ $receipt->property_snapshot['name'] ?? '' }}<br>{{ $receipt->property_snapshot['address'] ?? '' }}, {{ $receipt->property_snapshot['city'] ?? '' }}, {{ $receipt->property_snapshot['state'] ?? '' }} - {{ $receipt->property_snapshot['pincode'] ?? '' }}</div>
<div class="grid">
    <div class="cell"><div class="label">Amount received</div><div class="amount">₹{{ number_format((float) $receipt->amount, 2) }}</div><div class="small">{{ $amountInWords->convert((float) $receipt->amount) }}</div></div>
    <div class="cell"><div class="label">Payment mode</div><div class="value">{{ $receipt->payment_mode }}</div><div class="label">Transaction reference</div><div class="value">{{ $receipt->transaction_reference ?: '-' }}</div></div>
</div>
<div class="landlord-footer">
    <div class="label">Landlord</div>
    <div class="value">{{ $receipt->landlord_snapshot['name'] ?? '' }}<br>PAN: {{ $receipt->landlord_snapshot['pan'] ?? '-' }}</div>
    <div class="signature">Landlord / Authorized signature</div>
</div>
@else
<div class="small" style="text-align:center;margin-top:55mm">This section is intentionally blank.</div>
@endif
</div>
@endforeach
</section>
@endforeach
</body></html>
