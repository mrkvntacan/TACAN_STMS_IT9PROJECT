<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            // Prize distribution
            $table->string('prize_champion')->nullable()->after('description');
            $table->string('prize_first_runner_up')->nullable()->after('prize_champion');
            $table->string('prize_second_runner_up')->nullable()->after('prize_first_runner_up');
            $table->string('prize_third_runner_up')->nullable()->after('prize_second_runner_up');
            $table->string('prize_consolation')->nullable()->after('prize_third_runner_up');
            
            // Bracket stages
            $table->enum('bracket_type', ['single_elimination', 'double_elimination', 'round_robin', 'custom'])->default('single_elimination')->after('format');
            $table->boolean('has_quarterfinals')->default(false)->after('bracket_type');
            $table->boolean('has_semifinals')->default(true)->after('has_quarterfinals');
            $table->boolean('has_finals')->default(true)->after('has_semifinals');
            $table->boolean('has_lower_bracket')->default(false)->after('has_finals');
            $table->boolean('has_upper_bracket')->default(false)->after('has_lower_bracket');
        });
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn([
                'prize_champion',
                'prize_first_runner_up',
                'prize_second_runner_up',
                'prize_third_runner_up',
                'prize_consolation',
                'bracket_type',
                'has_quarterfinals',
                'has_semifinals',
                'has_finals',
                'has_lower_bracket',
                'has_upper_bracket',
            ]);
        });
    }
};
