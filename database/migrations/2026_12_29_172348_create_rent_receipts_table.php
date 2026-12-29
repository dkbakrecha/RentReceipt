<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rent_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('agreement_id')->constrained('tenancy_agreements')->cascadeOnDelete();
            $table->string('receipt_number');
            $table->date('rent_period');
            $table->decimal('amount', 12, 2);
            $table->date('payment_date');
            $table->string('payment_mode');
            $table->string('transaction_reference')->nullable();
            $table->string('status')->default('issued');
            $table->json('landlord_snapshot');
            $table->json('tenant_snapshot');
            $table->json('property_snapshot');
            $table->string('pdf_path')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
            $table->unique(['agreement_id', 'rent_period']);
            $table->unique(['user_id', 'receipt_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rent_receipts');
    }
};
