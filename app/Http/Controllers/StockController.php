<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $today = Carbon::today();
        $baseQuery = Item::query()
            ->whereHas('purchases', fn ($query) => $query->whereDate('transaction_date', '<=', $today))
            ->withSum([
                'purchases as total_purchased' => fn ($query) => $query->whereDate('transaction_date', '<=', $today),
            ], 'quantity')
            ->withSum([
                'sales as total_sold' => fn ($query) => $query->whereDate('transaction_date', '<=', $today),
            ], 'quantity')
            ->addSelect([
                'latest_stock_date' => Inventory::select('stock_date')
                    ->whereColumn('item_id', 'items.id')
                    ->whereDate('stock_date', '<=', $today)
                    ->orderByDesc('stock_date')
                    ->limit(1),
                'current_stock' => Inventory::select('final_stock')
                    ->whereColumn('item_id', 'items.id')
                    ->whereDate('stock_date', '<=', $today)
                    ->orderByDesc('stock_date')
                    ->limit(1),
            ])
            ->orderBy('item_name');

        if ($search !== '') {
            $baseQuery->where('item_name', 'like', "%{$search}%");
        }

        $stocks = (clone $baseQuery)->paginate(15)->withQueryString();
        $stocks->getCollection()->each(fn (Item $item) => $this->addStockAvailability($item));
        $stockItems = (clone $baseQuery)->get()
            ->each(fn (Item $item) => $this->addStockAvailability($item))
            ->filter(fn (Item $item) => $item->available_to_stock > 0)
            ->values();

        return view('stock.index', compact('stocks', 'stockItems', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'stock_date'    => 'required|date|before_or_equal:today',
            'item_id'       => 'required|exists:items,id',
            'quantity'      => 'required|integer|min:1',
        ]);

        $dateStr = Carbon::parse($validated['stock_date'])->toDateString();

        $result = DB::transaction(function () use ($validated, $dateStr) {
            $inventory = Inventory::getOrCreateForDate($validated['item_id'], $dateStr);
            $inventory = Inventory::whereKey($inventory->id)->lockForUpdate()->firstOrFail();

            $purchased = (int) Purchase::where('item_id', $validated['item_id'])
                ->whereDate('transaction_date', '<=', $dateStr)
                ->sum('quantity');
            $sold = (int) Sale::where('item_id', $validated['item_id'])
                ->whereDate('transaction_date', '<=', $dateStr)
                ->sum('quantity');
            $availableToStock = max(0, $purchased - $sold - $inventory->final_stock);

            if ((int) $validated['quantity'] > $availableToStock) {
                return ['available' => $availableToStock];
            }

            $inventory->total_in += (int) $validated['quantity'];
            $inventory->recalculate();

            return null;
        });

        if ($result !== null) {
            $message = 'Jumlah melebihi barang kulakan yang belum dialokasikan. Tersedia '
                . number_format($result['available'], 0, ',', '.') . ' pcs.';
            return back()->withInput()->with(
                'error',
                $message
            )->with(
                'stock_error',
                $message
            );
        }

        return redirect()->route('stock.index')
            ->with('success', 'Barang berhasil ditambahkan ke stok siap jual.');
    }

    private function addStockAvailability(Item $item): void
    {
        $item->current_stock = (int) ($item->current_stock ?? 0);
        $item->available_to_stock = max(
            0,
            (int) ($item->total_purchased ?? 0) - (int) ($item->total_sold ?? 0) - $item->current_stock
        );
    }
}
