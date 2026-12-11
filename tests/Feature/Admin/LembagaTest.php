<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Support\LembagaPlaceholder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LembagaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('admin.lembaga.index'))
            ->assertRedirect(route('login'));
    }

    public function test_the_page_lists_grant_applicants(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.lembaga.index'))
            ->assertOk()
            ->assertSee('Data Lembaga Pengaju Hibah')
            ->assertSee("Masjid Jami' Baiturrahman")
            ->assertSee('PMI Kabupaten Kediri')
            ->assertSee('SKT-503/001/HIBAH/2024')
            ->assertSee('Total Nilai RAB')
            ->assertSee('Belum ada data');
    }

    public function test_skt_ijop_numbers_are_unique_and_filled(): void
    {
        $nomor = array_column(LembagaPlaceholder::daftar(), 'nomor_skt_ijop');

        $this->assertCount(count($nomor), array_unique($nomor));
        $this->assertNotContains('', $nomor);
    }
}
