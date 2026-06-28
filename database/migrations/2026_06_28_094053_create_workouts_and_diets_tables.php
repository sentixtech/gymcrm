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
        Schema::create('workout_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workout_category_id')->constrained('workout_categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('video_url')->nullable();
            $table->string('difficulty')->default('medium'); // beginner, intermediate, advanced
            $table->timestamps();
        });

        Schema::create('workout_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->foreignId('trainer_id')->nullable()->constrained('trainers')->onDelete('set null');
            $table->string('name');
            $table->json('details')->nullable(); // JSON structure of: [{day: 'Monday', exercises: [{exercise_id: 1, sets: 4, reps: 12}]}]
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('diet_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('diet_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->foreignId('trainer_id')->nullable()->constrained('trainers')->onDelete('set null');
            $table->string('name');
            $table->json('details')->nullable(); // JSON structure of: [{meal: 'Breakfast', time: '08:00 AM', items: [{name: 'Oats', calories: 300, protein: 12}]}]
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('water_intakes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->date('date');
            $table->integer('amount_ml')->default(0);
            $table->timestamps();

            $table->unique(['member_id', 'date']);
        });

        Schema::create('weight_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->date('date');
            $table->decimal('weight', 5, 2);
            $table->decimal('height', 5, 2)->nullable();
            $table->decimal('bmi', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weight_logs');
        Schema::dropIfExists('water_intakes');
        Schema::dropIfExists('diet_plans');
        Schema::dropIfExists('diet_categories');
        Schema::dropIfExists('workout_plans');
        Schema::dropIfExists('exercises');
        Schema::dropIfExists('workout_categories');
    }
};
