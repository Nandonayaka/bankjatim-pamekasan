@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Selamat datang, {{ Auth::user()->name }}</h2>
        <p class="mt-1 text-sm text-slate-500">Ringkasan kulakan, laba, dan statistik penjualan bulan ini.</p>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Ringkasan koperasi">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total kulakan minggu ini</p>
            <p class="mt-2 text-2xl font-semibold text-[#C8102E]">Rp {{ number_format($totalKulakanMinggu, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-slate-400">{{ $today->copy()->startOfWeek()->format('d/m') }} – {{ $today->copy()->endOfWeek()->format('d/m/Y') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total laba bulan ini</p>
            <p class="mt-2 text-2xl font-semibold {{ $totalLaba >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">Rp {{ number_format($totalLaba, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-slate-400">Penjualan dikurangi HPP sampai {{ $today->format('d/m/Y') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Penjualan bulan ini</p>
            <p class="mt-2 text-2xl font-semibold text-[#C8102E]">Rp <span id="sales-total" data-value="{{ $currentMonthSales }}">0</span></p>
            <p class="mt-2 text-xs text-slate-400">{{ $today->translatedFormat('F Y') }}</p>
        </article>
    </section>

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Statistik penjualan tahun {{ $year }}</h2>
                <p class="mt-1 text-sm text-slate-500">Total penjualan per bulan dari Januari sampai Desember {{ $year }}.</p>
            </div>
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                <label for="dashboard-sales-year" class="text-xs font-medium text-slate-500">Tahun</label>
                <select id="dashboard-sales-year" name="year" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach($yearOptions as $yearOption)
                        <option value="{{ $yearOption }}" @selected($year === $yearOption)>{{ $yearOption }}</option>
                    @endforeach
                </select>
            </form>
            <div class="rounded-xl bg-slate-50 px-4 py-3 text-right">
                <p class="text-xs font-medium text-slate-500">Perubahan bulan berjalan vs periode sama bulan lalu</p>
                @if($salesGrowth === null)
                    <p class="mt-1 text-lg font-semibold text-slate-700">Belum ada pembanding</p>
                @else
                    <p class="mt-1 text-lg font-semibold {{ $salesGrowth >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                        <span id="sales-growth" data-value="{{ $salesGrowth }}">0</span>%
                    </p>
                @endif
                <p class="mt-1 text-xs text-slate-400">
                    Rp {{ number_format($currentMonthSales, 0, ',', '.') }}
                    vs Rp {{ number_format($previousMonthSales, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="monthly-chart-scroll mt-7" aria-label="Grafik penjualan per bulan pada tahun {{ $year }}">
            <div class="monthly-sales-chart">
                @foreach($chartMonths as $index => $month)
                    <div class="monthly-sales-column"
                         title="{{ $month['label'] }} {{ $year }} — Rp {{ number_format($month['sales'], 0, ',', '.') }}"
                         aria-label="{{ $month['label'] }} {{ $year }}: Rp {{ number_format($month['sales'], 0, ',', '.') }}">
                        <div class="monthly-sales-track">
                            <div class="monthly-sales-bar"
                                 style="--bar-height: {{ $month['sales'] > 0 ? max(4, ($month['sales'] / $chartMax) * 100) : 0 }}%; --bar-delay: {{ $index * 45 }}ms"></div>
                        </div>
                        <span class="monthly-sales-label">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
            <p class="mt-2 text-right text-[10px] text-slate-400">Bulan</p>
        </div>
    </section>

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('purchases.index') }}" class="rounded-lg bg-[#C8102E] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#a30a25]">Catat kulakan</a>
        <a href="{{ route('sales.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Catat penjualan</a>
        <a href="{{ route('reports.sales') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Lihat laporan</a>
    </div>

    <style>
        .monthly-chart-scroll { overflow-x: auto; padding: 2px 1px 5px; }
        .monthly-sales-chart {
            display: flex; min-width: 900px; height: 205px; align-items: stretch; gap: 8px;
            padding: 0 8px; border-bottom: 1px solid #dbe2eb; border-left: 1px solid #dbe2eb;
        }
        .monthly-sales-column {
            display: flex; min-width: 64px; flex: 1; flex-direction: column; align-items: center; gap: 7px;
        }
        .monthly-sales-track { display: flex; width: 100%; min-height: 0; flex: 1; align-items: flex-end; justify-content: center; }
        .monthly-sales-bar {
            width: min(72%, 42px); height: var(--bar-height); min-height: 0; border-radius: 5px 5px 1px 1px;
            background: linear-gradient(180deg, #e23b58 0%, #b90f31 100%);
            transform: scaleY(.02); transform-origin: bottom; animation: monthly-bar-rise 850ms cubic-bezier(.2,.75,.25,1) both;
            animation-delay: var(--bar-delay); will-change: transform;
        }
        .monthly-sales-column:hover .monthly-sales-bar { filter: brightness(1.08); }
        .monthly-sales-label { color: #8993a3; font-size: 10px; line-height: 13px; text-transform: capitalize; }
        @keyframes monthly-bar-rise {
            from { transform: scaleY(.02); opacity: .45; }
            to { transform: scaleY(1); opacity: 1; }
        }
        @media (max-width: 520px) {
            .monthly-sales-chart { min-width: 800px; height: 185px; gap: 5px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .monthly-sales-bar { animation: none; transform: scaleY(1); }
        }
    </style>
    @push('scripts')
        <script>
            const animateNumber = (element, decimals) => {
                if (!element) return;
                const target = Number(element.dataset.value);
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    element.textContent = target.toLocaleString('id-ID', { maximumFractionDigits: decimals });
                    return;
                }
                const started = performance.now();
                const animate = (now) => {
                    const progress = Math.min((now - started) / 800, 1);
                    element.textContent = (target * progress).toLocaleString('id-ID', { maximumFractionDigits: decimals });
                    if (progress < 1) requestAnimationFrame(animate);
                };
                requestAnimationFrame(animate);
            };
            animateNumber(document.getElementById('sales-total'), 0);
            animateNumber(document.getElementById('sales-growth'), 1);
        </script>
    @endpush
@endsection
