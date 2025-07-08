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
        Schema::create('one_health_observations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('observation_id')->nullable();
            $table->string('id_observation')->nullable();
            $table->foreignUuid('one_health_organization_id')->nullable();
            $table->foreignUuid('one_health_practitioner_id')->nullable();
            $table->foreignUuid('one_health_patient_id')->nullable();
            $table->foreignUuid('one_health_encounter_id')->nullable();
            $table->string('subject_reference')->default('Patient/');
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
        Schema::dropIfExists('one_health_observations');
    }
};
