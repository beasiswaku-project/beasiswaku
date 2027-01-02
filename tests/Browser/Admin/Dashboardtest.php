<?php

namespace Tests\Browser\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class DashboardTest extends DuskTestCase
{
    use DatabaseTruncation;

    public function test_admin_melihat_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/admin/dashboard')
                ->assertSee('Beasiswa aktif')
                ->assertSee('Total pendaftar')
                ->assertSee('Rasio diterima');
        });
    }

    public function test_admin_membuka_kesenjangan(): void
    {
        $admin = User::factory()->admin()->create();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/admin/dashboard')
                ->clickLink('Dashboard kesenjangan')
                ->assertPathIs('/admin/dashboard/kesenjangan');
        });
    }
}