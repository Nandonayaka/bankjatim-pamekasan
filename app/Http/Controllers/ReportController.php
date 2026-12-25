<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month', Carbon::now()->format('Y-m'));
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = Carbon::now()->format('Y-m');
        }

        $period = Carbon::createFromFormat('Y-m', $month);
        $reportQuery = DB::table('sales as s')
            ->join('items as i', 'i.id', '=', 's.item_id')
            ->where('s.transaction_date', '>=', $period->copy()->startOfMonth()->toDateString())
            ->where('s.transaction_date', '<', $period->copy()->addMonth()->startOfMonth()->toDateString())
            ->selectRaw('
                s.transaction_date,
                i.id as item_id,
                i.item_name,
                SUM(s.quantity) as quantity_sold,
                SUM(s.quantity * COALESCE(s.harga_asli, (
                    SELECT SUM(p.total_amount) / NULLIF(SUM(p.quantity), 0)
                    FROM purchases p
                    WHERE p.item_id = s.item_id
                      AND p.transaction_date <= s.transaction_date
                ), 0)) as cost_total,
                SUM(s.total_amount) as total_sales
            ')
            ->groupBy('s.transaction_date', 'i.id', 'i.item_name')
            ->orderByDesc('s.transaction_date')
            ->orderBy('i.item_name');

        $reports = $reportQuery->paginate(30)->withQueryString();
        $reports->getCollection()->transform(function ($row) {
            $quantity = (int) $row->quantity_sold;
            $row->quantity_sold = $quantity;
            $row->modal = $quantity > 0 ? (float) $row->cost_total / $quantity : 0;
            $row->hpp = (float) $row->cost_total;
            $row->harga_jual_per_pcs = $quantity > 0 ? (float) $row->total_sales / $quantity : 0;
            $row->total_sales = (float) $row->total_sales;

            return $row;
        });

        $monthOptions = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthOptions[] = [
                'value' => $date->format('Y-m'),
                'label' => $date->translatedFormat('F Y'),
            ];
        }

        return view('reports.sales', compact('reports', 'month', 'monthOptions'));
    }
}
