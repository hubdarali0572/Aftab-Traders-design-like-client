<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductColour;
use App\Models\SaleInvoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleInvoiceTotalsTest extends TestCase
{
    use RefreshDatabase;

    public function test_discount_cannot_exceed_total_amount(): void
    {
        [$user, $product, $colour] = $this->invoiceStock();

        $response = $this->actingAs($user)->postJson(route('sale-invoices.store'), [
            'customer_name' => 'Walk-in Customer',
            'invoice_type' => 'credit',
            'discount' => 250,
            'items' => [[
                'product_id' => $product->id,
                'product_colour_id' => $colour->id,
                'qty' => 2,
                'type' => 'CARTON',
                'colour' => 'BLACK',
                'rate' => 100,
            ]],
        ]);

        $response->assertStatus(422);
        $response->assertJsonPath('errors.discount.0', 'Discount cannot be greater than the total amount.');

        $this->assertSame(0, SaleInvoice::count());
        $this->assertSame('10.00', $colour->fresh()->qty_godown);
    }

    public function test_adjusted_amount_cannot_exceed_grand_total(): void
    {
        [$user, $product, $colour] = $this->invoiceStock();

        $response = $this->actingAs($user)->postJson(route('sale-invoices.store'), [
            'customer_name' => 'Walk-in Customer',
            'invoice_type' => 'retail',
            'discount' => 0,
            'other_expenses' => 0,
            'adj_amount' => 250,
            'items' => [[
                'product_id' => $product->id,
                'product_colour_id' => $colour->id,
                'qty' => 2,
                'type' => 'CARTON',
                'colour' => 'BLACK',
                'rate' => 100,
            ]],
        ]);

        $response->assertStatus(422);
        $response->assertJsonPath('errors.adj_amount.0', 'Adjusted amount cannot be greater than the grand total.');

        $this->assertSame(0, SaleInvoice::count());
        $this->assertSame('10.00', $colour->fresh()->qty_godown);
    }

    public function test_discount_and_adjustment_keep_totals_non_negative(): void
    {
        [$user, $product, $colour] = $this->invoiceStock();

        $response = $this->actingAs($user)->postJson(route('sale-invoices.store'), [
            'customer_name' => 'Walk-in Customer',
            'invoice_type' => 'credit',
            'discount' => 50,
            'other_expenses' => 20,
            'adj_amount' => 30,
            'items' => [[
                'product_id' => $product->id,
                'product_colour_id' => $colour->id,
                'qty' => 2,
                'type' => 'CARTON',
                'colour' => 'BLACK',
                'rate' => 100,
            ]],
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('sale_invoices', [
            'customer_name' => 'Walk-in Customer',
            'total_amount' => '200.00',
            'discount' => '50.00',
            'other_expenses' => '20.00',
            'grand_total' => '170.00',
            'adj_amount' => '30.00',
            'net_amount' => '140.00',
        ]);
    }

    /**
     * @return array{0: User, 1: Product, 2: ProductColour}
     */
    private function invoiceStock(): array
    {
        $user = User::factory()->create();
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'TOTALS PRODUCT',
            'pcs' => 50,
            'rate' => 100,
        ]);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'qty_godown' => 10,
        ]);

        return [$user, $product, $colour];
    }
}
