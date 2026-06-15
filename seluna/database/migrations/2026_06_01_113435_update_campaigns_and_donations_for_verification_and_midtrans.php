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
        // 1. Update Campaigns Table
        Schema::table('campaigns', function (Blueprint $table) {
            // Expand status enum to include 'pending' and 'rejected' values
            $table->enum('status', ['draft', 'pending', 'active', 'closed', 'rejected'])->default('pending')->change();
        });

        // 2. Update Donations Table
        Schema::table('donations', function (Blueprint $table) {
            $table->string('status')->default('pending')->change();
            $table->string('snap_token')->nullable()->after('status');
            $table->string('external_id')->nullable()->after('snap_token'); // for reference
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            // Restore original enum values
            $table->enum('status', ['draft', 'active', 'closed'])->default('draft')->change();
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->string('status')->default('success')->change();
            $table->dropColumn(['snap_token', 'external_id']);
        });
    }
};
