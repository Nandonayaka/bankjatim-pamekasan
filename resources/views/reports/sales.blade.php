@extends('layouts.app')

@section('title', 'Laporan penjualan')
@section('page_title', 'Laporan penjualan')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <p class="text-sm text-slate-500">Rekap penjualan harian per barang. HPP memakai modal per pcs yang tersimpan pada transaksi.</p>
        <form method="GET" action="{{ route('reports.sales') }}" class="flex items-end gap-2">
            <div>
                <label for="report-month" class="mb-1 block text-sm font-medium">Periode</label>
                <select id="report-month" name="month" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    @foreach($monthOptions as $option)
                        <option value="{{ $option['value'] }}" {{ $month === $option['value'] ? 'selected' : '' }}>{{ $option['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <button class="rounded-lg bg-[#C8102E] px-4 py-2 text-sm font-semibold text-white hover:bg-[#a30a25]">Tampilkan</button>
        </form>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Nama barang</th>
                    <th class="px-4 py-3 text-right">Jumlah terjual</th>
                    <th class="px-4 py-3 text-right">Modal / pcs</th>
                    <th class="px-4 py-3 text-right">HPP</th>
                    <th class="px-4 py-3 text-right">Harga jual / pcs</th>
                    <th class="px-4 py-3 text-right">Total penjualan</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($reports as $report)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3">{{ \Carbon\Carbon::parse($report->transaction_date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-medium">{{ $report->item_name }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($report->quantity_sold, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($report->modal, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($report->hpp, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($report->harga_jual_per_pcs, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($report->total_sales, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada penjualan pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">{{ $reports->links() }}</div>
    </section>
@endsection
