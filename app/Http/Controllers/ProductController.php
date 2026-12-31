<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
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
            ->with(['colours:id,product_id,colour,rate,is_active'])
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
        $selectedColours = $data['selected_colours'] ?? [];
        $detailRate = $data['detail_rate'] ?? null;
        unset($data['selected_colours'], $data['detail_rate']);

        $data['user_id'] = auth()->id();
        $data['pcs'] = $data['pcs'] ?? 0;
        $data['rate'] = $data['rate'] ?? 0;
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        $product = DB::transaction(function () use ($data, $selectedColours, $detailRate) {
            $product = Product::create($data);
            $this->syncOptionalColours($product, $selectedColours, $detailRate);

            return $product;
        });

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
        $selectedColours = $data['selected_colours'] ?? [];
        $detailRate = $data['detail_rate'] ?? null;
        unset($data['selected_colours'], $data['detail_rate']);

        $data['pcs'] = $data['pcs'] ?? 0;
        $data['rate'] = $data['rate'] ?? 0;

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        DB::transaction(function () use ($product, $data, $selectedColours, $detailRate) {
            $product->update($data);
            $this->syncOptionalColours($product, $selectedColours, $detailRate);
        });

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

    /**
     * Save optional colour selections and rate into product_colours,
     * using the same columns as ProductDetailController::saveColours().
     *
     * @param  array<int, string>  $selectedColours
     */
    private function syncOptionalColours(Product $product, array $selectedColours, mixed $detailRate): void
    {
        $colours = collect($selectedColours)
            ->map(fn ($colour) => strtoupper(trim((string) $colour)))
            ->filter()
            ->unique()
            ->values();

        if ($colours->isEmpty()) {
            return;
        }

        $hasDetailRate = $detailRate !== null && $detailRate !== '';
        $existingColours = $product->colours()->get()->keyBy(
            fn ($colour) => strtoupper(trim((string) $colour->colour))
        );

        foreach ($colours as $colourName) {
            $existing = $existingColours->get($colourName);

            if ($existing) {
                $payload = ['is_active' => true];
                if ($hasDetailRate) {
                    $payload['rate'] = $detailRate;
                }
                $existing->update($payload);
                continue;
            }

            $product->colours()->create([
                'colour' => $colourName,
                'rate' => $hasDetailRate ? $detailRate : 0,
                'is_active' => true,
            ]);
        }
    }
}
