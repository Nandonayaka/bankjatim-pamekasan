<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();
        $monthStart = $today->copy()->startOfMonth();
        $previousMonthStart = $monthStart->copy()->subMonth();
        $comparisonDay = min($today->day, $previousMonthStart->daysInMonth);

        $totalKulakanMinggu = (float) Purchase::where('transaction_date', '>=', $weekStart->toDateString())
            ->where('transaction_date', '<', $weekEnd->copy()->addDay()->toDateString())
            ->sum('total_amount');

        $currentMonthSales = (float) Sale::where('transaction_date', '>=', $monthStart->toDateString())
            ->where('transaction_date', '<', $today->copy()->addDay()->toDateString())
            ->sum('total_amount');
        $previousMonthSales = (float) Sale::where('transaction_date', '>=', $previousMonthStart->toDateString())
            ->where('transaction_date', '<', $previousMonthStart->copy()->day($comparisonDay)->addDay()->toDateString())
            ->sum('total_amount');
        $salesGrowth = $previousMonthSales > 0
            ? (($currentMonthSales - $previousMonthSales) / $previousMonthSales) * 100
            : null;

        $profitRow = DB::table('sales as s')
            ->where('s.transaction_date', '>=', $monthStart->toDateString())
            ->where('s.transaction_date', '<', $today->copy()->addDay()->toDateString())
            ->selectRaw('
                COALESCE(SUM(s.total_amount - (
                    s.quantity * COALESCE(s.harga_asli, (
                        SELECT SUM(p.total_amount) / NULLIF(SUM(p.quantity), 0)
                        FROM purchases p
                        WHERE p.item_id = s.item_id
                          AND p.transaction_date <= s.transaction_date
                    ), 0)
                )), 0) as profit
            ')
            ->first();
        $totalLaba = (float) ($profitRow->profit ?? 0);

        $yearOptions = range((int) $today->format('Y'), (int) $today->copy()->subYears(9)->format('Y'));
        $requestedYear = $request->query('year');
        $year = (int) $today->format('Y');
        if (
            is_string($requestedYear)
            && preg_match('/^\d{4}$/', $requestedYear)
            && in_array((int) $requestedYear, $yearOptions, true)
        ) {
            $year = (int) $requestedYear;
        }

        $chartStart = Carbon::createFromDate($year, 1, 1)->startOfDay();
        $chartEnd = $chartStart->copy()->addYear();
        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $salesByYear = DB::table('sales')
            ->where('transaction_date', '>=', $chartStart->toDateString())
            ->where('transaction_date', '<', $chartEnd->toDateString())
            ->selectRaw('transaction_date, SUM(total_amount) as total')
            ->groupBy('transaction_date')
            ->get()
            ->groupBy(fn ($sale) => Carbon::parse($sale->transaction_date)->format('n'))
            ->map(fn ($rows) => (float) $rows->sum('total'));

        $chartMonths = [];
        for ($month = 1; $month <= 12; $month++) {
            $chartMonths[] = [
                'month' => $month,
                'label' => $monthNames[$month - 1],
                'sales' => (float) ($salesByYear->get((string) $month, 0)),
            ];
        }
        $chartMax = max(array_column($chartMonths, 'sales')) ?: 1;

        return view('dashboard.index', compact(
            'totalKulakanMinggu', 'totalLaba', 'currentMonthSales', 'previousMonthSales',
            'salesGrowth', 'chartMonths', 'chartMax', 'year', 'yearOptions', 'today'
        ));
    }
}
