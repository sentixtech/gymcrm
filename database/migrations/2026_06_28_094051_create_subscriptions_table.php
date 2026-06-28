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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->foreignId('membership_id')->constrained('memberships')->onDelete('restrict');
            $table->foreignId('trainer_id')->nullable()->constrained('trainers')->onDelete('set null'); // if personal training is included
            $table->date('start_date');
            $table->date('end_date');
            $table->date('freeze_start')->nullable();
            $table->date('freeze_end')->nullable();
            $table->string('status')->default('active'); // active, expired, frozen, cancelled
            $table->timestamps();
        });

        Schema::create('subscription_freezes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained('subscriptions')->onDelete('cascade');
            $table->date('freeze_start');
            $table->date('freeze_end')->nullable();
            $table->string('reason')->nullable();
            $table->string('status')->default('active'); // active, completed, cancelled
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_freezes');
        Schema::dropIfExists('subscriptions');
    }
};
