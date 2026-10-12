<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Consultation\Patient\Detail\AdminConsultationPatientDetailIndex;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionProofOfAction;
use App\Models\User;
use App\Models\User\UserDetail;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminConsultationPatientDetailIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_manage_proof_of_action_in_patient_detail(): void
    {
        config(['logging.default' => 'null']);

        $company = Company::create([
            'name' => 'Patient Company',
            'code' => 'PTEST',
            'email' => 'ptest@example.com',
            'phone' => '123456789',
        ]);

        $userType = UserType::create([
            'name' => 'Umum',
            'company_id' => $company->id,
        ]);

        $doctor = User::factory()->create([
            'company_id' => $company->id,
            'user_type_id' => $userType->id,
        ]);
        $this->actingAs($doctor);

        $patient = User::factory()->create([
            'company_id' => $company->id,
            'user_type_id' => $userType->id,
        ]);

        UserDetail::create([
            'user_id' => $patient->id,
            'birth_date' => '1995-05-05',
        ]);

        $branch = Branch::create([
            'name' => 'Branch Test',
            'company_id' => $company->id,
        ]);

        $transaction = Transaction::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'status' => 'completed',
            'code' => 'TX-PAT-001',
            'code_consultation' => 'C-PAT-001',
            'user_type_id' => $userType->id,
        ]);

        session(['patient_id' => $patient->id]);

        // 1. Create proof of action
        $component = Livewire::test(AdminConsultationPatientDetailIndex::class, ['id' => $patient->id])
            ->call('changeTab', 'bukti-tindakan')
            ->call('createProofOfAction')
            ->set('proof_transaction_id', $transaction->id)
            ->set('proof_description', 'Foto sebelum dan setelah bleaching')
            ->call('saveProofOfAction')
            ->assertHasNoErrors();

        $proof = TransactionProofOfAction::where('transaction_id', $transaction->id)->first();
        $this->assertNotNull($proof);
        $this->assertEquals('Foto sebelum dan setelah bleaching', $proof->description);

        // 2. Edit proof of action
        $component->call('editProofOfAction', $proof->id)
            ->assertSet('proof_of_action_id', $proof->id)
            ->set('proof_description', 'Foto sebelum dan setelah bleaching lengkap')
            ->call('saveProofOfAction')
            ->assertHasNoErrors();

        $proof->refresh();
        $this->assertEquals('Foto sebelum dan setelah bleaching lengkap', $proof->description);

        // 3. Delete proof of action
        $component->call('deleteProofOfAction', [$proof->id]);
        $this->assertNull(TransactionProofOfAction::find($proof->id));
    }
}
