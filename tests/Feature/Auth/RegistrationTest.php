<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    // Registrasi publik sengaja dimatikan di routes/auth.php
    // (portofolio hanya punya akun admin), jadi route-nya harus tidak ada.

    public function test_registration_screen_is_disabled(): void
    {
        $this->get('/register')->assertStatus(404);
    }

    public function test_registration_endpoint_is_disabled(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertStatus(404);

        $this->assertGuest();
    }
}
