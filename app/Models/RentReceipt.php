<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentReceipt extends Model
{
    protected $fillable = [
        'user_id', 'agreement_id', 'receipt_number', 'rent_period', 'amount', 'payment_date',
        'payment_mode', 'transaction_reference', 'status', 'landlord_snapshot', 'tenant_snapshot',
        'property_snapshot', 'pdf_path', 'issued_at', 'cancelled_at', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'rent_period' => 'date',
            'payment_date' => 'date',
            'amount' => 'decimal:2',
            'landlord_snapshot' => 'array',
            'tenant_snapshot' => 'array',
            'property_snapshot' => 'array',
            'issued_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function agreement()
    {
        return $this->belongsTo(TenancyAgreement::class, 'agreement_id');
    }
}
