<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test login page renders successfully.
     */
    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /**
     * Test successful authentication and redirect.
     */
    public function test_successful_authentication_redirects(): void
    {
        $user = User::factory()->create([
            'email' => 'testadmin@gymcrm.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'testadmin@gymcrm.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
    }

    /**
     * Test failed login.
     */
    public function test_failed_login_displays_error(): void
    {
        $response = $this->post('/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpass',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
