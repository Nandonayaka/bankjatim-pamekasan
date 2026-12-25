<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Inventory;
use App\Models\Purchase;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $month  = $request->get('month', '');

        $query = Purchase::with('item')
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at');

        if ($search) {
            $query->whereHas('item', fn($q) => $q->where('item_name', 'like', "%{$search}%"));
        }

        if ($month) {
            try {
                $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
                $end   = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
                $query->where('transaction_date', '>=', $start->toDateString())
                    ->where('transaction_date', '<', $end->addDay()->toDateString());
            } catch (\Exception $e) {
                // ignore
            }
        }

        $purchases = $query->paginate(15)->withQueryString();
        $monthOptions = $this->monthOptions();

        return view('purchases.index', compact('purchases', 'search', 'month', 'monthOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_date' => 'required|date',
            'item_name'        => 'required|string|max:255',
            'quantity'         => 'required|integer|min:1',
            'unit_price'       => 'required|numeric|min:0',
        ]);

        // Find existing item by name (case-insensitive) or create new one
        $item = Item::whereRaw('LOWER(item_name) = ?', [strtolower(trim($validated['item_name']))])->first();
        if (!$item) {
            $item = Item::create([
                'item_name' => trim($validated['item_name']),
                'item_code' => 'BRG-' . str_pad(Item::count() + 1, 3, '0', STR_PAD_LEFT),
            ]);
        }

        $unitPrice = (float) $validated['unit_price'];
        $totalAmount = $unitPrice * (int) $validated['quantity'];

        DB::transaction(function () use ($validated, $item, $unitPrice, $totalAmount) {
            Purchase::create([
                'item_id'          => $item->id,
                'transaction_date' => $validated['transaction_date'],
                'quantity'         => $validated['quantity'],
                'unit_price'       => $unitPrice,
                'total_amount'     => $totalAmount,
            ]);
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Data kulakan berhasil ditambahkan.');
    }

    public function destroy(string $id)
    {
        $canDelete = DB::transaction(function () use ($id) {
            $purchase = Purchase::whereKey($id)->lockForUpdate()->firstOrFail();
            $remainingPurchases = (int) Purchase::where('item_id', $purchase->item_id)
                ->where('id', '!=', $purchase->id)
                ->sum('quantity');
            $sold = (int) Sale::where('item_id', $purchase->item_id)->sum('quantity');
            $currentStock = (int) (Inventory::where('item_id', $purchase->item_id)
                ->whereDate('stock_date', '<=', Carbon::today())
                ->orderByDesc('stock_date')
                ->lockForUpdate()
                ->value('final_stock') ?? 0);

            if ($remainingPurchases < $sold + $currentStock) {
                return false;
            }

            $purchase->delete();

            return true;
        });

        if (!$canDelete) {
            return back()->with(
                'error',
                'Kulakan tidak dapat dihapus karena barangnya sudah dialokasikan ke stok atau terjual.'
            );
        }

        return redirect()->route('purchases.index')
            ->with('success', 'Data kulakan berhasil dihapus.');
    }

    private function monthOptions(): array
    {
        $options = [];
        for ($i = 11; $i >= 0; $i--) {
            $m         = Carbon::now()->subMonths($i);
            $options[] = ['value' => $m->format('Y-m'), 'label' => $m->translatedFormat('F Y')];
        }
        return $options;
    }
}
