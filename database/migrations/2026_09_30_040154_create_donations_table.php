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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $table->foreignId('donor_id')->nullable()->constrained('donors')->nullOnDelete();
            $table->string('donor_name', 120);
            $table->string('donor_email', 150);
            $table->string('donor_phone', 25)->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->text('prayer_note')->nullable();
            $table->decimal('donation_amount', 15, 2);
            $table->decimal('fee_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 15, 2);
            $table->string('payment_method', 50)->default('TRIPAY');
            $table->string('payment_channel', 50);
            $table->string('payment_status', 30)->default('pending'); // pending, paid, expired, failed, refunded
            $table->string('tripay_reference', 100)->nullable();
            $table->text('tripay_pay_url')->nullable();
            $table->text('tripay_qr_url')->nullable();
            $table->string('tripay_pay_code', 100)->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['payment_status', 'created_at']);
            $table->index(['campaign_id', 'payment_status']);
            $table->index('donor_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
