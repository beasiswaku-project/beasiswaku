<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgressSprintTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_links_to_the_sprint_progress_page(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.progress-sprint'));
    }

    public function test_admin_can_view_sprint_one_progress(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.progress-sprint'))
            ->assertOk()
            ->assertSeeText('Progress Sprint 1')
            ->assertSeeText('PBI-01')
            ->assertSeeText('PBI-12')
            ->assertSeeText('Esai/Motivasi')
            ->assertSee(route('admin.pendaftaran.index'));
    }

    public function test_student_cannot_view_sprint_progress(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.progress-sprint'))
            ->assertForbidden();
    }
}
