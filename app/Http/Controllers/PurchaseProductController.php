<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseProductRequest;
use App\Http\Requests\PurchaseProductsBulkRequest;
use App\Models\PurchaseProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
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

        return view('purchase-products.index', compact('purchaseProducts'));
    }

    /**
     * Store one or more purchase products at once.
     */
    public function store(PurchaseProductsBulkRequest $request): RedirectResponse
    {
        $items = $request->validated()['items'];

        DB::transaction(function () use ($items) {
            foreach ($items as $item) {
                PurchaseProduct::create([
                    'user_id' => auth()->id(),
                    'quantity' => $item['quantity'] ?? 0,
                    'product' => $item['product'],
                    'ctns' => $item['ctns'] ?? 0,
                    'pcs' => $item['pcs'] ?? 0,
                    'colour' => $item['colour'] ?? null,
                    'is_active' => true,
                ]);
            }
        });

        $count = count($items);
        $message = $count === 1
            ? 'Purchase Product Saved Successfully.'
            : $count . ' Purchase Products Saved Successfully.';

        return redirect()
            ->route('purchase-products.index')
            ->with('success', $message);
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
        $data['quantity'] = $data['quantity'] ?? 0;
        $data['ctns'] = $data['ctns'] ?? 0;
        $data['pcs'] = $data['pcs'] ?? 0;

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
}
