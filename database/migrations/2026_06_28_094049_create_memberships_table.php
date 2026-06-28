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
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('duration_type'); // daily, weekly, monthly, quarterly, half_yearly, yearly, lifetime, custom
            $table->integer('duration_count')->default(1); // count of days/weeks/months/etc.
            $table->decimal('price', 10, 2);
            $table->decimal('gst_percent', 5, 2)->default(18.00); // standard 18% GST by default
            $table->text('benefits')->nullable();
            $table->json('freeze_rules')->nullable(); // rules for freeze membership (days limit, max freeze count)
            $table->json('cancellation_rules')->nullable(); // rules for refunds/penalties
            $table->string('status')->default('active'); // active, inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};
