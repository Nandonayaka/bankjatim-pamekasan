@extends('layouts.app')

@section('title', 'Penjualan')
@section('page_title', 'Penjualan')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-slate-500">Catat barang terjual. Pilihan barang hanya berisi stok yang sudah disiapkan untuk dijual.</p>
        <button type="button" class="app-create-button" data-modal-target="sale-create-modal">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Tambah penjualan
        </button>
    </div>

    <dialog id="sale-create-modal" class="app-modal" @if($errors->any() || session('sale_error')) data-reopen="true" @endif aria-labelledby="sale-modal-title">
        <div class="app-modal-header">
            <div>
                <h2 id="sale-modal-title" class="app-modal-title">Tambah penjualan</h2>
                <p class="app-modal-description">Barang yang muncul di sini sudah tersedia di stok siap jual.</p>
            </div>
            <button type="button" class="app-modal-close" data-modal-close aria-label="Tutup modal">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('sales.store') }}" class="app-modal-body">
            @csrf
            @if($errors->any() || session('sale_error'))
                <div class="app-modal-alert" role="alert">
                    @if(session('sale_error'))<p>{{ session('sale_error') }}</p>@endif
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            @if($items->isEmpty())
                <div class="app-modal-alert">Belum ada stok siap jual. Tambahkan kulakan lalu siapkan jumlahnya di menu Stok.</div>
            @endif
            <div class="app-modal-grid">
                <div class="app-modal-field">
                    <label for="sale-date">Tanggal</label>
                    <input id="sale-date" type="date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" required>
                </div>
                <div class="app-modal-field">
                    <label for="sale-item">Nama barang</label>
                    <select id="sale-item" name="item_id" required {{ $items->isEmpty() ? 'disabled' : '' }}>
                        <option value="">Pilih barang</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" {{ old('item_id') === $item->id ? 'selected' : '' }}>
                                {{ $item->item_name }} — stok {{ number_format($item->current_stock, 0, ',', '.') }} pcs
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="app-modal-field">
                    <label for="sale-quantity">Qty</label>
                    <input id="sale-quantity" type="number" name="quantity" value="{{ old('quantity') }}" min="1" step="1" required {{ $items->isEmpty() ? 'disabled' : '' }}>
                </div>
                <div class="app-modal-field">
                    <label for="sale-price">Harga jual / pcs (Rp)</label>
                    <input id="sale-price" type="number" name="unit_price" value="{{ old('unit_price') }}" min="0" step="0.01" required {{ $items->isEmpty() ? 'disabled' : '' }}>
                </div>
            </div>
            <div class="app-modal-actions">
                <button type="button" class="app-modal-cancel" data-modal-close>Batal</button>
                <button type="submit" class="app-modal-submit" {{ $items->isEmpty() ? 'disabled' : '' }}>Simpan penjualan</button>
            </div>
        </form>
    </dialog>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-4">
            <h2 class="font-semibold text-slate-900">Riwayat penjualan</h2>
            <form method="GET" action="{{ route('sales.index') }}" class="flex flex-wrap gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari barang" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <input type="month" name="month" value="{{ $month }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium hover:bg-slate-50">Filter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Nama barang</th><th class="px-4 py-3 text-right">Qty</th><th class="px-4 py-3 text-right">Harga satuan</th><th class="px-4 py-3 text-right">Total penjualan</th><th class="px-4 py-3">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($sales as $sale)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3">{{ $sale->transaction_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-medium">{{ $sale->item->item_name }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($sale->quantity, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($sale->unit_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('sales.destroy', $sale->id) }}" onsubmit="return confirm('Hapus penjualan ini dan kembalikan stok?')">
                                @csrf @method('DELETE')
                                <button class="text-sm font-medium text-rose-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada penjualan pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">{{ $sales->links() }}</div>
    </section>

@endsection
