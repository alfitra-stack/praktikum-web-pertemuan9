<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class FilterBukuTest extends TestCase
{
    public function test_pembaca_cari_laravel_hanya_bk002_tanpa_aksi(): void
    {
        $pembaca = User::where('email', 'pembaca@example.test')->firstOrFail();

        $this->actingAs($pembaca)->get('/buku?cari=Laravel')
            ->assertOk()
            ->assertSee('BK002')
            ->assertDontSee('BK001')
            ->assertDontSee('Aksi');
    }

    public function test_admin_cari_laravel_melihat_bk002_dan_aksi(): void
    {
        $admin = User::where('email', 'mahasiswa@example.test')->firstOrFail();

        $this->actingAs($admin)->get('/buku?cari=Laravel')
            ->assertOk()
            ->assertSee('BK002')
            ->assertDontSee('BK001')
            ->assertSee('Aksi');
    }

    public function test_cari_tidak_ada_menampilkan_pesan_kosong(): void
    {
        $pembaca = User::where('email', 'pembaca@example.test')->firstOrFail();

        $this->actingAs($pembaca)->get('/buku?cari=TidakAda')
            ->assertOk()
            ->assertSee('Buku tidak ditemukan.');
    }

    public function test_masukan_tidak_valid_kembali_ke_daftar_dengan_pesan(): void
    {
        $admin = User::where('email', 'mahasiswa@example.test')->firstOrFail();

        $this->actingAs($admin)->get('/buku?kategori_id=abc')
            ->assertRedirect(route('buku.index'))
            ->assertSessionHasErrors('kategori_id');
    }

    public function test_pembaca_tidak_boleh_membuka_form_tambah(): void
    {
        $pembaca = User::where('email', 'pembaca@example.test')->firstOrFail();

        $this->actingAs($pembaca)->get('/buku/create')->assertForbidden();
    }

    public function test_pengunjung_tanpa_login_dialihkan_ke_login(): void
    {
        $this->get('/buku?cari=Laravel')->assertRedirect('/login');
    }
}
