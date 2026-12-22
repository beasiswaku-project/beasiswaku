<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * UAT-001 s.d. UAT-005: registrasi, login, hak akses, dan akun nonaktif.
 */
class AuthTest extends DuskTestCase
{
    use DatabaseTruncation;

    public function test_mahasiswa_baru_dapat_mendaftar_akun(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/register')
                ->type('nama', 'Nadia Putri')
                ->type('nik', '3201234567890001')
                ->type('email', 'nadia.dusk@email.test')
                ->type('no_telepon', '081234567890')
                ->type('password', 'rahasia123')
                ->type('password_confirmation', 'rahasia123')
                ->check('terms')
                ->press('Buat akun')
                ->waitForLocation('/dashboard')
                ->assertSee('Halo, Nadia Putri');
        });

        $this->assertDatabaseHas('users', ['email' => 'nadia.dusk@email.test', 'role' => 'mahasiswa']);
    }

    public function test_admin_dapat_login_dan_diarahkan_ke_dashboard_admin(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@dusk.test']);

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->logout()
                ->visit('/login')
                ->type('email', $admin->email)
                ->type('password', 'password')
                ->press('Masuk')
                ->waitForLocation('/admin/dashboard')
                ->assertSee($admin->nama);
        });
    }

    public function test_login_dengan_kata_sandi_salah_ditolak(): void
    {
        $user = User::factory()->create(['email' => 'salah@dusk.test']);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->logout()
                ->visit('/login')
                ->type('email', $user->email)
                ->type('password', 'bukan-sandinya')
                ->press('Masuk')
                ->waitForText('Email atau kata sandi')
                ->assertPathIs('/login')
                ->assertGuest();
        });
    }

    public function test_mahasiswa_tidak_dapat_membuka_halaman_admin(): void
    {
        $mahasiswa = User::factory()->create();

        $this->browse(function (Browser $browser) use ($mahasiswa) {
            $browser->loginAs($mahasiswa)
                ->visit('/admin/dashboard')
                ->assertSee('403');
        });
    }

    public function test_akun_nonaktif_tidak_dapat_login(): void
    {
        $user = User::factory()->inactive()->create(['email' => 'nonaktif@dusk.test']);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->logout()
                ->visit('/login')
                ->type('email', $user->email)
                ->type('password', 'password')
                ->press('Masuk')
                ->waitForText('dinonaktifkan')
                ->assertPathIs('/login')
                ->assertGuest();
        });
    }

    public function test_pengguna_dapat_logout(): void
    {
        $mahasiswa = User::factory()->create();

        $this->browse(function (Browser $browser) use ($mahasiswa) {
            $browser->loginAs($mahasiswa)
                ->visit('/dashboard')
                ->click('aside form[action$="/logout"] button')
                ->waitForLocation('/login')
                ->assertGuest();
        });
    }
}
