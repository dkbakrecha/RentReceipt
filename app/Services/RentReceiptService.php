<?php

namespace App\Services;

use App\Models\RentReceipt;
use App\Models\TenancyAgreement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentReceiptService
{
    public function create(array $data, TenancyAgreement $agreement): RentReceipt
    {
        return DB::transaction(function () use ($data, $agreement) {
            $agreement = TenancyAgreement::query()->lockForUpdate()->findOrFail($agreement->id);
            $period = now()->parse($data['rent_period'])->startOfMonth();
            $exists = RentReceipt::where('agreement_id', $agreement->id)
                ->where('rent_period', $period)
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages(['rent_period' => 'A receipt already exists for this tenancy and month.']);
            }

            if ($period->lt($agreement->start_date->startOfMonth()) || ($agreement->end_date && $period->gt($agreement->end_date->startOfMonth()))) {
                throw ValidationException::withMessages(['rent_period' => 'The rent period is outside the tenancy dates.']);
            }

            $profile = $agreement->user->landlordProfile;
            $receipt = RentReceipt::create([
                'user_id' => $agreement->user_id,
                'agreement_id' => $agreement->id,
                'receipt_number' => app(ReceiptNumberService::class)->placeholder($agreement->user_id),
                'rent_period' => $period,
                'amount' => $data['amount'],
                'payment_date' => $data['payment_date'],
                'payment_mode' => $data['payment_mode'],
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'status' => 'issued',
                'landlord_snapshot' => $profile?->toArray() ?? [],
                'tenant_snapshot' => $agreement->tenant->toArray(),
                'property_snapshot' => $agreement->property->toArray(),
                'issued_at' => now(),
            ]);

            $receipt->update([
                'receipt_number' => app(ReceiptNumberService::class)->forReceipt($receipt),
            ]);

            app(RentReceiptPdfService::class)->generate($receipt);

            return $receipt;
        });
    }
}
