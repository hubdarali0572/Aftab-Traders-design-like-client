<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductColour;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_products_management(): void
    {
        $this->get(route('products.index'))
            ->assertRedirect(route('login'));
    }

    public function test_products_management_page_renders_reference_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('products.index'));

        $response->assertStatus(200);
        $response->assertSee('Products Management');
        $response->assertSee('Product Name:');
        $response->assertSee('PCS:');
        $response->assertSee('Rate (KG):');
        $response->assertSee('Qty (Godown)');
        $response->assertSee('Qty (Shop)');
        $response->assertSee('Detail');
        $response->assertSee('IsActive');
        $response->assertSee('Save');
        $response->assertSee('Refresh');
        $response->assertSee('Exit');
        $response->assertSee('Search by Product Name:');
        $response->assertSee('10 products per page');
        $response->assertSee('Previous');
        $response->assertSee('Next');
    }

    public function test_user_can_create_product_with_all_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('products.store'), [
            'name' => '1.2MM STILL 160BULB COPPER 18METER',
            'pcs' => 12,
            'c' => 'COPPER',
            'b' => 'B22',
            'm' => '18M',
            'kg' => '2.5',
            'rate' => '1450.50',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');

        $product = Product::where('name', '1.2MM STILL 160BULB COPPER 18METER')->firstOrFail();
        $this->assertSame($user->id, $product->user_id);
        $this->assertSame(12, $product->pcs);
        $this->assertSame('COPPER', $product->c);
        $this->assertSame('B22', $product->b);
        $this->assertSame('18M', $product->m);
        $this->assertSame('2.5', $product->kg);
        $this->assertSame('1450.50', $product->rate);
        $this->assertTrue($product->is_active);
        $this->assertSame(0, $product->colours()->count());
    }

    public function test_new_product_quantities_start_at_zero(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('products.store'), [
            'name' => '716 12V FOAM PIPE 6-12',
        ])->assertRedirect(route('products.index'));

        $product = Product::where('name', '716 12V FOAM PIPE 6-12')->firstOrFail();

        $response = $this->actingAs($user)->get(route('products.index'));
        $response->assertStatus(200);
        $response->assertSee('716 12V FOAM PIPE 6-12');
        $this->assertSame(0, $product->pcs);
        $this->assertSame('0.00', $product->rate);
    }

    public function test_product_name_is_required_and_unique(): void
    {
        $user = User::factory()->create();
        Product::create(['user_id' => $user->id, 'name' => '713 18L MOVING HEAD']);

        $this->actingAs($user)->post(route('products.store'), ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->actingAs($user)->post(route('products.store'), ['name' => '713 18L MOVING HEAD'])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('products', 1);
    }

    public function test_user_can_update_existing_product(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'user_id' => $user->id,
            'name' => '544=3014 DIRECTLEAD',
            'pcs' => 3,
            'rate' => 10,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->put(route('products.update', $product), [
            'name' => '544=3014 DIRECTLEAD UPDATED',
            'pcs' => 9,
            'c' => 'BLACK',
            'b' => 'B15',
            'm' => '10M',
            'kg' => '1.25',
            'rate' => '99.99',
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');

        $product->refresh();
        $this->assertSame('544=3014 DIRECTLEAD UPDATED', $product->name);
        $this->assertSame(9, $product->pcs);
        $this->assertSame('BLACK', $product->c);
        $this->assertSame('99.99', $product->rate);
        $this->assertTrue($product->is_active);
    }

    public function test_product_detail_form_shows_product_name_and_colours(): void
    {
        $user = User::factory()->create();
        $product = Product::create(['user_id' => $user->id, 'name' => '55741103#FLOOD LIGHT 100WATTS']);
        ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'qty_godown' => 4,
            'qty_shop' => 2,
            'rate' => 500,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('products.detail', $product));

        $response->assertStatus(200);
        $response->assertSee('Product Detail Form');
        $response->assertSee('55741103#FLOOD LIGHT 100WATTS');
        $response->assertSee('BLACK');
        $response->assertSee('Qty (Godown)');
        $response->assertSee('Qty (Shop)');
        $response->assertSee('Stock In');
        $response->assertSee('Stock Out');
        $response->assertSee('Save');
        $response->assertSee('Exit');
    }

    public function test_product_detail_form_starts_with_unchecked_default_colours(): void
    {
        $user = User::factory()->create();
        $product = Product::create(['user_id' => $user->id, 'name' => 'DEFAULT COLOURS PRODUCT']);

        $response = $this->actingAs($user)->get(route('products.detail', $product));

        $response->assertStatus(200);
        foreach (['BLACK', 'BLUE', 'GREEN', 'MULTI', 'NEON', 'NoColour', 'PINK', 'PURPLE', 'RED', 'RGB', 'WHITE', 'YELLOW'] as $colour) {
            $response->assertSee($colour);
        }
        $response->assertSee('is_active: false');
        $response->assertSee('rate: name === \'BLACK\' ? defaultRate : \'0.00\',');
        $response->assertSee('rate: \'0.00\',');
        $response->assertSee('x-if="row.is_active"');
        $response->assertSee('value="0.00"');
    }

    public function test_user_can_add_edit_and_deactivate_product_colours(): void
    {
        $user = User::factory()->create();
        $product = Product::create(['user_id' => $user->id, 'name' => '1103#FLOOD LIGHT 50WATTS']);
        $existing = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'rate' => 100,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->put(route('products.colours.save', $product), [
            'colours' => [
                [
                    'id' => $existing->id,
                    'colour' => 'BLACK MATT',
                    'rate' => '125.50',
                    'is_active' => '1',
                ],
                [
                    'colour' => 'WHITE',
                    'rate' => '130',
                    'is_active' => '1',
                ],
                [
                    'colour' => 'GREY',
                    'rate' => '140',
                ],
            ],
        ]);

        $response->assertRedirect(route('products.detail', $product));
        $response->assertSessionHas('success');

        $existing->refresh();
        $this->assertSame('BLACK MATT', $existing->colour);
        $this->assertSame('125.50', $existing->rate);
        $this->assertTrue($existing->is_active);

        $white = $product->colours()->where('colour', 'WHITE')->firstOrFail();
        $this->assertTrue($white->is_active);
        $this->assertSame('0.00', $white->qty_godown);

        $grey = $product->colours()->where('colour', 'GREY')->firstOrFail();
        $this->assertFalse($grey->is_active);
    }

    public function test_product_totals_equal_sum_of_colour_quantities(): void
    {
        $user = User::factory()->create();
        $product = Product::create(['user_id' => $user->id, 'name' => '1500 WATT FLICKER DMX']);

        ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'RED',
            'qty_godown' => 5,
            'qty_shop' => 3,
        ]);
        ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'GREEN',
            'qty_godown' => 2,
            'qty_shop' => 4,
        ]);

        $response = $this->actingAs($user)->get(route('products.index'));
        $response->assertStatus(200);

        $totals = Product::query()
            ->withSum('colours as qty_godown_total', 'qty_godown')
            ->withSum('colours as qty_shop_total', 'qty_shop')
            ->findOrFail($product->id);

        $this->assertEquals(7, $totals->qty_godown_total);
        $this->assertEquals(7, $totals->qty_shop_total);
    }

    public function test_stock_in_adds_quantity_and_records_transaction(): void
    {
        $user = User::factory()->create();
        $product = Product::create(['user_id' => $user->id, 'name' => '18L MOVING HEAD']);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'qty_godown' => 2,
            'qty_shop' => 1,
        ]);

        $form = $this->actingAs($user)->get(route('products.stock-in.create', [$product, $colour]));
        $form->assertStatus(200);
        $form->assertSee('Stock-IN');
        $form->assertSee('18L MOVING HEAD');
        $form->assertSee('BLACK');
        $form->assertSee('Add Stock');

        $response = $this->actingAs($user)->post(route('products.stock-in.store', [$product, $colour]), [
            'location' => 'Godown',
            'qty' => '8',
        ]);

        $response->assertRedirect(route('products.detail', $product));
        $response->assertSessionHas('success');

        $colour->refresh();
        $this->assertSame('10.00', $colour->qty_godown);
        $this->assertSame('1.00', $colour->qty_shop);

        $this->assertDatabaseHas('stock_transactions', [
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'user_id' => $user->id,
            'type' => 'in',
            'location' => 'Godown',
            'qty' => '8.00',
            'previous_balance' => '3.00',
            'balance_after' => '11.00',
        ]);
    }

    public function test_stock_in_quantity_must_be_greater_than_zero(): void
    {
        $user = User::factory()->create();
        $product = Product::create(['user_id' => $user->id, 'name' => 'STOCK IN VALIDATION']);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
        ]);

        $this->actingAs($user)
            ->post(route('products.stock-in.store', [$product, $colour]), [
                'location' => 'Godown',
                'qty' => '0',
            ])
            ->assertSessionHasErrors('qty');

        $this->assertSame('0.00', $colour->fresh()->qty_godown);
        $this->assertSame(0, StockTransaction::count());
    }

    public function test_stock_out_removes_quantity_and_records_reason(): void
    {
        $user = User::factory()->create();
        $product = Product::create(['user_id' => $user->id, 'name' => '12V FOAM PIPE']);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'WHITE',
            'qty_godown' => 5,
            'qty_shop' => 2,
        ]);
        StockTransaction::create([
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'user_id' => $user->id,
            'type' => 'in',
            'location' => 'Godown',
            'qty' => 7,
            'previous_balance' => 0,
            'balance_after' => 7,
        ]);

        $form = $this->actingAs($user)->get(route('products.stock-out.create', [$product, $colour]));
        $form->assertStatus(200);
        $form->assertSee('Stock-OUT');
        $form->assertSee('Reason');
        $form->assertSee('Add');
        $form->assertSee('Save');
        $form->assertSee('Refresh');
        $form->assertSee('Total CTNs');

        $response = $this->actingAs($user)->post(route('products.stock-out.store', [$product, $colour]), [
            'qty' => '4',
            'reason' => 'Sale',
        ]);

        $response->assertRedirect(route('stock-out.index', ['tab' => 'history']));
        $response->assertSessionHas('success');

        $colour->refresh();
        $this->assertSame('0.00', $colour->qty_shop);
        $this->assertSame('3.00', $colour->qty_godown);

        $this->assertDatabaseHas('stock_transactions', [
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'user_id' => $user->id,
            'type' => 'out',
            'location' => 'Shop + Godown',
            'qty' => '4.00',
            'previous_balance' => '7.00',
            'balance_after' => '3.00',
            'reason' => 'Sale',
        ]);

        $history = $this->actingAs($user)
            ->get(route('stock-out.index', ['tab' => 'history']));

        $history->assertOk();
        $history->assertSee('Stock History (In & Out)');
        $history->assertSee('Stock In');
        $history->assertSee('Stock Out');
        $history->assertSee('Shop + Godown');
        $history->assertSee('7');
        $history->assertSee('4');
        $history->assertSee('3');
        $history->assertSee($user->name);
    }

    public function test_header_stock_out_form_deducts_stock_and_shows_global_history(): void
    {
        $user = User::factory()->create(['modules' => ['Stock Management']]);
        $product = Product::create(['user_id' => $user->id, 'name' => 'HEADER STOCK PRODUCT']);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLUE',
            'qty_godown' => 6,
            'qty_shop' => 2,
        ]);
        StockTransaction::create([
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'user_id' => $user->id,
            'type' => 'in',
            'location' => 'Godown + Shop',
            'qty' => 8,
            'previous_balance' => 0,
            'balance_after' => 8,
            'reason' => 'Purchase',
        ]);
        $secondColour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'RED',
            'qty_godown' => 5,
        ]);

        $workspace = $this->actingAs($user)->get(route('stock-out.index'));
        $workspace->assertOk();
        $workspace->assertSee('Stock-OUT Form');
        $workspace->assertSee('Stock History');
        $workspace->assertDontSee('Stock History (In & Out)');
        $workspace->assertDontSee('Stock In');
        $workspace->assertSee('Quantity');
        $workspace->assertSee('CTNs');
        $workspace->assertSee('PCS');
        $workspace->assertSee('HEADER STOCK PRODUCT');
        $workspace->assertSee(route('stock-out.index'), false);
        $workspace->assertSee(route('stock-out.index', ['tab' => 'history']), false);

        $this->post(route('stock-out.store'), [
            'product_id' => $product->id,
            'items' => [[
                'product_colour_id' => $colour->id,
                'qty' => '4',
            ], [
                'product_colour_id' => $secondColour->id,
                'qty' => '2',
            ]],
            'reason' => 'Sale',
        ])->assertRedirect(route('stock-out.index', ['tab' => 'history']))
            ->assertSessionHas('success');

        $colour->refresh();
        $this->assertSame('0.00', $colour->qty_shop);
        $this->assertSame('4.00', $colour->qty_godown);
        $secondColour->refresh();
        $this->assertSame('3.00', $secondColour->qty_godown);
        $this->assertDatabaseHas('stock_transactions', [
            'product_id' => $product->id,
            'product_colour_id' => $colour->id,
            'user_id' => $user->id,
            'type' => 'out',
            'location' => 'Shop + Godown',
            'qty' => '4.00',
            'previous_balance' => '8.00',
            'balance_after' => '4.00',
            'reason' => 'Sale',
        ]);
        $this->assertDatabaseHas('stock_transactions', [
            'product_id' => $product->id,
            'product_colour_id' => $secondColour->id,
            'user_id' => $user->id,
            'type' => 'out',
            'location' => 'Godown',
            'qty' => '2.00',
            'previous_balance' => '5.00',
            'balance_after' => '3.00',
            'reason' => 'Sale',
        ]);

        $this->get(route('stock-out.index', ['tab' => 'history']))
            ->assertOk()
            ->assertSee('Stock History (In & Out)')
            ->assertSee('Stock In')
            ->assertSee('Stock Out')
            ->assertSee('Search Product or Colour')
            ->assertSee('Search or select a product and colour')
            ->assertSee('0 Records Found')
            ->assertSee('HEADER STOCK PRODUCT')
            ->assertSee('RED')
            ->assertSee('Shop + Godown')
            ->assertSee('8')
            ->assertSee('4')
            ->assertSee($user->name);
    }

    public function test_global_stock_out_rejects_all_lines_if_any_quantity_exceeds_stock(): void
    {
        $user = User::factory()->create(['modules' => ['Stock Management']]);
        $product = Product::create(['user_id' => $user->id, 'name' => 'ATOMIC STOCK PRODUCT']);
        $availableColour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLUE',
            'qty_godown' => 3,
        ]);
        $insufficientColour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'RED',
            'qty_godown' => 4,
        ]);

        $this->actingAs($user)->post(route('stock-out.store'), [
            'items' => [
                ['product_colour_id' => $availableColour->id, 'qty' => '2'],
                ['product_colour_id' => $insufficientColour->id, 'qty' => '5'],
            ],
            'reason' => 'Sale',
        ])->assertSessionHasErrors('items.1.qty');

        $this->assertSame('3.00', $availableColour->fresh()->qty_godown);
        $this->assertSame('4.00', $insufficientColour->fresh()->qty_godown);
        $this->assertSame(0, StockTransaction::count());
    }

    public function test_stock_out_cannot_exceed_available_quantity(): void
    {
        $user = User::factory()->create();
        $product = Product::create(['user_id' => $user->id, 'name' => 'INSUFFICIENT STOCK PRODUCT']);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'qty_godown' => 3,
            'qty_shop' => 0,
        ]);

        $response = $this->actingAs($user)->post(route('products.stock-out.store', [$product, $colour]), [
            'location' => 'Godown',
            'qty' => '4',
            'reason' => 'Sale',
        ]);

        $response->assertSessionHasErrors([
            'qty' => 'Insufficient stock. Available quantity is 3.',
        ]);

        $colour->refresh();
        $this->assertSame('3.00', $colour->qty_godown);
        $this->assertSame(0, StockTransaction::count());
    }

    public function test_stock_out_requires_valid_reason(): void
    {
        $user = User::factory()->create();
        $product = Product::create(['user_id' => $user->id, 'name' => 'REASON VALIDATION PRODUCT']);
        $colour = ProductColour::create([
            'product_id' => $product->id,
            'colour' => 'BLACK',
            'qty_godown' => 5,
        ]);

        $this->actingAs($user)
            ->post(route('products.stock-out.store', [$product, $colour]), [
                'location' => 'Godown',
                'qty' => '1',
                'reason' => 'Stolen',
            ])
            ->assertSessionHasErrors('reason');

        $this->assertSame('5.00', $colour->fresh()->qty_godown);
        $this->assertSame(0, StockTransaction::count());
    }

    public function test_colour_from_another_product_cannot_be_used_for_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::create(['user_id' => $user->id, 'name' => 'PRODUCT A']);
        $other = Product::create(['user_id' => $user->id, 'name' => 'PRODUCT B']);
        $colour = ProductColour::create([
            'product_id' => $other->id,
            'colour' => 'BLACK',
        ]);

        $this->actingAs($user)
            ->get(route('products.stock-in.create', [$product, $colour]))
            ->assertNotFound();
    }

    public function test_store_marks_product_deactive_when_checkbox_is_unchecked(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('products.store'), [
            'name' => 'UNCHECKED DEACTIVE PRODUCT',
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('products.deactive'));
        $response->assertSessionHas('success');

        $product = Product::where('name', 'UNCHECKED DEACTIVE PRODUCT')->firstOrFail();
        $this->assertFalse($product->is_active);
    }

    public function test_deactive_listing_shows_only_deactivated_products_with_activate_action(): void
    {
        $user = User::factory()->create();
        Product::create([
            'user_id' => $user->id,
            'name' => 'ACTIVE LISTING PRODUCT',
            'is_active' => true,
        ]);
        $deactive = Product::create([
            'user_id' => $user->id,
            'name' => 'DEACTIVE LISTING PRODUCT',
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)->get(route('products.deactive'));

        $response->assertOk();
        $response->assertSee('Deactive Products');
        $response->assertSee('DEACTIVE LISTING PRODUCT');
        $response->assertDontSee('ACTIVE LISTING PRODUCT');
        $response->assertSee(route('products.activate', $deactive), false);
        $response->assertSee('Activate Product');
    }

    public function test_activating_deactivated_product_restores_it_without_duplicates(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'RESTORED PRODUCT',
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)->patch(route('products.activate', $product));

        $response->assertRedirect(route('products.deactive'));
        $response->assertSessionHas('success');

        $product->refresh();
        $this->assertTrue($product->is_active);
        $this->assertDatabaseCount('products', 1);

        $this->actingAs($user)->get(route('products.index'))
            ->assertOk()
            ->assertSee('RESTORED PRODUCT');

        $this->actingAs($user)->get(route('products.deactive'))
            ->assertOk()
            ->assertDontSee('RESTORED PRODUCT');
    }
}
