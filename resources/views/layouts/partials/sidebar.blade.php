<aside id="app-sidebar" class="app-sidebar">
    <a href="{{ route('dashboard') }}" class="app-sidebar-brand">
        <span class="app-brand-mark">
            <img src="{{ asset('images/logo.png') }}" alt="">
        </span>
        <span class="app-brand-copy">
            <span class="app-brand-name">KOPERASI</span>
            <span class="app-brand-unit">Jatim 007</span>
        </span>
    </a>

    <p class="app-nav-label">MENU UTAMA</p>
    <nav aria-label="Menu utama" class="app-nav">
        <a href="{{ route('dashboard') }}" @class([
            'app-nav-link',
            'is-active' => request()->routeIs('dashboard'),
        ]) @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <span class="app-nav-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
            </span>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('purchases.index') }}" @class([
            'app-nav-link',
            'is-active' => request()->routeIs('purchases.*'),
        ]) @if(request()->routeIs('purchases.*')) aria-current="page" @endif>
            <span class="app-nav-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M4 5h2l2 10.5a2 2 0 0 0 2 1.5h7.5a2 2 0 0 0 2-1.5L21 9H7"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
            </span>
            <span>Kulakan</span>
        </a>
        <a href="{{ route('stock.index') }}" @class([
            'app-nav-link',
            'is-active' => request()->routeIs('stock.*'),
        ]) @if(request()->routeIs('stock.*')) aria-current="page" @endif>
            <span class="app-nav-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Z"/><path d="m3.8 7.7 8.2 4.5 8.2-4.5M12 12.2V21"/></svg>
            </span>
            <span>Stok</span>
        </a>
        <a href="{{ route('sales.index') }}" @class([
            'app-nav-link',
            'is-active' => request()->routeIs('sales.*', 'debit.*'),
        ]) @if(request()->routeIs('sales.*', 'debit.*')) aria-current="page" @endif>
            <span class="app-nav-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 2.8v18.4M16.5 7.2c-.8-1.2-2.2-1.9-4.2-1.9-2.4 0-4 1.2-4 3s1.4 2.7 4 3.3 4.1 1.5 4.1 3.4-1.7 3.4-4.3 3.4c-2.1 0-3.8-.8-4.8-2.2"/></svg>
            </span>
            <span>Penjualan</span>
        </a>
        <a href="{{ route('reports.sales') }}" @class([
            'app-nav-link',
            'is-active' => request()->routeIs('reports.*'),
        ]) @if(request()->routeIs('reports.*')) aria-current="page" @endif>
            <span class="app-nav-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M4 19.5V4.5M4 19.5h16"/><path d="m7.5 15 3.2-3.5 3 2.2 4.8-6"/></svg>
            </span>
            <span>Laporan penjualan</span>
        </a>
    </nav>

    <div class="app-sidebar-footer">
        <div class="app-sidebar-divider"></div>
        <p class="app-sidebar-caption">Sistem persediaan &amp; penjualan</p>
    </div>
</aside>
