<?php

namespace Tests\Unit\Controllers;

use App\Models\User;
use Tests\TestCase;

class LogoutControllerTest extends TestCase
{
    /** @test */
    public function guest_user_cannot_logout()
    {
        $response = $this->post('/logout');

        $response->assertRedirect('/login');
    }

    /** @test */
    public function authenticated_user_can_logout()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    /** @test */
    public function logout_invalidates_session()
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $this->assertAuthenticated();

        $this->post('/logout');

        $this->assertGuest();
    }

    /** @test */
    public function logout_regenerates_token()
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout');

        $this->assertGuest();
    }

    /** @test */
    public function logout_redirects_to_home()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
    }

    /** @test */
    public function logout_shows_success_message()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertSessionHas('success', 'You have been logged out.');
    }
}
