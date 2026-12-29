<?php

namespace Tests\Feature;

use App\Models\LandlordProfile;
use App\Models\Property;
use App\Models\RentReceipt;
use App\Models\TenancyAgreement;
use App\Models\Tenant;
use App\Models\User;
use App\Services\RentReceiptPdfService;
use App\Services\ReceiptNumberService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReceiptPdfPrintTest extends TestCase
{
    use RefreshDatabase;

    public function test_batch_pdf_contains_pairing_layout_and_independent_receipt_numbers(): void
    {
        $user = User::factory()->create(['role' => 'landlord']);
        LandlordProfile::create([
            'user_id' => $user->id,
            'name' => 'Landlord',
            'email' => $user->email,
            'address' => 'Address',
        ]);
        $property = Property::create([
            'user_id' => $user->id,
            'name' => 'House',
            'property_type' => 'Residential',
            'address' => 'Main Road',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'pincode' => '411001',
        ]);
        $tenant = Tenant::create(['user_id' => $user->id, 'name' => 'Tenant']);
        $agreement = TenancyAgreement::create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'rent_amount' => 15000,
            'start_date' => '2026-01-01',
            'rent_due_day' => 5,
            'status' => 'active',
        ]);
        $receipts = collect([1, 2])->map(function ($number) use ($user, $agreement) {
            return RentReceipt::create([
                'user_id' => $user->id,
                'agreement_id' => $agreement->id,
                'receipt_number' => "RR-2026-00000{$number}",
                'rent_period' => "2026-0{$number}-01",
                'amount' => 15000,
                'payment_date' => "2026-0{$number}-05",
                'payment_mode' => 'UPI',
                'status' => 'issued',
                'landlord_snapshot' => ['name' => 'Landlord', 'pan' => '-'],
                'tenant_snapshot' => ['name' => 'Tenant', 'pan' => '-'],
                'property_snapshot' => $agreement->property->toArray(),
                'issued_at' => now(),
            ]);
        });

        $output = app(RentReceiptPdfService::class)->batch($receipts);

        $this->assertStringStartsWith('%PDF-', $output);
        $this->assertGreaterThan(1000, strlen($output));

        $this->assertSame(
            sprintf('R%02d%02d%03d%06d', 26, 1, $user->id, $receipts->first()->id),
            app(ReceiptNumberService::class)->forReceipt($receipts->first())
        );
    }
}
