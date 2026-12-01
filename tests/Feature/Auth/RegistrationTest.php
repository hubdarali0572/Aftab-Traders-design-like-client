<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered_without_role_field(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertDontSee('name="role"', false);
        $response->assertDontSee('name="role_id"', false);
        $response->assertDontSee('name="roles"', false);
        $response->assertDontSee('name="user_type"', false);
    }

    public function test_new_users_can_register_and_receive_default_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard.index'));

        $user = User::where('email', 'test@example.com')->firstOrFail();
        $defaultRole = Role::where('name', 'User')->where('guard_name', 'web')->first();

        $this->assertNotNull($defaultRole);
        $this->assertTrue($user->hasRole('User'));
        $this->assertSame($defaultRole->id, $user->role_id);
        $this->assertSame('User', $user->user_type);
    }

    public function test_newly_registered_user_receives_permissions_configured_for_default_user_role(): void
    {
        $saleInvoicePermission = Permission::create(['name' => 'sale invoice', 'guard_name' => 'web']);
        $ledgerReportPermission = Permission::create(['name' => 'ledger report', 'guard_name' => 'web']);
        Permission::create(['name' => 'add new users', 'guard_name' => 'web']);

        $defaultRole = Role::create(['name' => 'User', 'guard_name' => 'web']);
        $defaultRole->givePermissionTo([$saleInvoicePermission, $ledgerReportPermission]);

        $this->post('/register', [
            'name' => 'Permitted User',
            'email' => 'permitted@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'permitted@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole('User'));
        $this->assertTrue($user->hasPermissionTo('sale invoice'));
        $this->assertTrue($user->can('ledger report'));
        $this->assertFalse($user->can('add new users'));
    }

    public function test_registration_ignores_client_supplied_role_input(): void
    {
        $adminPermission = Permission::create(['name' => 'add new users', 'guard_name' => 'web']);
        $superAdminRole = Role::create(['name' => 'SuperAdmin', 'guard_name' => 'web']);
        $superAdminRole->givePermissionTo($adminPermission);

        $response = $this->post('/register', [
            'name' => 'Untrusted Input User',
            'email' => 'attacker@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'SuperAdmin',
            'role_id' => $superAdminRole->id,
            'roles' => ['SuperAdmin'],
            'user_type' => 'SuperAdmin',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard.index'));

        $user = User::where('email', 'attacker@example.com')->firstOrFail();
        $defaultRole = Role::where('name', 'User')->where('guard_name', 'web')->firstOrFail();

        $this->assertTrue($user->hasRole('User'));
        $this->assertFalse($user->hasRole('SuperAdmin'));
        $this->assertSame($defaultRole->id, $user->role_id);
        $this->assertSame('User', $user->user_type);
        $this->assertFalse($user->can('add new users'));
    }

    public function test_admin_can_manage_registered_user_role_from_admin_panel(): void
    {
        $this->post('/register', [
            'name' => 'Managed User',
            'email' => 'managed@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $registeredUser = User::where('email', 'managed@example.com')->firstOrFail();
        $this->assertTrue($registeredUser->hasRole('User'));

        $admin = User::factory()->create();
        $admin->user_type = 'SuperAdmin';
        $admin->save();

        $stockPermission = Permission::create(['name' => 'stock management', 'guard_name' => 'web']);
        $managerRole = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
        $managerRole->givePermissionTo($stockPermission);

        $response = $this->actingAs($admin)->post(route('assign.role'), [
            'user_id' => [$registeredUser->id],
            'role' => 'Manager',
        ]);

        $response->assertSessionHas('success');

        $registeredUser->refresh();
        $this->assertTrue($registeredUser->hasRole('Manager'));
        $this->assertFalse($registeredUser->hasRole('User'));
        $this->assertSame($managerRole->id, $registeredUser->role_id);
        $this->assertTrue($registeredUser->can('stock management'));
    }
}
