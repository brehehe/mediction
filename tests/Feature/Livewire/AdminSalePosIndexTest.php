<?php

namespace Tests\Feature\Livewire;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $company = \App\Models\Company\Company::create([
            'name' => 'POS Test Company',
            'code' => 'POSTC01',
            'phone' => '08123456789',
            'email' => 'pos@test.com',
            'is_main' => true,
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'email_verified_at' => now(),
        ]);
        $this->actingAs($user);

        \Livewire\Livewire::test(\App\Livewire\Admin\Sale\Pos\AdminSalePosIndex::class)
            ->set('type', 'non-resep')
            ->set('type_customer', 'umum')
            ->call('saveTransaction')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('transactions', [
            'company_id' => $company->id,
            'type_customer' => 'umum',
        ]);
    }
}
