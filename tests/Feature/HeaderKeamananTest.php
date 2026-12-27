<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderKeamananTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_and_signed_in_pages_send_security_headers(): void
    {
        foreach ([$this->get(route('login')), $this->actingAs(User::factory()->admin()->create())->get(route('admin.dashboard'))] as $response) {
            $response->assertOk()
                ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        }
    }
}
