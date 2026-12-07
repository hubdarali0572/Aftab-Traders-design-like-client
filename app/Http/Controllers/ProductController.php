<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display the Products Management workspace (active products).
     */
    public function index(): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->withSum('colours as qty_godown_total', 'qty_godown')
            ->withSum('colours as qty_shop_total', 'qty_shop')
            ->orderBy('id', 'asc')
            ->get();

        return view('products.index', compact('products'));
    }

    /**
     * Display deactivated products.
     */
    public function deactive(): View
    {
        $products = Product::query()
            ->where('is_active', false)
            ->withSum('colours as qty_godown_total', 'qty_godown')
            ->withSum('colours as qty_shop_total', 'qty_shop')
            ->orderBy('id', 'asc')
            ->get();

        return view('products.deactive', compact('products'));
    }

    /**
     * Store a newly created product.
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['pcs'] = $data['pcs'] ?? 0;
        $data['rate'] = $data['rate'] ?? 0;
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        $product = Product::create($data);

        $redirectRoute = $product->is_active ? 'products.index' : 'products.deactive';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Product Saved Successfully.');
    }

    /**
     * Update an existing product.
     */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $data['pcs'] = $data['pcs'] ?? 0;
        $data['rate'] = $data['rate'] ?? 0;

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $product->update($data);

        $redirectRoute = $product->is_active ? 'products.index' : 'products.deactive';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Product Updated Successfully.');
    }

    /**
     * Activate a deactivated product.
     */
    public function activate(Product $product): RedirectResponse
    {
        $product->update(['is_active' => true]);

        return redirect()
            ->route('products.deactive')
            ->with('success', 'Product Activated Successfully.');
    }
}
