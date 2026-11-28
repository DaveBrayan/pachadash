<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_usuarios_page_returns_successful_response(): void
    {
        $response = $this->get('/usuarios');
        $response->assertStatus(200);
    }

    public function test_ajustes_page_returns_successful_response(): void
    {
        $response = $this->get('/ajustes');
        $response->assertStatus(200);
    }

    public function test_login_page_returns_successful_response(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }
}
