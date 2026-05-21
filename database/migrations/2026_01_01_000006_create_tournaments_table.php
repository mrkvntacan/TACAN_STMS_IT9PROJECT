<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sport_id')->constrained()->onDelete('cascade');
            $table->foreignId('organizer_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->enum('format', ['single_elimination','round_robin','double_elimination'])->default('single_elimination');
            $table->enum('status', ['upcoming','ongoing','completed','cancelled'])->default('upcoming');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('max_teams')->default(8);
            $table->text('description')->nullable();
            $table->string('prize')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('tournaments'); }
};
