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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('sku_number', 255);
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->foreignUuid('product_category_id');
            $table->foreignUuid('product_factory_id')->nullable();
            $table->foreignUuid('product_rack_id');
            $table->foreignUuid('product_type_id');
            $table->foreignUuid('company_id');
            $table->enum('registration_path', ['manual', 'sales', 'purchase', 'consignment'])->default('manual')->nullable();
            $table->boolean('is_narcotics')->nullable()->default(0);
            $table->boolean('is_use_stock')->nullable()->default(1);
            $table->integer('medicine_dosage')->default(0);
            $table->string('dosage_unit')->nullable();
            $table->integer('minimun_stock')->nullable()->default(0);
            $table->integer('safety_stock')->nullable()->default(0);
            $table->integer('maximum_stock')->nullable()->default(0);
            $table->integer('reorder_level')->nullable()->default(0);
            $table->integer('reorder_quantity')->nullable()->default(0);
            $table->integer('reorder_time')->nullable()->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
