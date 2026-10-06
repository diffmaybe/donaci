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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('campaign_categories')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug', 280)->unique();
            $table->string('banner_image')->nullable();
            $table->text('short_description');
            $table->longText('story_content');
            $table->decimal('target_amount', 15, 2);
            $table->decimal('collected_amount', 15, 2)->default(0);
            $table->unsignedInteger('donor_count')->default(0);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_urgent')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->string('status', 30)->default('active'); // draft, active, completed, closed
            $table->timestamps();

            $table->index(['status', 'is_featured', 'is_urgent']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
