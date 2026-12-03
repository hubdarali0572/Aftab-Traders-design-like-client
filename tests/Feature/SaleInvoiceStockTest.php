<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductColour;
use App\Models\SaleInvoice;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleInvoiceStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_carton_sale_reduces_colour_stock_and_records_transaction(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'CARTON STOCK PRODUCT',
            'pcs' => 50,
            'rate' => 100,
        ]);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'qty_godown' => 6,
            'qty_shop' => 4,
        ]);

        $response = $this->actingAs($user)->postJson(route('sale-invoices.store'), [
            'customer_name' => 'Walk-in Customer',
            'invoice_type' => 'credit',
            'items' => [[
                'product_id' => $product->id,
                'product_colour_id' => $colour->id,
                'qty' => 7,
                'type' => 'CARTON',
                'colour' => 'BLACK',
                'rate' => 100,
            ]],
        ]);

        $response->assertOk();

        $colour->refresh();
        $this->assertSame('0.00', $colour->qty_shop);
        $this->assertSame('3.00', $colour->qty_godown);
        $this->assertSame(50, $product->fresh()->pcs);

        $this->assertDatabaseHas('stock_transactions', [
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'type' => 'out',
            'location' => 'Shop',
            'qty' => '4.00',
            'previous_balance' => '10.00',
            'balance_after' => '6.00',
            'reason' => 'Sale',
        ]);
        $this->assertDatabaseHas('stock_transactions', [
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'type' => 'out',
            'location' => 'Godown',
            'qty' => '3.00',
            'previous_balance' => '6.00',
            'balance_after' => '3.00',
            'reason' => 'Sale',
        ]);
    }

    public function test_pcs_sale_reduces_product_pcs_without_touching_colour_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'PCS STOCK PRODUCT',
            'pcs' => 20,
            'rate' => 50,
        ]);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'WHITE',
            'qty_godown' => 8,
        ]);

        $response = $this->actingAs($user)->postJson(route('sale-invoices.store'), [
            'customer_name' => 'Walk-in Customer',
            'invoice_type' => 'retail',
            'items' => [[
                'product_id' => $product->id,
                'product_colour_id' => $colour->id,
                'qty' => 6,
                'type' => 'PCS',
                'colour' => 'WHITE',
                'rate' => 50,
            ]],
        ]);

        $response->assertOk();

        $this->assertSame(14, $product->fresh()->pcs);
        $colour->refresh();
        $this->assertSame('8.00', $colour->qty_godown);
        $this->assertSame('0.00', $colour->qty_shop);
        $this->assertSame(0, StockTransaction::count());
    }

    public function test_carton_sale_cannot_exceed_available_carton_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'LOW CARTON PRODUCT',
            'pcs' => 50,
            'rate' => 100,
        ]);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'qty_godown' => 10,
        ]);

        $response = $this->actingAs($user)->postJson(route('sale-invoices.store'), [
            'customer_name' => 'Walk-in Customer',
            'invoice_type' => 'credit',
            'items' => [[
                'product_id' => $product->id,
                'product_colour_id' => $colour->id,
                'qty' => 12,
                'type' => 'CARTON',
                'colour' => 'BLACK',
                'rate' => 100,
            ]],
        ]);

        $response->assertStatus(422);
        $response->assertJsonPath('errors.items.0', 'Insufficient carton stock. Please add stock before generating the invoice.');

        $this->assertSame(0, SaleInvoice::count());
        $colour->refresh();
        $this->assertSame('10.00', $colour->qty_godown);
        $this->assertSame(0, StockTransaction::count());
    }

    public function test_pcs_sale_cannot_exceed_available_product_pcs(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'LOW PCS PRODUCT',
            'pcs' => 5,
            'rate' => 100,
        ]);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'qty_godown' => 10,
        ]);

        $response = $this->actingAs($user)->postJson(route('sale-invoices.store'), [
            'customer_name' => 'Walk-in Customer',
            'invoice_type' => 'retail',
            'items' => [[
                'product_id' => $product->id,
                'product_colour_id' => $colour->id,
                'qty' => 8,
                'type' => 'PCS',
                'colour' => 'BLACK',
                'rate' => 100,
            ]],
        ]);

        $response->assertStatus(422);
        $response->assertJsonPath('errors.items.0', 'Insufficient PCS stock. The selected product quantity is less than the invoice quantity.');

        $this->assertSame(0, SaleInvoice::count());
        $this->assertSame(5, $product->fresh()->pcs);
        $this->assertSame('10.00', $colour->fresh()->qty_godown);
    }
}
