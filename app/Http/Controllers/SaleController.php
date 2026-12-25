<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $month = $request->query('month', Carbon::now()->format('Y-m'));
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = Carbon::now()->format('Y-m');
        }

        $query = Sale::with('item')
            ->where('transaction_date', '>=', Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString())
            ->where('transaction_date', '<', Carbon::createFromFormat('Y-m', $month)->addMonth()->startOfMonth()->toDateString())
            ->when($search, fn ($query) => $query->whereHas(
                'item',
                fn ($items) => $items->where('item_name', 'like', "%{$search}%")
            ))
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at');

        $sales = $query->paginate(15)->withQueryString();
        $items = Item::query()
            ->select('items.*')
            ->addSelect([
                'current_stock' => Inventory::select('final_stock')
                    ->whereColumn('item_id', 'items.id')
                    ->whereDate('stock_date', '<=', Carbon::today())
                    ->orderByDesc('stock_date')
                    ->limit(1),
            ])
            ->orderBy('item_name')
            ->get()
            ->each(function (Item $item) {
                $item->current_stock = (int) ($item->current_stock ?? 0);
            })
            ->filter(fn (Item $item) => $item->current_stock > 0)
            ->values();

        $monthOptions = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthOptions[] = [
                'value' => $date->format('Y-m'),
                'label' => $date->translatedFormat('F Y'),
            ];
        }

        return view('sales.index', compact('sales', 'items', 'search', 'month', 'monthOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_date' => 'required|date|before_or_equal:today',
            'item_id'          => 'required|exists:items,id',
            'quantity'         => 'required|integer|min:1',
            'unit_price'       => 'required|numeric|min:0',
        ]);

        $quantity = (int) $validated['quantity'];
        $unitPrice = (float) $validated['unit_price'];
        $totalAmount = $unitPrice * $quantity;
        $result = DB::transaction(function () use ($validated, $quantity, $unitPrice, $totalAmount) {
            $inventory = Inventory::getOrCreateForDate($validated['item_id'], $validated['transaction_date']);
            $inventory = Inventory::whereKey($inventory->id)->lockForUpdate()->firstOrFail();

            if ($quantity > $inventory->final_stock) {
                return ['available' => $inventory->final_stock];
            }

            $cost = Purchase::where('item_id', $validated['item_id'])
                ->whereDate('transaction_date', '<=', $validated['transaction_date'])
                ->selectRaw('COALESCE(SUM(total_amount) / NULLIF(SUM(quantity), 0), 0) as average_cost')
                ->first();
            $unitCost = (float) ($cost->average_cost ?? 0);

            Sale::create([
                'item_id'          => $validated['item_id'],
                'transaction_date' => $validated['transaction_date'],
                'quantity'         => $quantity,
                'harga_asli'       => $unitCost,
                'unit_price'       => $unitPrice,
                'total_amount'     => $totalAmount,
            ]);

            $inventory->total_out += $quantity;
            $inventory->recalculate();

            return null;
        });

        if ($result !== null) {
            $available = $result['available'];
            $message = "Stok tidak mencukupi. Tersedia {$available} pcs, diminta {$quantity} pcs.";

            return back()->withInput()
                ->with('error', $message)
                ->with('sale_error', $message);
        }

        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dicatat.');
    }

    public function destroy(string $id)
    {
        $sale = Sale::findOrFail($id);

        DB::transaction(function () use ($sale) {
            $inv = Inventory::where('item_id', $sale->item_id)
                ->whereDate('stock_date', $sale->transaction_date->toDateString())
                ->lockForUpdate()
                ->first();

            if (!$inv) {
                $inv = Inventory::where('item_id', $sale->item_id)
                    ->where('period', $sale->transaction_date->format('Y-m'))
                    ->lockForUpdate()
                    ->first();
            }

            if ($inv) {
                $inv->total_out = max(0, $inv->total_out - $sale->quantity);
                $inv->recalculate();
            }

            $sale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dihapus.');
    }
}
