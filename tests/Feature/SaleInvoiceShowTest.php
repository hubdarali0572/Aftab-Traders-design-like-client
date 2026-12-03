<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Product;
use App\Models\ProductColour;
use App\Models\SaleInvoice;
use App\Models\SaleInvoiceItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleInvoiceShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoice_details_page_renders_customer_and_product_summary(): void
    {
        $user = User::factory()->create();
        $account = Account::create([
            'user_id' => $user->id,
            'account_type' => 'customer',
            'account_title' => 'Test Customer',
            'name' => 'Test Customer',
            'phone' => '0300-1234567',
        ]);

        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'INVOICE TEST PRODUCT',
            'pcs' => 10,
            'rate' => 100,
        ]);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'qty_godown' => 5,
            'qty_shop' => 3,
        ]);

        $invoice = SaleInvoice::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'invoice_type' => 'credit',
            'customer_name' => 'Test Customer',
            'total_amount' => 500,
            'discount' => 20,
            'other_expenses' => 10,
            'grand_total' => 490,
            'adj_amount' => 0,
            'net_amount' => 490,
        ]);

        SaleInvoiceItem::create([
            'sale_invoice_id' => $invoice->id,
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'qty' => 2,
            'type' => 'CARTON',
            'product_name' => 'INVOICE TEST PRODUCT',
            'colour' => 'BLACK',
            'rate' => 250,
            'total' => 500,
        ]);

        $response = $this->actingAs($user)->get(route('sale-invoices.show', $invoice));

        $response->assertOk();
        $response->assertSee('Sale Invoice Details');
        $response->assertSee('AFTAB TRADERS');
        $response->assertSee('Deals in Whole sales');
        $response->assertSee('Customer Name');
        $response->assertSee('Product Name');
        $response->assertSee('Net Amount');
        $response->assertSee('Test Customer');
        $response->assertSee('0300-1234567');
        $response->assertSee('INVOICE TEST PRODUCT');
        $response->assertSee('prd-report-sheet', false);
        $response->assertSee('prd-report-table', false);
        $response->assertSee('prd-report-summary', false);
    }
}
