<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Service;
use App\Models\Package;
use App\Models\GalleryItem;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrmTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->adminUser = User::where('email', 'admin@mjconstruction.com')->first();
    }

    public function test_admin_login_screen_loads()
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200)
                 ->assertSee('MJ');
    }

    public function test_admin_authentication_and_dashboard_access()
    {
        $response = $this->actingAs($this->adminUser)->get('/admin/dashboard');
        $response->assertStatus(200)
                 ->assertSee('Dashboard Overview');
    }

    public function test_service_crud_operations()
    {
        // 1. Create (Add)
        $response = $this->actingAs($this->adminUser)
            ->from('/admin/services')
            ->post('/admin/services', [
                'title' => 'Structural Audit',
                'category' => 'Engineering',
                'short_desc' => 'Comprehensive RCC audit.',
                'sort_order' => 5,
            ]);
        $response->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['title' => 'Structural Audit']);

        $service = Service::where('title', 'Structural Audit')->first();

        // 2. Update (Edit)
        $response = $this->actingAs($this->adminUser)
            ->from('/admin/services')
            ->put('/admin/services/' . $service->id, [
                'title' => 'Structural Audit & Safety Inspection',
                'category' => 'Engineering',
                'short_desc' => 'Updated RCC audit description.',
                'sort_order' => 5,
            ]);
        $response->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['title' => 'Structural Audit & Safety Inspection']);

        // 3. Delete
        $response = $this->actingAs($this->adminUser)
            ->from('/admin/services')
            ->delete('/admin/services/' . $service->id);
        $response->assertRedirect('/admin/services');
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_package_crud_operations()
    {
        // Add Package
        $response = $this->actingAs($this->adminUser)
            ->from('/admin/packages')
            ->post('/admin/packages', [
                'name' => 'Ultra Luxury Package',
                'price_per_sqft' => '₹2,999',
                'tagline' => 'Italian Marble & Custom Automation',
                'sort_order' => 4,
            ]);
        $response->assertRedirect('/admin/packages');
        $this->assertDatabaseHas('packages', ['name' => 'Ultra Luxury Package']);

        $pkg = Package::where('name', 'Ultra Luxury Package')->first();

        // Delete Package
        $response = $this->actingAs($this->adminUser)
            ->from('/admin/packages')
            ->delete('/admin/packages/' . $pkg->id);
        $response->assertRedirect('/admin/packages');
        $this->assertDatabaseMissing('packages', ['id' => $pkg->id]);
    }
}
