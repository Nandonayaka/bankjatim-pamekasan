<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Manajemen kulakan, stok, penjualan, dan laporan Koperasi Jatim 007">
    <title>@yield('title', 'Dashboard') — Koperasi Jatim 007</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        .app-shell { min-height: 100vh; }
        .app-sidebar {
            position: fixed; inset: 0 auto 0 0; z-index: 50; display: flex; flex-direction: column;
            width: 264px; padding: 26px 16px 18px; overflow-y: auto; color: #fff;
            background: linear-gradient(160deg, #b90f31 0%, #940e2a 100%);
            box-shadow: 8px 0 28px rgba(84, 13, 34, .12);
        }
        .app-sidebar-brand { display: flex; align-items: center; gap: 13px; padding: 0 8px 28px; }
        .app-brand-mark {
            display: grid; width: 48px; height: 48px; flex: none; place-items: center; overflow: hidden;
            border: 1px solid rgba(255,255,255,.25); border-radius: 15px; background: rgba(75, 4, 23, .28);
            box-shadow: 0 6px 16px rgba(60, 0, 16, .18);
        }
        .app-brand-mark img { width: 38px; height: 38px; object-fit: contain; }
        .app-brand-copy { min-width: 0; line-height: 1.25; }
        .app-brand-name { font-size: 14px; font-weight: 700; letter-spacing: .11em; }
        .app-brand-unit { margin-top: 3px; color: rgba(255,255,255,.78); font-size: 12px; font-weight: 500; }
        .app-nav-label { padding: 0 12px; color: rgba(255,255,255,.58); font-size: 10px; font-weight: 700; letter-spacing: .15em; }
        .app-nav { display: grid; gap: 7px; margin-top: 13px; }
        .app-nav-link {
            position: relative; display: flex; min-height: 46px; align-items: center; gap: 12px;
            padding: 0 13px; border-radius: 12px; color: rgba(255,255,255,.84);
            font-size: 13px; font-weight: 500; text-decoration: none; transition: background .18s, color .18s, transform .18s;
        }
        .app-nav-link:hover { transform: translateX(2px); background: rgba(255,255,255,.11); color: #fff; }
        .app-nav-link.is-active {
            color: #a10f2e; background: #fff; font-weight: 700;
            box-shadow: 0 7px 18px rgba(66, 0, 16, .2);
        }
        .app-nav-icon { display: grid; width: 22px; height: 22px; flex: none; place-items: center; }
        .app-nav-icon svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.7; }
        .app-sidebar-footer { margin-top: auto; padding: 18px 12px 2px; }
        .app-sidebar-divider { height: 1px; margin-bottom: 15px; background: rgba(255,255,255,.16); }
        .app-sidebar-caption { color: rgba(255,255,255,.72); font-size: 11px; font-weight: 500; }
        .app-content { min-width: 0; margin-left: 264px; }
        .app-topbar {
            position: sticky; top: 0; z-index: 20; display: flex; min-height: 76px; align-items: center;
            justify-content: space-between; gap: 16px; padding: 12px 32px;
            border-bottom: 1px solid #e2e8f0; background: rgba(255,255,255,.96); backdrop-filter: blur(12px);
        }
        .app-topbar-leading { display: flex; min-width: 0; align-items: center; gap: 12px; }
        .app-topbar-heading { min-width: 0; }
        .app-topbar-kicker { color: #b90f31; font-size: 10px; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; }
        .app-topbar-title { margin-top: 2px; color: #172033; font-size: 18px; font-weight: 600; }
        .app-topbar-actions { display: flex; flex: none; align-items: center; gap: 14px; }
        .app-user-name { color: #526071; font-size: 12px; font-weight: 500; }
        .app-logout {
            border: 1px solid #e2e8f0; border-radius: 9px; padding: 8px 13px;
            background: #fff; color: #475569; font-size: 12px; font-weight: 600; cursor: pointer;
            transition: border-color .18s, color .18s, background .18s;
        }
        .app-logout:hover { border-color: #f1b6c2; background: #fff6f7; color: #a10f2e; }
        .app-page { width: min(100%, 1440px); margin: 0 auto; padding: 30px 32px 40px; }
        .app-menu-toggle, .app-sidebar-backdrop { display: none; }
        .app-create-button {
            display: inline-flex; min-height: 42px; align-items: center; justify-content: center; gap: 8px;
            border: 0; border-radius: 11px; padding: 0 16px; background: #b90f31; color: #fff;
            font: inherit; font-size: 12px; font-weight: 700; cursor: pointer;
            box-shadow: 0 5px 13px rgba(185,15,49,.18); transition: transform .16s, background .16s, box-shadow .16s;
        }
        .app-create-button:hover { transform: translateY(-1px); background: #a10f2e; box-shadow: 0 8px 18px rgba(185,15,49,.23); }
        .app-create-button:disabled, .app-modal-submit:disabled { cursor: not-allowed; opacity: .48; box-shadow: none; }
        .app-create-button svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-linecap: round; stroke-width: 2; }
        .app-modal {
            width: min(600px, calc(100% - 32px)); max-height: min(88vh, 760px); margin: auto; padding: 0;
            overflow: auto; border: 1px solid #e8eaf0; border-radius: 19px; background: #fff; color: #172033;
            box-shadow: 0 26px 80px rgba(15,23,42,.25);
        }
        .app-modal::backdrop { background: rgba(16,24,40,.52); backdrop-filter: blur(3px); }
        .app-modal-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; padding: 22px 24px 17px; border-bottom: 1px solid #edf0f4; }
        .app-modal-title { margin: 0; color: #172033; font-size: 17px; font-weight: 700; }
        .app-modal-description { margin: 5px 0 0; color: #748094; font-size: 12px; line-height: 1.55; }
        .app-modal-close { display: grid; width: 34px; height: 34px; flex: none; place-items: center; border: 0; border-radius: 9px; background: #f3f5f8; color: #647084; cursor: pointer; }
        .app-modal-close:hover { background: #feecef; color: #a10f2e; }
        .app-modal-close svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-linecap: round; stroke-width: 2; }
        .app-modal-body { display: grid; gap: 16px; padding: 22px 24px 24px; }
        .app-modal-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px; }
        .app-modal-field label { display: block; margin-bottom: 6px; color: #414d60; font-size: 12px; font-weight: 600; }
        .app-modal-field input, .app-modal-field select {
            width: 100%; min-height: 42px; border: 1px solid #dbe1e9; border-radius: 9px; padding: 8px 11px;
            outline: none; background: #fff; color: #172033; font: inherit; font-size: 12px; transition: border-color .16s, box-shadow .16s;
        }
        .app-modal-field input:focus, .app-modal-field select:focus { border-color: #bd2140; box-shadow: 0 0 0 3px rgba(189,33,64,.1); }
        .app-modal-help { margin: 6px 0 0; color: #8993a3; font-size: 11px; line-height: 1.5; }
        .app-modal-alert { border: 1px solid #fecdd3; border-radius: 10px; padding: 11px 13px; background: #fff1f2; color: #9f1239; font-size: 12px; }
        .app-modal-actions { display: flex; justify-content: flex-end; gap: 9px; padding-top: 3px; }
        .app-modal-cancel, .app-modal-submit { min-height: 39px; border-radius: 9px; padding: 0 14px; font: inherit; font-size: 12px; font-weight: 600; cursor: pointer; }
        .app-modal-cancel { border: 1px solid #e1e5eb; background: #fff; color: #596579; }
        .app-modal-cancel:hover { background: #f8fafc; }
        .app-modal-submit { border: 1px solid #b90f31; background: #b90f31; color: #fff; }
        .app-modal-submit:hover { background: #a10f2e; }
        @media (max-width: 900px) {
            .app-sidebar { transform: translateX(-105%); transition: transform .22s ease; }
            .app-sidebar.is-open { transform: translateX(0); }
            .app-content { margin-left: 0; }
            .app-menu-toggle {
                display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px;
                border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; color: #475569; cursor: pointer;
            }
            .app-menu-toggle svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-linecap: round; stroke-width: 1.8; }
            .app-sidebar-backdrop.is-open { position: fixed; inset: 0; z-index: 40; display: block; border: 0; background: rgba(15,23,42,.45); }
            .app-topbar { min-height: 68px; padding: 10px 16px; }
            .app-topbar-kicker { display: none; }
            .app-topbar-title { font-size: 16px; }
            .app-page { padding: 22px 16px 32px; }
        }
        @media (max-width: 520px) {
            .app-topbar { gap: 8px; }
            .app-topbar-actions { gap: 8px; }
            .app-user-name { display: none; }
            .app-logout { padding: 7px 10px; }
            .app-page { padding-right: 12px; padding-left: 12px; }
            .app-modal-header { padding: 19px 18px 15px; }
            .app-modal-body { padding: 18px; }
            .app-modal-grid { grid-template-columns: 1fr; gap: 12px; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 font-['Poppins'] text-slate-800 antialiased">
<div class="app-shell">
    @include('layouts.partials.sidebar')

    <div class="app-content">
        <header class="app-topbar">
            <div class="app-topbar-leading">
                <button type="button" id="sidebar-toggle" class="app-menu-toggle" aria-label="Buka menu" aria-expanded="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div class="app-topbar-heading">
                    <p class="app-topbar-kicker">Koperasi Jatim 007</p>
                    <h1 class="app-topbar-title">@yield('page_title', 'Dashboard')</h1>
                </div>
            </div>
            <div class="app-topbar-actions">
                <span class="app-user-name">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="app-logout">Keluar</button>
                </form>
            </div>
        </header>

        <main class="app-page">
            @if(session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error') && !session('stock_error') && !session('sale_error'))
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                    <p class="font-semibold">Data belum dapat disimpan:</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
    <button type="button" id="sidebar-backdrop" class="app-sidebar-backdrop" aria-label="Tutup menu"></button>
</div>
<script>
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const toggle = document.getElementById('sidebar-toggle');
    const closeSidebar = () => {
        sidebar?.classList.remove('is-open');
        backdrop?.classList.remove('is-open');
        toggle?.setAttribute('aria-expanded', 'false');
    };
    toggle?.addEventListener('click', () => {
        const isOpen = sidebar?.classList.toggle('is-open');
        backdrop?.classList.toggle('is-open', Boolean(isOpen));
        toggle.setAttribute('aria-expanded', String(Boolean(isOpen)));
    });
    backdrop?.addEventListener('click', closeSidebar);
    sidebar?.querySelectorAll('a').forEach(link => link.addEventListener('click', closeSidebar));

    document.querySelectorAll('[data-modal-target]').forEach(button => {
        button.addEventListener('click', () => document.getElementById(button.dataset.modalTarget)?.showModal());
    });
    document.querySelectorAll('[data-modal-close]').forEach(button => {
        button.addEventListener('click', () => button.closest('dialog')?.close());
    });
    document.querySelectorAll('.app-modal').forEach(dialog => {
        dialog.addEventListener('click', event => {
            if (event.target === dialog) dialog.close();
        });
    });
    document.querySelector('.app-modal[data-reopen="true"]')?.showModal();
</script>
@stack('scripts')
</body>
</html>
