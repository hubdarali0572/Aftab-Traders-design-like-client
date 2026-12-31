<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseProductRequest;
use App\Http\Requests\PurchaseProductsBulkRequest;
use App\Models\PurchaseProduct;
use App\Models\Product;
use App\Models\ProductColour;
use App\Models\StockTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PurchaseProductController extends Controller
{
    /**
     * Display the Purchase Products workspace.
     */
    public function index(): View
    {
        $purchaseProducts = Schema::hasTable('purchase_products')
            ? PurchaseProduct::orderBy('id', 'desc')->get()
            : collect();
        $productOptions = Product::query()
            ->with(['colours' => fn ($query) => $query->where('is_active', true)->orderBy('colour')->select(['id', 'product_id', 'colour'])])
            ->orderBy('name')
            ->get(['id', 'name'])
            ->unique(fn (Product $product) => mb_strtolower(trim($product->name)))
            ->values();

        return view('purchase-products.index', compact('purchaseProducts', 'productOptions'));
    }

    /**
     * Store one or more purchase products at once.
     */
    public function store(PurchaseProductsBulkRequest $request): RedirectResponse
    {
        $items = $request->validated()['items'];
        $printLines = [];

        DB::transaction(function () use ($items, &$printLines) {
            foreach ($items as $item) {
                $ctns = (int) ($item['ctns'] ?? 0);
                $pcs = (int) ($item['pcs'] ?? 0);
                $name = trim((string) $item['product']);
                $colourName = trim((string) ($item['colour'] ?? ''));
                $normalizedName = mb_strtolower($name);
                $normalizedColour = mb_strtolower($colourName);

                $product = Product::query()->lockForUpdate()->orderBy('id')->get()
                    ->first(fn (Product $candidate) => mb_strtolower(trim($candidate->name)) === $normalizedName);

                if (! $product) {
                    $product = Product::create([
                        'user_id' => auth()->id(),
                        'name' => mb_convert_case($name, MB_CASE_TITLE, 'UTF-8'),
                        'pcs' => 0,
                        'is_active' => true,
                    ]);
                }

                $productColour = $product->colours()->lockForUpdate()->get()
                    ->first(fn (ProductColour $candidate) => mb_strtolower(trim($candidate->colour)) === $normalizedColour);

                if (! $productColour) {
                    $productColour = $product->colours()->create([
                        'colour' => $colourName,
                        'qty_godown' => 0,
                        'qty_shop' => 0,
                        'is_active' => true,
                    ]);
                }

                // Receiving stock reactivates the matched colour in Product Details.
                $productColour->is_active = true;

                foreach ([['Godown', 'qty_godown', $ctns], ['Shop', 'qty_shop', $pcs]] as [$location, $column, $qty]) {
                    if ($qty < 1) {
                        continue;
                    }

                    $previous = (float) $productColour->{$column};
                    $productColour->{$column} = $previous + $qty;

                    StockTransaction::create([
                        'product_id' => $product->id,
                        'product_colour_id' => $productColour->id,
                        'user_id' => auth()->id(),
                        'type' => 'in',
                        'location' => $location,
                        'qty' => $qty,
                        'previous_balance' => $previous,
                        'balance_after' => $previous + $qty,
                        'reason' => 'Purchase',
                        'created_at' => business_now(),
                    ]);

                    $printLines[] = [
                        'product' => $product->name,
                        'colour' => $productColour->colour,
                        'location' => $location,
                        'previous_qty' => $previous,
                        'add_qty' => $qty,
                        'total_qty' => $previous + $qty,
                    ];
                }
                if ($ctns < 1 && $pcs < 1) {
                    $printLines[] = [
                        'product' => $product->name,
                        'colour' => $productColour->colour,
                        'location' => '-',
                        'previous_qty' => 0,
                        'add_qty' => 0,
                        'total_qty' => 0,
                    ];
                }
                $productColour->save();

                PurchaseProduct::create([
                    'user_id' => auth()->id(),
                    'product' => $product->name,
                    'ctns' => $ctns,
                    'pcs' => $pcs,
                    'price' => 0,
                    'total' => 0,
                    'colour' => $productColour->colour,
                    'is_active' => true,
                    'created_at' => business_now(),
                ]);
            }
        });

        $count = count($items);
        $message = $count === 1
            ? 'Purchase Product Saved Successfully.'
            : $count . ' Purchase Products Saved Successfully.';

        return redirect()
            ->route('purchase-products.index')
            ->with('success', $message)
            ->with('purchase_print', [
                'saved_at' => business_datetime(now(), 'd/m/Y h:i A'),
                'saved_by' => auth()->user()->name ?? '',
                'items' => $printLines,
            ]);
    }

    /**
     * Display a single purchase product.
     */
    public function show(PurchaseProduct $purchaseProduct): View
    {
        return view('purchase-products.show', compact('purchaseProduct'));
    }

    /**
     * Show the form for editing a purchase product.
     */
    public function edit(PurchaseProduct $purchaseProduct): View
    {
        return view('purchase-products.edit', compact('purchaseProduct'));
    }

    /**
     * Update an existing purchase product.
     */
    public function update(PurchaseProductRequest $request, PurchaseProduct $purchaseProduct): RedirectResponse
    {
        $data = $request->validated();
        $data['ctns'] = (int) ($data['ctns'] ?? 0);
        $data['pcs'] = (int) ($data['pcs'] ?? 0);
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $purchaseProduct->update($data);

        return redirect()
            ->route('purchase-products.index')
            ->with('success', 'Purchase Product Updated Successfully.');
    }

    /**
     * Remove the specified purchase product.
     */
    public function destroy(PurchaseProduct $purchaseProduct): RedirectResponse
    {
        $purchaseProduct->delete();

        return redirect()
            ->route('purchase-products.index')
            ->with('success', 'Purchase Product Deleted Successfully.');
    }

    /**
     * Verify the logged-in user's password before showing purchase print preview.
     */
    public function verifyPassword(Request $request): JsonResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($request->password, auth()->user()->password)) {
            return response()->json([
                'message' => 'Invalid password. Please try again.',
            ], 422);
        }

        return response()->json([
            'verified' => true,
        ]);
    }
}
