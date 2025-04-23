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
        Schema::create('patient_relationship_contacts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id');
            $table->string('name_use')->comment('Berisi data dengan tipe data code, yang nilainya mengacu pada data terminologi IdentifierUse');
            $table->string('name_text')->comment('Berisi data nama lengkap kontak');
            $table->jsonb('telecoms')->nullable();
            $table->jsonb('relationships')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->bigInteger('order')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_relationship_contacts');
    }
};
