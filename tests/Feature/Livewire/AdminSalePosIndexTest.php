<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Sale\Pos\AdminSalePosIndex;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\User;
use App\Models\User\UserType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSalePosIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_pos_page_renders_for_authenticated_user_without_company(): void
    {
        $user = User::factory()->create([
            'company_id' => null,
            'email_verified_at' => now(),
        ]);
        $this->actingAs($user);

        $response = $this->get(route('user.sale.pos'));

        $response->assertStatus(200);
    }

    public function test_create_transaction_handles_missing_instalasi_farmasi_location(): void
    {
        $company = Company::create([
            'name' => 'POS Test Company',
            'code' => 'POSTC01',
            'phone' => '08123456789',
            'email' => 'pos@test.com',
            'is_main' => true,
        ]);

        $branch = Branch::create([
            'company_id' => $company->id,
            'name' => 'Main Branch',
            'is_main' => true,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'email_verified_at' => now(),
        ]);
        $this->actingAs($user);

        UserType::create(['name' => 'Umum', 'company_id' => $company->id]);

        Livewire::test(AdminSalePosIndex::class)
            ->set('type', 'non-resep')
            ->set('type_customer', 'umum')
            ->set('patient_name', 'Umum Test')
            ->call('saveTransaction')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('transactions', [
            'company_id' => $company->id,
            'type_customer' => 'umum',
        ]);
    }
}
