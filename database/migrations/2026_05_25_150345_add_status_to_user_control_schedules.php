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
        if (! Schema::hasColumn('user_control_schedules', 'status')) {
            Schema::table('user_control_schedules', function (Blueprint $table) {
                $table->enum('status', ['draft', 'completed'])->default('draft');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('user_control_schedules', 'status')) {
            Schema::table('user_control_schedules', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
