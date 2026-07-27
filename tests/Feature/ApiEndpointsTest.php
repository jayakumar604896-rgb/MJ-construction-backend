<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_company_settings_api_returns_success()
    {
        $response = $this->getJson('/api/v1/settings');
        $response->assertStatus(200)
                 ->assertJsonPath('success', true)
                 ->assertJsonPath('data.site_name', 'MJ Construction');
    }

    public function test_hero_sliders_api_returns_slides()
    {
        $response = $this->getJson('/api/v1/hero-sliders');
        $response->assertStatus(200)
                 ->assertJsonPath('success', true);
    }

    public function test_services_api_returns_services_list()
    {
        $response = $this->getJson('/api/v1/services');
        $response->assertStatus(200)
                 ->assertJsonPath('success', true);
    }

    public function test_packages_api_returns_packages_list()
    {
        $response = $this->getJson('/api/v1/packages');
        $response->assertStatus(200)
                 ->assertJsonPath('success', true);
    }

    public function test_roles_and_permissions_api()
    {
        $response = $this->getJson('/api/v1/roles');
        $response->assertStatus(200)
                 ->assertJsonPath('success', true);
    }

    public function test_contact_enquiry_submission()
    {
        $response = $this->postJson('/api/v1/contact', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '9876543210',
            'message' => 'Interested in building construction package.',
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('success', true);
    }
}
