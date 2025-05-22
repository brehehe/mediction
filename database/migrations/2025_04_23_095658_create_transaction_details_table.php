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
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('transaction_id')->nullable();
            $table->foreignUuid('product_id')->nullable();
            $table->foreignUuid('company_id')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->bigInteger('quantity')->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('sub_total_price', 15, 2)->default(0);
            $table->bigInteger('order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};
