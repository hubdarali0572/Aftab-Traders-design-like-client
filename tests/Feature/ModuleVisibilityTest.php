<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ModuleVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_only_modules_assigned_to_the_logged_in_user(): void
    {
        $user = User::factory()->create([
            'modules' => ['Retail Invoice'],
        ]);

        $response = $this->actingAs($user)->get(route('dashboard.index'));

        $response->assertStatus(200);
        $response->assertSee('Retail Invoice');
        $response->assertDontSee('Sale Invoice');
        $response->assertDontSee('Add Product');
        $response->assertDontSee('Add Accounts');
        $response->assertDontSee('User Registration Form');
    }

    public function test_superadmin_sees_all_navigation_modules_even_without_module_assignments(): void
    {
        $role = Role::create([
            'name' => 'SuperAdmin',
            'guard_name' => 'web',
        ]);
        $user = User::factory()->create([
            'modules' => [],
        ]);
        $user->assignRole($role);

        $response = $this->actingAs($user)->get(route('dashboard.index'));

        $response->assertStatus(200);
        $response->assertSee('Users');
        $response->assertSee('Definitions');
        $response->assertSee('Main Menu');
        $response->assertSee('Roles & Permissions');
        $response->assertSee('Assign Role');
        $response->assertSee('Add New');
        $response->assertSee('Add Accounts');
        $response->assertSee('Add Product');
        $response->assertSee('Sale Invoice');
        $response->assertSee('Retail Invoice');
        $response->assertSee('Payment Voucher');
        $response->assertSee('Stock OUT');
        $response->assertSee('Stock History');
        $response->assertSee('Invoice Preview Report');
        $response->assertSee('Ledger Report');
        $response->assertSee('Debitors Report');
        $response->assertSee('Day Book Report');
        $response->assertSee('CBM Report');
        $response->assertSee('Retail Sale Report');
    }

    public function test_profile_link_uses_the_same_profile_form_for_regular_users(): void
    {
        $user = User::factory()->create([
            'modules' => [],
        ]);

        $response = $this->actingAs($user)->get(route('dashboard.index', ['open' => 'profile']));

        $response->assertStatus(200);
        $response->assertSee('AFTAB TRADERS | User Profile Form');
        $response->assertSee('isOpen: true');
    }
}
