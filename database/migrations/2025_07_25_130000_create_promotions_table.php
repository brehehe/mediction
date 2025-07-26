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
        Schema::create('promotions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->string('code', 50)->unique(); // Kode promosi unik
            $table->string('name'); // Nama promosi
            $table->text('description')->nullable(); // Deskripsi promosi
            $table->enum('type', [
                'percentage', // Potongan persentase
                'fixed_amount', // Potongan nominal tetap
                'buy_x_get_y', // Beli X dapat Y
                'free_shipping', // Gratis ongkir (jika ada)
                'bundle', // Paket bundling
                'cashback', // Cashback
                'loyalty_points' // Poin loyalitas
            ]);

            // Periode promosi
            $table->datetime('start_date');
            $table->datetime('end_date');

            // Nilai promosi
            $table->decimal('discount_value', 15, 2)->nullable(); // Nilai potongan
            $table->decimal('minimum_purchase', 15, 2)->default(0); // Minimal pembelian
            $table->decimal('maximum_discount', 15, 2)->nullable(); // Maksimal potongan

            // Kuota dan usage
            $table->integer('usage_limit')->nullable(); // Limit penggunaan total
            $table->integer('usage_limit_per_customer')->default(1); // Limit per customer
            $table->integer('used_count')->default(0); // Jumlah yang sudah digunakan

            // Target customer
            $table->enum('customer_type', ['all', 'new', 'existing', 'vip', 'specific'])->default('all');
            $table->json('customer_ids')->nullable(); // ID customer spesifik (jika type = specific)

            // Kategori dan produk yang berlaku
            $table->enum('applicable_to', ['all_products', 'specific_products', 'categories', 'services'])->default('all_products');
            $table->json('product_ids')->nullable(); // ID produk spesifik
            $table->json('category_ids')->nullable(); // ID kategori spesifik
            $table->json('service_ids')->nullable(); // ID layanan spesifik

            // Buy X Get Y settings
            $table->integer('buy_quantity')->nullable(); // Beli berapa
            $table->integer('get_quantity')->nullable(); // Dapat berapa
            $table->uuid('get_product_id')->nullable(); // Produk yang didapat gratis

            // Bundle settings
            $table->json('bundle_products')->nullable(); // Produk dalam bundle
            $table->decimal('bundle_price', 15, 2)->nullable(); // Harga bundle

            // Auto apply atau perlu kode
            $table->boolean('auto_apply')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false); // Promosi unggulan

            // Media
            $table->string('image')->nullable(); // Gambar promosi
            $table->json('terms_conditions')->nullable(); // Syarat dan ketentuan

            // Tracking
            $table->uuid('created_by');
            $table->uuid('updated_by')->nullable();
            $table->timestamps();

            // Indexes
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->index(['company_id', 'start_date', 'end_date']);
            $table->index(['type', 'is_active']);
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
