<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Master\User\AdminMasterUserIndex;
use App\Models\Spatie\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AdminMasterUserIndexTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $roles = ['Super Admin', 'Perawat', 'Terapis', 'Apoteker', 'Kasir', 'Resepsionis'];
        foreach ($roles as $roleName) {
            Role::create(['name' => $roleName, 'guard_name' => 'web']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_master_user_page_renders_for_authenticated_user_without_company(): void
    {
        $user = User::factory()->create([
            'company_id' => null,
        ]);
        $this->actingAs($user);

        $response = $this->get(route('user.master.user'));

        $response->assertStatus(200);
    }

    public function test_can_see_master_user_livewire_component(): void
    {
        $user = User::factory()->create([
            'company_id' => null,
        ]);
        $this->actingAs($user);

        $this->get(route('user.master.user'))
            ->assertSeeLivewire(AdminMasterUserIndex::class);
    }
}
