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
        Schema::create('patients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id');
            $table->longText('address')->nullable();
            $table->string('ihs_number')->nullable();
            $table->longText('identity_card')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('administrative_gender')->comment('Berisi data jenis kelamin pasien dengan tipe data code, yang nilainya mengacu pada salah satu data di terminologi dengan nama AdministrativeGender');
            $table->date('birth_date')->comment('Berisi data tanggal lahir pasien.')->nullable();
            $table->date('deceased_date')->nullable()->comment('Berisi data yang menunjukkan apakah individu tersebut meninggal atau tidak.');
            $table->string('marital_status')->comment('Berisi data status perkawinan (sipil) terakhir pasien dengan tipe data Coding, yang nilainya mengacu pada data terminologi Marital Status Codes.')->nullable();
            $table->enum('status', ['active', 'non-active', 'block'])->default('active');
            $table->softDeletes();
            $table->bigInteger('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
