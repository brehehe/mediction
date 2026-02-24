<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Drop old unique constraint (product_id + doctor_id + deleted_at) then drop doctor_id FK
        Schema::table('doctor_action_incentives', function (Blueprint $table) {
            // Drop unique index yang dibuat dengan doctor_id
            $table->dropUnique(['product_id', 'doctor_id', 'deleted_at']);
            // Drop FK dan kolom doctor_id
            $table->dropForeign(['doctor_id']);
            $table->dropColumn('doctor_id');
        });

        // Step 2: Add user_id dan unique constraint baru
        Schema::table('doctor_action_incentives', function (Blueprint $table) {
            $table->foreignUuid('user_id')->nullable()->after('product_id')->constrained('users')->nullOnDelete();
            $table->unique(['product_id', 'user_id', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::table('doctor_action_incentives', function (Blueprint $table) {
            $table->dropUnique(['product_id', 'user_id', 'deleted_at']);
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('doctor_action_incentives', function (Blueprint $table) {
            $table->foreignUuid('doctor_id')->nullable()->after('product_id')->constrained('doctors')->cascadeOnDelete();
            $table->unique(['product_id', 'doctor_id', 'deleted_at']);
        });
    }
};
