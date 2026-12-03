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

class CustomerHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_history_page_renders_report_design_and_summary(): void
    {
        $user = User::factory()->create();
        $account = Account::create([
            'user_id' => $user->id,
            'account_type' => 'customer',
            'account_title' => 'History Customer',
            'name' => 'History Customer',
            'city' => 'Lahore',
        ]);

        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'HISTORY REPORT PRODUCT',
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
            'customer_name' => 'History Customer',
            'total_amount' => 200,
            'grand_total' => 200,
            'net_amount' => 200,
        ]);

        SaleInvoiceItem::create([
            'sale_invoice_id' => $invoice->id,
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'qty' => 2,
            'type' => 'CARTON',
            'product_name' => 'HISTORY REPORT PRODUCT',
            'colour' => 'BLACK',
            'rate' => 100,
            'total' => 200,
        ]);

        $response = $this->actingAs($user)->get(route('products.history.customer', [
            'account' => $account,
            'product_id' => $product->id,
        ]));

        $response->assertOk();
        $response->assertSee('Customer Product Transaction History');
        $response->assertSee('AFTAB TRADERS');
        $response->assertSee('Deals in Whole sales');
        $response->assertSee('Customer History');
        $response->assertSee('Customer Name:');
        $response->assertSee('Date Range:');
        $response->assertSee('Qty Purchased:');
        $response->assertSee('Total Invoices:');
        $response->assertSee('History Customer');
        $response->assertSee('HISTORY REPORT PRODUCT');
        $response->assertSee('prd-report-sheet', false);
        $response->assertSee('prd-report-summary', false);
        $response->assertSee('prd-report-table', false);
    }
}
