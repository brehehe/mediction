<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Admin\Master\Doctor\AdminMasterDoctorIndex;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminMasterDoctorIndexTest extends TestCase
{
    // use RefreshDatabase;

    public function test_can_render_doctor_page()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('user.master.doctor'));

        $response->assertStatus(200);
    }

    public function test_is_satusehat_defaults_to_true()
    {
        Livewire::test(AdminMasterDoctorIndex::class)
            ->assertSet('is_satusehat', true);
    }

    public function test_cannot_save_without_satusehat_if_integration_is_enabled()
    {
        Livewire::test(AdminMasterDoctorIndex::class)
            ->set('is_satusehat', true)
            ->set('name', 'Dr. John Doe')
            ->set('nik', '')
            ->call('submit')
            ->assertHasErrors(['nik']);
    }

    public function test_validation_requires_birth_date_if_satusehat_is_disabled()
    {
        Livewire::test(AdminMasterDoctorIndex::class)
            ->set('is_satusehat', false)
            ->set('name', 'Dr. John Doe')
            ->set('birth_date', '')
            ->call('submit')
            ->assertHasErrors(['birth_date']);
    }
}
