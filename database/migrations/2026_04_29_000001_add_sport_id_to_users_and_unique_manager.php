<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add sport_id to users - the sport category a manager handles
        Schema::table('users', function (Blueprint $table) {
            // Only add if column doesn't exist (handles partial migration runs)
            if (!Schema::hasColumn('users', 'sport_id')) {
                $table->foreignId('sport_id')->nullable()->after('role')->constrained()->onDelete('set null');
            }
        });

        // Note: One-team-per-manager is enforced at application level via validation
        // to avoid breaking existing data with duplicate manager assignments
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'sport_id')) {
                $table->dropForeign(['sport_id']);
                $table->dropColumn('sport_id');
            }
        });
    }
};
