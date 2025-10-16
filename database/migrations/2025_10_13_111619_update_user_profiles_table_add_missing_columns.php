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
        Schema::table('user_profiles', function (Blueprint $table) {
            // Add columns if they don't exist
            if (!Schema::hasColumn('user_profiles', 'full_name')) {
                $table->string('full_name')->nullable();
            }
            if (!Schema::hasColumn('user_profiles', 'birth_date')) {
                $table->date('birth_date')->nullable();
            }
            if (!Schema::hasColumn('user_profiles', 'phone')) {
                $table->string('phone', 15)->nullable();
            }
            if (!Schema::hasColumn('user_profiles', 'bio')) {
                $table->text('bio')->nullable();
            }
            // We already have address column from previous migration
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropColumn(['full_name', 'birth_date', 'phone', 'bio']);
        });
    }
};
