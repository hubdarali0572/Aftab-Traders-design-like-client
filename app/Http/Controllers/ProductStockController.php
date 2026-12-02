<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductColour;
use App\Models\StockTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductStockController extends Controller
{
    /**
     * Locations that stock can be moved between.
     *
     * @var list<string>
     */
    private const LOCATIONS = ['Godown', 'Shop'];

    /**
     * Reasons allowed for stock-out.
     *
     * @var list<string>
     */
    private const REASONS = ['Sale', 'Transfer', 'Damage', 'Return'];

    /**
     * Show the Stock-IN form for a colour.
     */
    public function createIn(Product $product, ProductColour $colour): View
    {
        $this->ensureColourBelongsToProduct($product, $colour);

        return view('products.stock-in', compact('product', 'colour'));
    }

    /**
     * Add stock to the selected location and save a transaction record.
     */
    public function storeIn(Request $request, Product $product, ProductColour $colour): RedirectResponse
    {
        $this->ensureColourBelongsToProduct($product, $colour);

        $data = $request->validate([
            'location' => ['required', Rule::in(self::LOCATIONS)],
            'qty' => ['required', 'numeric', 'gt:0'],
        ], [
            'location.required' => 'Please select a location.',
            'location.in' => 'Please select a valid location.',
            'qty.required' => 'Stock-IN Qty is required.',
            'qty.numeric' => 'Stock-IN Qty must be a valid number.',
            'qty.gt' => 'Stock-IN Qty must be greater than zero.',
        ]);

        DB::transaction(function () use ($request, $product, $colour, $data) {
            $freshColour = ProductColour::whereKey($colour->id)->lockForUpdate()->firstOrFail();
            $column = $data['location'] === 'Godown' ? 'qty_godown' : 'qty_shop';

            $freshColour->{$column} = (float) $freshColour->{$column} + (float) $data['qty'];
            $freshColour->save();

            StockTransaction::create([
                'product_id' => $product->id,
                'product_colour_id' => $freshColour->id,
                'user_id' => auth()->id(),
                'type' => 'in',
                'location' => $data['location'],
                'qty' => $data['qty'],
                'balance_after' => $freshColour->{$column},
            ]);
        });

        return redirect()
            ->route('products.detail', $product)
            ->with('success', 'Stock added successfully.');
    }

    /**
     * Show the Stock-OUT form for a colour.
     */
    public function createOut(Product $product, ProductColour $colour): View
    {
        $this->ensureColourBelongsToProduct($product, $colour);

        return view('products.stock-out', compact('product', 'colour'));
    }

    /**
     * Remove stock from the selected location and save a transaction record.
     */
    public function storeOut(Request $request, Product $product, ProductColour $colour): RedirectResponse
    {
        $this->ensureColourBelongsToProduct($product, $colour);

        $data = $request->validate([
            'location' => ['required', Rule::in(self::LOCATIONS)],
            'qty' => ['required', 'numeric', 'gt:0'],
            'reason' => ['required', Rule::in(self::REASONS)],
        ], [
            'location.required' => 'Please select a location.',
            'location.in' => 'Please select a valid location.',
            'qty.required' => 'Stock-OUT Qty is required.',
            'qty.numeric' => 'Stock-OUT Qty must be a valid number.',
            'qty.gt' => 'Stock-OUT Qty must be greater than zero.',
            'reason.required' => 'Please select a reason.',
            'reason.in' => 'Please select a valid reason.',
        ]);

        DB::transaction(function () use ($product, $colour, $data) {
            $freshColour = ProductColour::whereKey($colour->id)->lockForUpdate()->firstOrFail();
            $column = $data['location'] === 'Godown' ? 'qty_godown' : 'qty_shop';
            $available = (float) $freshColour->{$column};

            if ((float) $data['qty'] > $available) {
                throw ValidationException::withMessages([
                    'qty' => 'Insufficient stock. Available quantity is '.$this->formatQty($available).'.',
                ]);
            }

            $freshColour->{$column} = $available - (float) $data['qty'];
            $freshColour->save();

            StockTransaction::create([
                'product_id' => $product->id,
                'product_colour_id' => $freshColour->id,
                'user_id' => auth()->id(),
                'type' => 'out',
                'location' => $data['location'],
                'qty' => $data['qty'],
                'balance_after' => $freshColour->{$column},
                'reason' => $data['reason'],
            ]);
        });

        return redirect()
            ->route('products.detail', $product)
            ->with('success', 'Stock removed successfully.');
    }

    /**
     * Prevent access to a colour that belongs to another product.
     */
    private function ensureColourBelongsToProduct(Product $product, ProductColour $colour): void
    {
        abort_unless((int) $colour->product_id === (int) $product->id, 404);
    }

    /**
     * Format a quantity for validation messages.
     */
    private function formatQty(float $qty): string
    {
        return rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.') ?: '0';
    }
}
