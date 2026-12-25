@extends('layouts.app')

@section('title', 'Stok')
@section('page_title', 'Stok siap jual')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm text-slate-500">Pilih barang dari kulakan dan tentukan jumlah yang akan disiapkan untuk dijual.</p>
            <p class="mt-1 text-xs text-slate-400">Penjualan hanya dapat menggunakan jumlah yang tercatat di stok siap jual.</p>
        </div>
        <button type="button" class="app-create-button" data-modal-target="stock-create-modal">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Siapkan stok jual
        </button>
    </div>

    <dialog id="stock-create-modal" class="app-modal" @if($errors->any() || session('stock_error')) data-reopen="true" @endif aria-labelledby="stock-modal-title">
        <div class="app-modal-header">
            <div>
                <h2 id="stock-modal-title" class="app-modal-title">Siapkan stok untuk dijual</h2>
                <p class="app-modal-description">Pilih barang yang sudah dikulak. Jumlah dibatasi oleh barang yang belum dialokasikan.</p>
            </div>
            <button type="button" class="app-modal-close" data-modal-close aria-label="Tutup modal">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('stock.store') }}" class="app-modal-body">
            @csrf
            @if($errors->any() || session('stock_error'))
                <div class="app-modal-alert" role="alert">
                    @if(session('stock_error'))<p>{{ session('stock_error') }}</p>@endif
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            @if($stockItems->isEmpty())
                <div class="app-modal-alert">Belum ada barang kulakan yang bisa ditambahkan ke stok siap jual.</div>
            @endif
            <div class="app-modal-grid">
                <div class="app-modal-field">
                    <label for="stock-date">Tanggal</label>
                    <input id="stock-date" type="date" name="stock_date" value="{{ old('stock_date', now()->toDateString()) }}" required>
                </div>
                <div class="app-modal-field">
                    <label for="stock-item">Barang dari kulakan</label>
                    <select id="stock-item" name="item_id" required {{ $stockItems->isEmpty() ? 'disabled' : '' }}>
                        <option value="">Pilih barang</option>
                        @foreach($stockItems as $item)
                            <option value="{{ $item->id }}" {{ old('item_id') === $item->id ? 'selected' : '' }}>
                                {{ $item->item_name }} — tersedia {{ number_format($item->available_to_stock, 0, ',', '.') }} pcs
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="app-modal-field">
                    <label for="stock-quantity">Jumlah yang disiapkan</label>
                    <input id="stock-quantity" type="number" name="quantity" value="{{ old('quantity') }}" min="1" step="1" required {{ $stockItems->isEmpty() ? 'disabled' : '' }}>
                    <p class="app-modal-help">Jumlah ini akan menjadi stok yang bisa dipilih di menu Penjualan.</p>
                </div>
            </div>
            <div class="app-modal-actions">
                <button type="button" class="app-modal-cancel" data-modal-close>Batal</button>
                <button type="submit" class="app-modal-submit" {{ $stockItems->isEmpty() ? 'disabled' : '' }}>Tambahkan ke stok</button>
            </div>
        </form>
    </dialog>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-4">
            <div>
                <h2 class="font-semibold text-slate-900">Stok siap dijual</h2>
                <p class="mt-1 text-xs text-slate-500">Sisa barang di kulakan yang belum disiapkan ditampilkan terpisah.</p>
            </div>
            <form method="GET" action="{{ route('stock.index') }}" class="flex gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari barang" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium hover:bg-slate-50">Cari</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tanggal stok</th>
                    <th class="px-4 py-3">Nama barang</th>
                    <th class="px-4 py-3 text-right">Jumlah siap dijual</th>
                    <th class="px-4 py-3 text-right">Belum disiapkan</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($stocks as $stock)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3">
                            {{ $stock->latest_stock_date ? \Carbon\Carbon::parse($stock->latest_stock_date)->format('d/m/Y') : '—' }}
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $stock->item_name }}</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ number_format($stock->current_stock, 0, ',', '.') }} pcs</td>
                        <td class="px-4 py-3 text-right text-slate-500">{{ number_format($stock->available_to_stock, 0, ',', '.') }} pcs</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada barang kulakan. Tambahkan barang terlebih dahulu di menu Kulakan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">{{ $stocks->links() }}</div>
    </section>
@endsection
