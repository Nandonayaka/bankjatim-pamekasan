@extends('layouts.app')

@section('title', 'Kulakan')
@section('page_title', 'Kulakan')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-slate-500">Catat barang yang dibeli. Barang baru masuk ke stok siap jual setelah dialokasikan dari menu Stok.</p>
        <button type="button" class="app-create-button" data-modal-target="purchase-create-modal">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Tambah kulakan
        </button>
    </div>

    <dialog id="purchase-create-modal" class="app-modal" @if($errors->any()) data-reopen="true" @endif aria-labelledby="purchase-modal-title">
        <div class="app-modal-header">
            <div>
                <h2 id="purchase-modal-title" class="app-modal-title">Tambah kulakan</h2>
                <p class="app-modal-description">Barang yang dicatat di sini belum otomatis masuk ke stok siap jual.</p>
            </div>
            <button type="button" class="app-modal-close" data-modal-close aria-label="Tutup modal">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('purchases.store') }}" class="app-modal-body">
            @csrf
            @if($errors->any())
                <div class="app-modal-alert" role="alert">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <div class="app-modal-grid">
                <div class="app-modal-field">
                    <label for="purchase-date">Tanggal</label>
                    <input id="purchase-date" type="date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" required>
                </div>
                <div class="app-modal-field">
                    <label for="purchase-item">Nama barang</label>
                    <input id="purchase-item" type="text" name="item_name" value="{{ old('item_name') }}" required maxlength="255" placeholder="Contoh: Air mineral">
                </div>
                <div class="app-modal-field">
                    <label for="purchase-quantity">Qty dibeli</label>
                    <input id="purchase-quantity" type="number" name="quantity" value="{{ old('quantity') }}" min="1" step="1" required>
                </div>
                <div class="app-modal-field">
                    <label for="purchase-price">Harga satuan (Rp)</label>
                    <input id="purchase-price" type="number" name="unit_price" value="{{ old('unit_price') }}" min="0" step="0.01" required>
                    <p class="app-modal-help">Jumlah harga dihitung otomatis dari qty × harga satuan.</p>
                </div>
            </div>
            <div class="app-modal-actions">
                <button type="button" class="app-modal-cancel" data-modal-close>Batal</button>
                <button type="submit" class="app-modal-submit">Simpan kulakan</button>
            </div>
        </form>
    </dialog>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-4">
            <h2 class="font-semibold text-slate-900">Riwayat kulakan</h2>
            <form method="GET" action="{{ route('purchases.index') }}" class="flex flex-wrap gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari barang" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <input type="month" name="month" value="{{ $month }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium hover:bg-slate-50">Filter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Nama barang</th><th class="px-4 py-3 text-right">Qty</th><th class="px-4 py-3 text-right">Harga satuan</th><th class="px-4 py-3 text-right">Jumlah</th><th class="px-4 py-3">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($purchases as $purchase)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3">{{ $purchase->transaction_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-medium">{{ $purchase->item->item_name }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($purchase->quantity, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($purchase->unit_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('purchases.destroy', $purchase->id) }}" onsubmit="return confirm('Hapus catatan kulakan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-sm font-medium text-rose-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data kulakan pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">{{ $purchases->links() }}</div>
    </section>
@endsection
