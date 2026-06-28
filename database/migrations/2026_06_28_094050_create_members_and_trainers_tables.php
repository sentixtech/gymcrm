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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('set null');
            $table->string('member_code')->unique();
            $table->string('photo')->nullable();
            $table->string('id_proof')->nullable(); // ID proof document path
            $table->date('dob')->nullable();
            $table->string('gender')->nullable();
            $table->string('blood_group')->nullable();
            $table->json('emergency_contact')->nullable(); // {name, relation, phone}
            $table->decimal('height', 5, 2)->nullable(); // in cm
            $table->decimal('weight', 5, 2)->nullable(); // in kg
            $table->decimal('bmi', 5, 2)->nullable();
            $table->text('medical_details')->nullable();
            $table->text('goals')->nullable();
            $table->string('status')->default('active'); // active, expired, frozen, inactive
            $table->timestamps();
        });

        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->decimal('salary', 10, 2)->default(0.00);
            $table->decimal('commission_percent', 5, 2)->default(0.00);
            $table->string('specialization')->nullable(); // general, weight_loss, bodybuilding, yoga, etc.
            $table->json('working_hours')->nullable(); // {start_time, end_time, off_days}
            $table->decimal('rating', 3, 2)->default(5.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainers');
        Schema::dropIfExists('members');
    }
};
