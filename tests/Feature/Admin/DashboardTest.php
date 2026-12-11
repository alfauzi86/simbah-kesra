<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_the_dashboard_shows_grant_recipient_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Penerima Hibah')
            ->assertSee('Total Penyaluran')
            ->assertSee('Dana Tersalurkan')
            ->assertSee("Masjid Jami' Baiturrahman")
            ->assertSee('PMI Kabupaten Kediri')
            ->assertSee('NPCI Kabupaten Kediri')
            ->assertSee('Rekap Tahunan')
            ->assertSee('Rincian Penerima Hibah');
    }

    public function test_the_dashboard_lists_prospective_recipients_for_2027_and_2028(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Calon Penerima Hibah')
            ->assertSee('Tahun Anggaran')
            ->assertSee('2027')
            ->assertSee('2028')
            ->assertSee('Masjid Al-Hikmah')
            ->assertSee('Masjid Baiturrahim');
    }
}
