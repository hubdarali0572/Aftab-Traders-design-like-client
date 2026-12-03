<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductColour;
use App\Models\SaleInvoice;
use App\Models\SaleInvoiceItem;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_history_page_renders_design_elements_without_search(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('products.history'));

        $response->assertOk();
        $response->assertSee('Product History Report');
        $response->assertSee('Search Filters');
        $response->assertSee('From Date');
        $response->assertSee('To Date');
        $response->assertSee('Choose a product and date range');
        $response->assertSee('prd-titlebar', false);
        $response->assertSee('prd-fieldset', false);
    }

    public function test_history_page_renders_summary_and_transactions_after_search(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'HISTORY TEST PRODUCT',
            'pcs' => 10,
            'rate' => 100,
        ]);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'qty_godown' => 5,
            'qty_shop' => 3,
        ]);

        StockTransaction::create([
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'user_id' => $user->id,
            'type' => 'in',
            'location' => 'Godown',
            'qty' => 5,
            'balance_after' => 5,
        ]);

        $invoice = SaleInvoice::create([
            'user_id' => $user->id,
            'invoice_type' => 'credit',
            'customer_name' => 'History Customer',
            'total_amount' => 100,
            'grand_total' => 100,
            'net_amount' => 100,
        ]);

        SaleInvoiceItem::create([
            'sale_invoice_id' => $invoice->id,
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'qty' => 2,
            'type' => 'CARTON',
            'product_name' => 'HISTORY TEST PRODUCT',
            'colour' => 'BLACK',
            'rate' => 50,
            'total' => 100,
        ]);

        $response = $this->actingAs($user)->get(route('products.history', [
            'product_id' => $product->id,
            'search' => 1,
        ]));

        $response->assertOk();
        $response->assertSee('Stock Summary');
        $response->assertSee('Total Stock In');
        $response->assertSee('Total Stock Out');
        $response->assertSee('Remaining Stock');
        $response->assertSee('Sales Transaction History');
        $response->assertSee('History Customer');
        $response->assertSee('prd-stock-history-table', false);
        $response->assertSee('prd-history-summary', false);
    }
}