<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Consultation\Consultation\Detail\AdminConsultationConsultationDetailIndex;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Product\Product;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\Transaction\TransactionProofOfAction;
use App\Models\User;
use App\Models\User\UserDetail;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminConsultationConsultationDetailIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_component_mounts_and_preserves_discount_values(): void
    {
        config(['logging.default' => 'null']);

        $company = Company::create([
            'name' => 'Test Company',
            'code' => 'TEST',
            'email' => 'test@example.com',
            'phone' => '123456',
        ]);

        $userType = UserType::create([
            'name' => 'Umum',
            'company_id' => $company->id,
        ]);

        // Create required roles for Spatie Permission with required UUIDs
        Role::create(['name' => 'Terapis', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);
        Role::create(['name' => 'Perawat', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);
        Role::create(['name' => 'Super Admin', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);
        Role::create(['name' => 'Dokter', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'user_type_id' => $userType->id,
        ]);
        $this->actingAs($user);

        UserDetail::create([
            'user_id' => $user->id,
            'birth_date' => '1990-01-01',
        ]);

        $branch = Branch::create([
            'name' => 'Test Branch',
            'company_id' => $company->id,
        ]);

        $transaction = Transaction::create([
            'patient_id' => $user->id,
            'doctor_id' => $user->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'discount' => 210000,
            'discount_type' => 'rupiah',
            'status' => 'consultation',
            'code' => 'TX-001',
            'code_consultation' => 'C-001',
            'user_type_id' => $userType->id,
        ]);

        $product = Product::create([
            'name' => 'Scaling RA+RB',
            'company_id' => $company->id,
            'is_non_stock' => true,
            'code' => 'P-001',
        ]);

        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 500000,
            'sub_total_price' => 500000,
            'type_transaction' => 'action',
            'company_id' => $company->id,
        ]);

        session(['transaction_id' => $transaction->id]);

        $component = Livewire::test(AdminConsultationConsultationDetailIndex::class)
            ->assertSet('discount', '210.000') // Check formatted representation
            ->assertSet('discount_type', 'rupiah');

        $this->assertContains('18', $component->get('tooth_options'));
        $this->assertContains('85', $component->get('tooth_options'));
    }

    public function test_simpan_preserves_item_discount_subtotal(): void
    {
        config(['logging.default' => 'null']);

        $company = Company::create([
            'name' => 'Test Company 2',
            'code' => 'TEST2',
            'email' => 'test2@example.com',
            'phone' => '1234567',
        ]);

        $userType = UserType::create([
            'name' => 'Umum',
            'company_id' => $company->id,
        ]);

        Role::firstOrCreate(['name' => 'Terapis', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);
        Role::firstOrCreate(['name' => 'Perawat', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);
        Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);
        Role::firstOrCreate(['name' => 'Dokter', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'user_type_id' => $userType->id,
        ]);
        $this->actingAs($user);

        UserDetail::create([
            'user_id' => $user->id,
            'birth_date' => '1990-01-01',
        ]);

        $branch = Branch::create([
            'name' => 'Test Branch 2',
            'company_id' => $company->id,
        ]);

        $transaction = Transaction::create([
            'patient_id' => $user->id,
            'doctor_id' => $user->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'discount' => 0,
            'discount_type' => 'rupiah',
            'status' => 'consultation',
            'code' => 'TX-002',
            'code_consultation' => 'C-002',
            'user_type_id' => $userType->id,
        ]);

        $product = Product::create([
            'name' => 'Scaling RA+RB',
            'company_id' => $company->id,
            'is_non_stock' => true,
            'code' => 'P-002',
        ]);

        $detail = TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 500000,
            'discount_type' => 'nominal',
            'discount' => 50000,
            'discount_value' => 50000,
            'sub_total_price' => 450000,
            'type_transaction' => 'action',
            'company_id' => $company->id,
        ]);

        session(['transaction_id' => $transaction->id]);

        Livewire::test(AdminConsultationConsultationDetailIndex::class)
            ->call('simpan');

        // Check if the database value was updated but preserved the discount (500000 - 50000 = 450000)
        $updatedDetail = TransactionDetail::find($detail->id);
        $this->assertEquals(450000, $updatedDetail->sub_total_price);
    }

    public function test_can_create_edit_and_delete_proof_of_action_even_when_completed(): void
    {
        config(['logging.default' => 'null']);

        $company = Company::create([
            'name' => 'Test Company 3',
            'code' => 'TEST3',
            'email' => 'test3@example.com',
            'phone' => '12345678',
        ]);

        $userType = UserType::create([
            'name' => 'Umum',
            'company_id' => $company->id,
        ]);

        Role::firstOrCreate(['name' => 'Terapis', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);
        Role::firstOrCreate(['name' => 'Perawat', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);
        Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);
        Role::firstOrCreate(['name' => 'Dokter', 'guard_name' => 'web', 'uuid' => (string) Str::uuid()]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'user_type_id' => $userType->id,
        ]);
        $this->actingAs($user);

        UserDetail::create([
            'user_id' => $user->id,
            'birth_date' => '1990-01-01',
        ]);

        $branch = Branch::create([
            'name' => 'Test Branch 3',
            'company_id' => $company->id,
        ]);

        $transaction = Transaction::create([
            'patient_id' => $user->id,
            'doctor_id' => $user->id,
            'company_id' => $company->id,
            'branch_id' => $branch->id,
            'status' => 'completed',
            'code' => 'TX-003',
            'code_consultation' => 'C-003',
            'user_type_id' => $userType->id,
        ]);

        session(['transaction_id' => $transaction->id]);

        // 1. Create proof of action
        $component = Livewire::test(AdminConsultationConsultationDetailIndex::class)
            ->set('description', 'Pembersihan karang gigi selesai')
            ->call('saveAction')
            ->assertHasNoErrors();

        $proof = TransactionProofOfAction::where('transaction_id', $transaction->id)->first();
        $this->assertNotNull($proof);
        $this->assertEquals('Pembersihan karang gigi selesai', $proof->description);

        // 2. Edit proof of action
        $component->call('editProofOfAction', $proof->id)
            ->assertSet('proof_of_action_id', $proof->id)
            ->set('description', 'Pembersihan karang gigi dan penambalan')
            ->call('saveAction')
            ->assertHasNoErrors();

        $proof->refresh();
        $this->assertEquals('Pembersihan karang gigi dan penambalan', $proof->description);

        // 3. Delete proof of action
        $component->call('deleteProofOfAction', [$proof->id]);
        $this->assertNull(TransactionProofOfAction::find($proof->id));
    }
}
