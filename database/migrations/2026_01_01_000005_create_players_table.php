<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('position')->nullable();
            $table->integer('jersey_number')->nullable();
            $table->enum('status', ['active','injured','suspended'])->default('active');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('players'); }
};
