<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Topping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Carbon;

class SaleController extends Controller
{
    public function pos()
    {
        return Inertia::render('Pos', [
            'products' => Product::where('available', true)->orderBy('name')->get(),
            'toppings' => Topping::orderBy('name')->get(),
        ]);
    }

    public function index(Request $request)
    {
        $period = $request->input('period', 'all');
        if (!in_array($period, ['all', 'day', 'week', 'month'], true)) {
            $period = 'all';
        }

        $now = Carbon::now();
        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek = $now->copy()->endOfWeek();

        $selectedMonth = $request->input('month', $now->format('Y-m'));
        try {
            $monthDate = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        } catch (\Exception $e) {
            $monthDate = $now->copy()->startOfMonth();
            $selectedMonth = $now->format('Y-m');
        }

        $summary = [
            'day' => [
                'count' => Sale::whereDate('created_at', $now->toDateString())->count(),
                'total' => (float) Sale::whereDate('created_at', $now->toDateString())->sum('total'),
            ],
            'week' => [
                'count' => Sale::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count(),
                'total' => (float) Sale::whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('total'),
            ],
            'month' => [
                'count' => Sale::whereYear('created_at', $now->year)
                    ->whereMonth('created_at', $monthDate->month)
                    ->count(),
                'total' => (float) Sale::whereYear('created_at', $now->year)
                    ->whereMonth('created_at', $monthDate->month)
                    ->sum('total'),
            ],
        ];

        $query = Sale::with(['items.product', 'user'])->latest();

        if ($period === 'day') {
            $query->whereDate('created_at', $now->toDateString());
        } elseif ($period === 'week') {
            $query->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
        } elseif ($period === 'month') {
            $query->whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month);
        }

        return Inertia::render('Admin/Sales', [
            'sales' => $query->get(),
            'summary' => $summary,
            'currentPeriod' => $period,
            'selectedMonth' => $selectedMonth,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:120',
            'customer_phone' => 'nullable|string|max:30',
            'delivery_type' => 'required|in:pickup,delivery',
            'delivery_address' => 'required_if:delivery_type,delivery|nullable|string|max:255',
            'delivery_fee' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,card,transfer',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.size' => 'required|in:chico,mediano,grande',
            'items.*.toppings' => 'nullable|array',
            'items.*.toppings.*.id' => 'exists:toppings,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $sale = DB::transaction(function () use ($validated, $request) {
            $subTotal = 0;
            $itemsToInsert = [];

            foreach ($validated['items'] as $itemData) {
                $product = Product::lockForUpdate()->findOrFail($itemData['product_id']);

                if ($product->stock < $itemData['quantity']) {
                    abort(422, "Stock insuficiente para {$product->name}. Disponibles: {$product->stock}");
                }

                $sizeColumn = 'price_' . $itemData['size'];
                $basePrice = (float) $product->{$sizeColumn};

                $toppingsCollection = collect($itemData['toppings'] ?? []);
                $toppingIds = $toppingsCollection->pluck('id')->filter()->all();
                $dbToppings = Topping::whereIn('id', $toppingIds)->get();
                $toppingsTotal = (float) $dbToppings->sum('price');

                $unitPrice = round($basePrice + $toppingsTotal, 2);
                $lineTotal = round($unitPrice * (int) $itemData['quantity'], 2);

                $subTotal += $lineTotal;

                $product->decrement('stock', (int) $itemData['quantity']);

                $itemsToInsert[] = [
                    'product_id' => $product->id,
                    'size' => $itemData['size'],
                    'toppings' => $dbToppings->map(fn ($t) => [
                        'id' => $t->id,
                        'name' => $t->name,
                        'price' => (float) $t->price,
                    ])->values()->all(),
                    'quantity' => (int) $itemData['quantity'],
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $deliveryFee = $validated['delivery_type'] === 'delivery'
                ? round((float) ($validated['delivery_fee'] ?? 0), 2)
                : 0.00;

            $total = round($subTotal + $deliveryFee, 2);

            $createdSale = Sale::create([
                'user_id' => $request->user()?->id,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'delivery_type' => $validated['delivery_type'],
                'delivery_address' => $validated['delivery_type'] === 'delivery' ? $validated['delivery_address'] : null,
                'delivery_fee' => $deliveryFee,
                'payment_method' => $validated['payment_method'],
                'subtotal' => $subTotal,
                'total' => $total,
            ]);

            foreach ($itemsToInsert as $item) {
                $createdSale->items()->create($item);
            }

            return $createdSale->load(['items.product', 'user']);
        });

        return back()->with([
            'saleTicket' => $sale,
            'updatedProducts' => Product::where('available', true)->orderBy('name')->get(),
        ]);
    }
}