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
}
