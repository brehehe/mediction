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
        Schema::create('companies', function (Blueprint $table) {
            $table->uuid('id')->primary(); // UUID primary key
            $table->foreignUuid('company_id')->nullable(); // parent perusahan
            $table->char('code', 6); // Kode perusahaan
            $table->string('name'); // Nama perusahaan
            $table->string('email'); // Email resmi
            $table->string('phone'); // Telepon
            $table->string('website')->nullable(); // Website

            // Alamat
            $table->string('address');
            $table->string('city');
            $table->string('state');
            $table->string('postal_code');
            $table->string('country');

            // Informasi tambahan
            $table->string('logo')->nullable(); // Path logo (URL atau lokal)
            $table->string('tax_id')->nullable(); // NPWP / Tax ID
            $table->string('registration_number')->nullable(); // No. registrasi
            $table->string('industry')->nullable(); // Industri
            $table->text('description')->nullable(); // Deskripsi perusahaan

            // Status dan timestamps
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable(); // <-- Add expiration timestamp
            $table->boolean('is_central')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
