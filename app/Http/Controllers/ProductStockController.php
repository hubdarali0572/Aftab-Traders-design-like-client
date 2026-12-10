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
     * Stock-out is a transfer from Godown to Shop.
     *
     * @var list<string>
     */
    private const TRANSFER_REASON = 'Transfer';

    /**
     * Show the Stock-OUT workspace for product selection and complete history.
     */
    public function index(Request $request): View
    {
        $products = Product::with(['colours' => fn ($query) => $query->orderBy('colour')])
            ->orderBy('name')
            ->get();
        $productOptions = [];

        foreach ($products as $product) {
            $colours = [];
            foreach ($product->colours as $colour) {
                $available = (float) $colour->qty_godown;
                if ($available > 0) {
                    $colours[] = [
                        'id' => (int) $colour->id,
                        'name' => $colour->colour,
                        'available' => round($available, 2),
                    ];
                }
            }

            if ($colours !== []) {
                $productOptions[] = [
                    'id' => (int) $product->id,
                    'name' => $product->name,
                    'pcs' => (int) $product->pcs,
                    'colours' => $colours,
                ];
            }
        }

        $historyQuery = StockTransaction::with([
            'product:id,name',
            'colour:id,product_id,colour',
            'user:id,name',
        ])
            ->orderBy('created_at')
            ->orderBy('id');
        $history = $historyQuery->get();
        $transferBalances = [];
        $godownBalances = [];
        $latestTransferId = null;
        $latestShopId = $history->reverse()->firstWhere('location', 'Shop')?->id;

        foreach ($history->sortBy([['created_at', 'asc'], ['id', 'asc']]) as $transaction) {
            $colourId = (int) $transaction->product_colour_id;
            $isTransfer = $transaction->type === 'out' && $transaction->location === 'Godown to Shop';
            $isGodownSale = $transaction->type === 'out'
                && $transaction->reason === 'Sale'
                && $transaction->location === 'Godown';

            if (! $isTransfer && ! $isGodownSale) {
                continue;
            }

            $previous = $godownBalances[$colourId]
                ?? (float) ($transaction->previous_balance ?? ((float) $transaction->balance_after + (float) $transaction->qty));
            $remaining = round($previous - (float) $transaction->qty, 2);
            $transferBalances[$transaction->id] = [
                'previous' => $previous,
                'remaining' => $remaining,
                'location' => $isGodownSale ? 'Godown' : $transaction->location,
            ];
            $godownBalances[$colourId] = $remaining;
            $latestTransferId = $transaction->id;
        }
        $stockOutSearch = $request->query('type') === 'out' && $request->query('tab') === 'history';
        $filters = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);
        $totalStockIn = $totalStockOut = $previousStock = $remainingStock = 0.0;
        $shopStockIn = $shopStockOut = $shopPreviousStock = $shopRemainingStock = 0.0;
        if ($stockOutSearch) {
            $filtered = StockTransaction::with(['product:id,name', 'colour:id,product_id,colour', 'user:id,name'])
                ->where('type', 'out')
                ->when($filters['product_id'] ?? null, fn ($query, $id) => $query->where('product_id', $id))
                ->when($filters['from_date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
                ->when($filters['to_date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
                ->orderBy('created_at')->orderBy('id')->get();
            $history = $filtered;
            $selectedProductId = $filters['product_id'] ?? null;
            if ($selectedProductId) {
                $start = $filters['from_date'] ?? null;
                $end = $filters['to_date'] ?? null;
                foreach (ProductColour::where('product_id', $selectedProductId)->get() as $productColour) {
                    $stockQuery = StockTransaction::where('product_colour_id', $productColour->id)
                        ->whereIn('location', ['Godown', 'Godown to Shop']);
                    $before = $start ? (clone $stockQuery)->whereDate('created_at', '<', $start)
                        ->orderByDesc('created_at')->orderByDesc('id')->first() : null;
                    $firstInRange = $start && !$before ? (clone $stockQuery)->whereDate('created_at', '>=', $start)
                        ->when($end, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
                        ->orderBy('created_at')->orderBy('id')->first() : null;
                    $colourPrevious = $before ? (float) $before->balance_after : ($firstInRange
                        ? (float) ($firstInRange->previous_balance ?? ((float) $firstInRange->balance_after
                            + ($firstInRange->type === 'out' ? (float) $firstInRange->qty : -(float) $firstInRange->qty)))
                        : 0.0);
                    $previousStock += $colourPrevious;
                    // The summary's "Total Stock In" starts with the opening balance.
                    $totalStockIn += $colourPrevious;
                    $period = (clone $stockQuery)
                        ->when($start, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
                        ->when($end, fn ($query, $date) => $query->whereDate('created_at', '<=', $date));
                    $totalStockIn += (float) (clone $period)->where('type', 'in')->sum('qty');
                    $totalStockOut += (float) (clone $period)->where('type', 'out')->sum('qty');
                    $closing = (clone $stockQuery)->when($end, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
                        ->orderByDesc('created_at')->orderByDesc('id')->first();
                    $remainingStock += $closing ? (float) $closing->balance_after : $colourPrevious
                        + (float) (clone $period)->where('type', 'in')->sum('qty')
                        - (float) (clone $period)->where('type', 'out')->sum('qty');

                    $shopQuery = StockTransaction::where('product_colour_id', $productColour->id)
                        ->where('location', 'Shop');
                    $shopBefore = $start ? (clone $shopQuery)->whereDate('created_at', '<', $start)
                        ->orderByDesc('created_at')->orderByDesc('id')->first() : null;
                    $shopFirstInRange = $start && !$shopBefore ? (clone $shopQuery)->whereDate('created_at', '>=', $start)
                        ->when($end, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
                        ->orderBy('created_at')->orderBy('id')->first() : null;
                    $shopColourPrevious = $shopBefore ? (float) $shopBefore->balance_after : ($shopFirstInRange
                        ? (float) ($shopFirstInRange->previous_balance ?? ((float) $shopFirstInRange->balance_after
                            + ($shopFirstInRange->type === 'out' ? (float) $shopFirstInRange->qty : -(float) $shopFirstInRange->qty)))
                        : 0.0);
                    $shopPreviousStock += $shopColourPrevious;
                    // Shop stock-in includes quantities transferred in from Godown during this range.
                    $shopStockIn += $shopColourPrevious;
                    $shopPeriod = (clone $shopQuery)
                        ->when($start, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
                        ->when($end, fn ($query, $date) => $query->whereDate('created_at', '<=', $date));
                    $shopStockIn += (float) (clone $shopPeriod)->where('type', 'in')->sum('qty');
                    $shopStockOut += (float) (clone $shopPeriod)->where('type', 'out')->sum('qty');
                    $shopClosing = (clone $shopQuery)->when($end, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
                        ->orderByDesc('created_at')->orderByDesc('id')->first();
                    $shopRemainingStock += $shopClosing ? (float) $shopClosing->balance_after : $shopColourPrevious
                        + (float) (clone $shopPeriod)->where('type', 'in')->sum('qty')
                        - (float) (clone $shopPeriod)->where('type', 'out')->sum('qty');
                }
            }
        }
        $historyFilters = $history->map(static fn (StockTransaction $transaction) => [
            'productName' => $transaction->product?->name ?? '',
            'colour' => $transaction->colour?->colour ?? '',
            'type' => $transaction->type,
            'qty' => (float) $transaction->qty,
            'unit' => $transaction->location === 'Shop' ? 'Pieces' : 'Cartons',
        ])->values()->all();
        $historySuggestions = collect($historyFilters)
            ->filter(fn (array $entry) => $entry['productName'] !== '' || $entry['colour'] !== '')
            ->unique(fn (array $entry) => strtolower($entry['productName'].'|'.$entry['colour']))
            ->sortBy(fn (array $entry) => strtolower($entry['productName'].' '.$entry['colour']))
            ->values();
        $historyProducts = Product::orderBy('name')->get(['id', 'name']);

        $activeTab = request()->query('tab') === 'history' ? 'history' : 'form';

        return view('products.stock-out-index', compact(
            'productOptions',
            'history',
            'transferBalances',
            'latestTransferId',
            'latestShopId',
            'historyFilters',
            'historySuggestions',
            'historyProducts',
            'stockOutSearch',
            'filters',
            'totalStockIn',
            'totalStockOut',
            'previousStock',
            'remainingStock',
            'shopStockIn',
            'shopStockOut',
            'shopPreviousStock',
            'shopRemainingStock',
            'activeTab'
        ));
    }

    /**
     * Show the standalone Stock In History workspace.
     */
    public function stockInHistory(Request $request): View
    {
        $filters = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'colour' => ['nullable', 'string', 'max:100'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $history = StockTransaction::with([
            'product:id,name',
            'colour:id,product_id,colour',
            'user:id,name',
        ])
            ->where('type', 'in')
            ->whereIn('location', self::LOCATIONS)
            ->when($filters['product_id'] ?? null, fn ($query, $id) => $query->where('product_id', $id))
            ->when($filters['colour'] ?? null, fn ($query, $colour) => $query->whereHas('colour', fn ($colours) => $colours->where('colour', $colour)))
            ->when($filters['from_date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['to_date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $products = Product::orderBy('name')->get(['id', 'name']);
        $colours = ProductColour::query()
            ->when($filters['product_id'] ?? null, fn ($query, $id) => $query->where('product_id', $id))
            ->whereHas('stockTransactions', fn ($query) => $query->where('type', 'in')->whereIn('location', self::LOCATIONS))
            ->orderBy('colour')
            ->distinct()
            ->pluck('colour');

        return view('products.stock-in-history', compact('history', 'products', 'colours', 'filters'));
    }

    /**
     * Record Stock-OUT quantities selected in the header workspace.
     */
    public function storeMultiple(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_colour_id' => ['required', 'integer', 'distinct', 'exists:product_colours,id'],
            'items.*.qty' => ['required', 'numeric', 'gt:0'],
        ], [
            'items.required' => 'Add at least one product to the Stock-OUT list.',
            'items.min' => 'Add at least one product to the Stock-OUT list.',
            'items.*.product_colour_id.distinct' => 'Each product colour can only be added once.',
            'items.*.qty.required' => 'Each Stock-OUT quantity is required.',
            'items.*.qty.numeric' => 'Each Stock-OUT quantity must be a valid number.',
            'items.*.qty.gt' => 'Each Stock-OUT quantity must be greater than zero.',
        ]);

        DB::transaction(function () use ($data) {
            $colourIds = array_map(
                static fn (array $item): int => (int) $item['product_colour_id'],
                $data['items']
            );
            $colours = ProductColour::whereIn('id', $colourIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($data['items'] as $index => $item) {
                $colour = $colours->get((int) $item['product_colour_id']);
                if (!$colour) {
                    throw ValidationException::withMessages([
                        "items.{$index}.product_colour_id" => 'The selected product colour is no longer available.',
                    ]);
                }

                $available = round((float) $colour->qty_godown, 2);
                $qty = round((float) $item['qty'], 2);

                if ($qty <= 0) {
                    throw ValidationException::withMessages([
                        "items.{$index}.qty" => 'Each Stock-OUT quantity must be at least 0.01.',
                    ]);
                }

                if ($qty > $available) {
                    throw ValidationException::withMessages([
                        "items.{$index}.qty" => 'Insufficient stock for '.$colour->colour.'. Available quantity is '.$this->formatQty($available).'.',
                    ]);
                }
            }

            foreach ($data['items'] as $item) {
                $colour = $colours->get((int) $item['product_colour_id']);
                $this->transferStock(
                    (int) $colour->product_id,
                    $colour,
                    round((float) $item['qty'], 2)
                );
            }
        });

        return redirect()
            ->route('stock-out.index', ['tab' => 'history'])
            ->with('success', 'Stock removed successfully.');
    }

    /**
     * Show the Stock-IN form and history for a colour.
     */
    public function createIn(Product $product, ProductColour $colour): View
    {
        $this->ensureColourBelongsToProduct($product, $colour);

        $history = StockTransaction::with('user:id,name')
            ->where('product_id', $product->id)
            ->where('product_colour_id', $colour->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $activeTab = request()->query('tab') === 'history' ? 'history' : 'form';

        return view('products.stock-in', compact('product', 'colour', 'history', 'activeTab'));
    }

    /**
     * Add stock to the selected location and save a transaction record.
     */
    public function storeIn(Request $request, Product $product, ProductColour $colour): RedirectResponse
    {
        $this->ensureColourBelongsToProduct($product, $colour);

        $location = $request->input('location', 'Godown');
        $data = $request->validate([
            'location' => ['nullable', Rule::in(self::LOCATIONS)],
            'qty' => $location === 'Shop' ? ['required', 'integer', 'gt:0'] : ['required', 'numeric', 'gt:0'],
        ], [
            'location.in' => 'Please select a valid location.',
            'qty.required' => 'Stock-IN Qty is required.',
            'qty.numeric' => 'Stock-IN Qty must be a valid number.',
            'qty.integer' => 'Shop Stock-IN Qty must be a whole number of Pieces.',
            'qty.gt' => 'Stock-IN Qty must be greater than zero.',
        ]);

        $location = $data['location'] ?? $location;

        DB::transaction(function () use ($product, $colour, $data, $location) {
            $freshColour = ProductColour::whereKey($colour->id)->lockForUpdate()->firstOrFail();
            $column = $location === 'Godown' ? 'qty_godown' : 'qty_shop';
            $previousBalance = (float) $freshColour->{$column};

            $freshColour->{$column} = (float) $freshColour->{$column} + (float) $data['qty'];
            $remainingBalance = (float) $freshColour->{$column};
            $freshColour->save();

            StockTransaction::create([
                'product_id' => $product->id,
                'product_colour_id' => $freshColour->id,
                'user_id' => auth()->id(),
                'type' => 'in',
                'location' => $location,
                'qty' => $data['qty'],
                'previous_balance' => $previousBalance,
                'balance_after' => $remainingBalance,
            ]);
        });

        return redirect()
            ->route('products.detail', $product)
            ->with('success', 'Stock added successfully.');
    }

    /**
     * Show the Stock-OUT form and history for a colour.
     */
    public function createOut(Product $product, ProductColour $colour): View
    {
        $this->ensureColourBelongsToProduct($product, $colour);

        return view('products.stock-out', compact('product', 'colour'));
    }

    /**
     * Remove stock from available inventory and save a transaction record.
     */
    public function storeOut(Request $request, Product $product, ProductColour $colour): RedirectResponse
    {
        $this->ensureColourBelongsToProduct($product, $colour);

        $data = $request->validate([
            'qty' => ['required', 'numeric', 'gt:0'],
        ], [
            'qty.required' => 'Stock-OUT Qty is required.',
            'qty.numeric' => 'Stock-OUT Qty must be a valid number.',
            'qty.gt' => 'Stock-OUT Qty must be greater than zero.',
        ]);

        DB::transaction(function () use ($product, $colour, $data) {
            $freshColour = ProductColour::whereKey($colour->id)->lockForUpdate()->firstOrFail();
            $qty = round((float) $data['qty'], 2);
            $available = round((float) $freshColour->qty_godown, 2);

            if ($qty <= 0) {
                throw ValidationException::withMessages([
                    'qty' => 'Stock-OUT Qty must be at least 0.01.',
                ]);
            }
            if ($qty > $available) {
                throw ValidationException::withMessages([
                    'qty' => 'Insufficient stock. Available quantity is '.$this->formatQty($available).'.',
                ]);
            }

            $this->transferStock((int) $product->id, $freshColour, $qty);
        });

        return redirect()
            ->route('stock-out.index', ['tab' => 'history'])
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
     * Transfer an already-validated quantity from Godown to Shop and log the Godown balance.
     */
    private function transferStock(int $productId, ProductColour $colour, float $qty): void
    {
        $piecesPerCarton = (int) Product::whereKey($productId)->value('pcs');
        if ($piecesPerCarton < 1) {
            throw ValidationException::withMessages([
                'items' => ['Set the product PCS value before transferring cartons to Shop.'],
            ]);
        }

        $godownQty = (float) $colour->qty_godown;
        $shopQty = (float) $colour->qty_shop;
        $shopPieces = round($qty * $piecesPerCarton, 2);
        $previousGodownBalance = round($godownQty, 2);
        $previousShopBalance = round($shopQty, 2);
        $colour->qty_godown = round($godownQty - $qty, 2);
        $colour->qty_shop = round($shopQty + $shopPieces, 2);

        $colour->save();

        StockTransaction::create([
            'product_id' => $productId,
            'product_colour_id' => $colour->id,
            'user_id' => auth()->id(),
            'type' => 'out',
            'location' => 'Godown to Shop',
            'qty' => $qty,
            'previous_balance' => $previousGodownBalance,
            'balance_after' => (float) $colour->qty_godown,
            'reason' => self::TRANSFER_REASON,
        ]);

        StockTransaction::create([
            'product_id' => $productId,
            'product_colour_id' => $colour->id,
            'user_id' => auth()->id(),
            'type' => 'in',
            'location' => 'Shop',
            'qty' => $shopPieces,
            'previous_balance' => $previousShopBalance,
            'balance_after' => (float) $colour->qty_shop,
            'reason' => self::TRANSFER_REASON,
        ]);
    }

    /**
     * Format a quantity for validation messages.
     */
    private function formatQty(float $qty): string
    {
        return rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.') ?: '0';
    }
}
