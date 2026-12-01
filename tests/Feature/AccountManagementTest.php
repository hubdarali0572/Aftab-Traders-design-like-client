<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_accounts_management(): void
    {
        $this->get(route('accounts.index'))
            ->assertRedirect(route('login'));
    }

    public function test_accounts_management_page_renders_reference_fields_and_definitions_tab(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('accounts.index'));

        $response->assertStatus(200);
        $response->assertSee('Accounts Manager');
        $response->assertSee('Supplier / Customer Details');
        $response->assertSee('Supplier Particulars');
        $response->assertSee('Add Accounts');
        $response->assertSee('Add Product');
        $response->assertSee('Send SMS');
        $response->assertSee('SMS Status');
        $response->assertSee('Search By Name:');
    }

    public function test_user_can_create_account_with_all_fields(): void
    {
        $user = User::factory()->create();

        $payload = [
            'account_type' => 'Supplier',
            'account_title' => 'Zia Electric Co.',
            'name' => 'ZIA ELECTRIC',
            'email' => 'zia@example.com',
            'phone' => '041-1234567',
            'country' => 'Pakistan',
            'city_type' => 'Local',
            'city' => 'FAISALABAD',
            'address' => 'Clock Tower Market, Faisalabad',
            'comments' => 'Preferred lighting supplier',
            'mobile_1' => '0300-1111111',
            'mobile_2' => '0300-2222222',
            'mobile_3' => '0300-3333333',
            'mobile_4' => '0300-4444444',
            'bank_account_title' => 'Zia Electric Traders',
            'bank_account_no' => 'PK12HABB000012345678',
            'bank_name' => 'HBL',
            'fax' => '041-7654321',
            'supplier_email' => 'accounts@zia.example.com',
            'is_active' => '1',
        ];

        $response = $this->actingAs($user)->post(route('accounts.store'), $payload);

        $response->assertRedirect(route('accounts.index'));
        $response->assertSessionHas('success');

        $account = Account::where('name', 'ZIA ELECTRIC')->firstOrFail();
        $this->assertSame($user->id, $account->user_id);
        $this->assertSame('Supplier', $account->account_type);
        $this->assertSame('Zia Electric Co.', $account->account_title);
        $this->assertSame('FAISALABAD', $account->city);
        $this->assertSame('0300-3333333', $account->mobile_3);
        $this->assertSame('HBL', $account->bank_name);
        $this->assertTrue($account->is_active);
        $this->assertTrue($account->creator->is($user));
    }

    public function test_account_creation_validates_required_and_email_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('accounts.store'), [
            'account_type' => 'InvalidType',
            'name' => '',
            'email' => 'not-an-email',
            'city_type' => 'InvalidCityType',
        ]);

        $response->assertSessionHasErrors(['account_type', 'name', 'email', 'city_type']);
        $this->assertDatabaseCount('accounts', 0);
    }

    public function test_user_can_update_existing_account_including_inactive_status(): void
    {
        $user = User::factory()->create();
        $account = Account::create([
            'user_id' => $user->id,
            'account_type' => 'Customer',
            'name' => 'SOHNI ELECTRIC',
            'city_type' => 'Local',
            'city' => 'GUJRANWALA',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->put(route('accounts.update', $account), [
            'account_type' => 'Supplier',
            'account_title' => 'Sohni Traders',
            'name' => 'SOHNI ELECTRIC UPDATED',
            'email' => 'sohni@example.com',
            'phone' => '055-123456',
            'country' => 'Pakistan',
            'city_type' => 'Outstation',
            'city' => 'LAHORE',
            'address' => 'Hall Road, Lahore',
            'comments' => 'Updated comment',
            'mobile_1' => '0321-0000001',
            'bank_account_title' => 'Sohni Bank Title',
            'bank_account_no' => '987654321',
            'bank_name' => 'Meezan Bank',
            'fax' => '055-999999',
            'supplier_email' => 'bank@sohni.example.com',
        ]);

        $response->assertRedirect(route('accounts.index'));
        $response->assertSessionHas('success');

        $account->refresh();
        $this->assertSame('Supplier', $account->account_type);
        $this->assertSame('SOHNI ELECTRIC UPDATED', $account->name);
        $this->assertSame('Outstation', $account->city_type);
        $this->assertSame('LAHORE', $account->city);
        $this->assertSame('Meezan Bank', $account->bank_name);
        $this->assertFalse($account->is_active);
    }

    public function test_user_can_delete_account(): void
    {
        $user = User::factory()->create();
        $account = Account::create([
            'user_id' => $user->id,
            'account_type' => 'Customer',
            'name' => 'TEMP CUSTOMER',
            'city_type' => 'Local',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->delete(route('accounts.destroy', $account));

        $response->assertRedirect(route('accounts.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('accounts', ['id' => $account->id]);
    }
}
