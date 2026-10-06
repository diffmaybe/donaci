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
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->nullable()->constrained('donations')->nullOnDelete();
            $table->foreignId('campaign_update_id')->nullable()->constrained('campaign_updates')->nullOnDelete();
            $table->string('recipient_email', 150);
            $table->string('email_type', 50); // payment_instruction, donation_receipt, campaign_update
            $table->string('subject', 255);
            $table->string('mailketing_message_id', 150)->nullable();
            $table->string('delivery_status', 30)->default('queued'); // queued, sent, failed
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_logs');
    }
};
