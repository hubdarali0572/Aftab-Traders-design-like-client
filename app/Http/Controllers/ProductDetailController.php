<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductColoursRequest;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductDetailController extends Controller
{
    /**
     * Show the Product Detail Form for a specific product.
     */
    public function show(Product $product): View
    {
        $product->load([
            'colours' => fn ($query) => $query->orderBy('id'),
        ]);

        return view('products.detail', compact('product'));
    }

    /**
     * Save all colour rows for a product (add, edit and activate/deactivate).
     */
    public function saveColours(ProductColoursRequest $request, Product $product): RedirectResponse
    {
        $rows = collect($request->validated('colours') ?? [])
            ->filter(fn ($row) => is_array($row) && filled($row['colour'] ?? null));

        try {
            DB::transaction(function () use ($product, $rows) {
                foreach ($rows as $row) {
                    $payload = [
                        'colour' => trim((string) $row['colour']),
                        'rate' => $row['rate'] ?? 0,
                        'is_active' => !empty($row['is_active']),
                    ];

                    if (!empty($row['id'])) {
                        $colour = $product->colours()->whereKey($row['id'])->first();

                        if (!$colour) {
                            abort(404);
                        }

                        $colour->update($payload);
                        continue;
                    }

                    $product->colours()->create($payload);
                }
            });
        } catch (QueryException $exception) {
            if ($exception->getCode() === '23000') {
                return redirect()
                    ->route('products.detail', $product)
                    ->withInput()
                    ->with('error', 'A colour with the same name already exists for this product. Please use a different colour name.');
            }

            throw $exception;
        }

        return redirect()
            ->route('products.detail', $product)
            ->with('success', 'Product Detail Saved Successfully.');
    }
}
