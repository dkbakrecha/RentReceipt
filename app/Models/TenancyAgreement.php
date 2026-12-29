<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenancyAgreement extends Model
{
    protected $fillable = ['user_id', 'property_id', 'tenant_id', 'rent_amount', 'start_date', 'end_date', 'rent_due_day', 'status', 'notes'];

    protected function casts(): array
    {
        return ['rent_amount' => 'decimal:2', 'start_date' => 'date', 'end_date' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function receipts()
    {
        return $this->hasMany(RentReceipt::class, 'agreement_id');
    }
}
