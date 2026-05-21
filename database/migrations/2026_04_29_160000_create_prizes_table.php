<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prizes', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // e.g., "Champion Cash", "Gaming Mouse"
            $table->text('description')->nullable();
            $table->enum('type', ['cash', 'item', 'trophy', 'certificate', 'medal', 'other'])->default('item');
            $table->decimal('value', 15, 2)->nullable(); // For cash prizes
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Add prize_id fields to tournaments for each position
        Schema::table('tournaments', function (Blueprint $table) {
            $table->foreignId('champion_prize_id')->nullable()->constrained('prizes')->nullOnDelete();
            $table->foreignId('first_runner_up_prize_id')->nullable()->constrained('prizes')->nullOnDelete();
            $table->foreignId('second_runner_up_prize_id')->nullable()->constrained('prizes')->nullOnDelete();
            $table->foreignId('third_runner_up_prize_id')->nullable()->constrained('prizes')->nullOnDelete();
            $table->foreignId('consolation_prize_id')->nullable()->constrained('prizes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropForeign(['champion_prize_id']);
            $table->dropForeign(['first_runner_up_prize_id']);
            $table->dropForeign(['second_runner_up_prize_id']);
            $table->dropForeign(['third_runner_up_prize_id']);
            $table->dropForeign(['consolation_prize_id']);
            $table->dropColumn([
                'champion_prize_id',
                'first_runner_up_prize_id',
                'second_runner_up_prize_id',
                'third_runner_up_prize_id',
                'consolation_prize_id',
            ]);
        });
        
        Schema::dropIfExists('prizes');
    }
};
