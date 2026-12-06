<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Daily Mart</title>

    <style>
        :root {
            --page-bg: #e2f2ff;
            --text: #1e293b;
            --border: #bedcf5;
            --sidebar-start: #1e3a5f;
            --sidebar-end: #37306b;
            --menu-active: #dbeafe;
            --table-header: #334155;
            --navy: #253b73;
            --navy-hover: #1b2d59;
            --danger-bg: #fce8eb;
            --danger-hover: #f8d1d9;
            --danger-text: #8a243b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page-bg);
            color: var(--text);
            font: 16px/1.5 system-ui, sans-serif;
        }

        .app {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            min-height: 100vh;
        }

        .sidebar {
            padding: 24px 16px;
            background: linear-gradient(
                165deg,
                var(--sidebar-start) 0%,
                var(--sidebar-end) 100%
            );
        }

        .brand {
            display: block;
            margin-bottom: 24px;
            padding-inline: 12px;
            color: #fff;
            font-size: 1.35rem;
            font-weight: 750;
        }

        .menu-link {
            display: block;
            margin-bottom: 4px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #f1f5f9;
            text-decoration: none;
        }

        .menu-link:hover {
            background: #ffffff20;
            color: #fff;
        }

        .menu-link[aria-current="page"] {
            background: var(--menu-active);
            color: var(--sidebar-start);
            font-weight: 700;
        }

        .menu-link:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
        }

        main {
            min-width: 0;
            padding: clamp(16px, 4vw, 40px);
        }

        .panel {
            overflow-x: auto;
            padding: clamp(16px, 3vw, 28px);
            border: 1px solid var(--border);
            border-radius: 16px;
            background: #fff;
        }

        .panel h1:first-child {
            margin-top: 0;
        }

        .page-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .page-heading h1 {
            margin: 0;
        }

        .table-scroll,
        .purchase-table {
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        th {
            background: var(--table-header);
            color: #fff;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .money,
        .purchase-money {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .actions {
            text-align: center;
        }

        button,
        .button,
        .button-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 8px 12px;
            border: 0;
            border-radius: 8px;
            background: var(--navy);
            color: #fff;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        button:enabled:hover,
        .button:hover,
        a.button-primary:hover {
            background: var(--navy-hover);
        }

        button:disabled {
            opacity: .55;
            cursor: default;
        }

        .detail-button {
            display: inline-grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #e7f1ff;
            color: var(--navy);
            vertical-align: middle;
            text-decoration: none;
        }

        .detail-button:hover {
            background: var(--navy);
            color: #fff;
        }

        main :is(a, button, input, select):focus-visible {
            outline: 2px solid var(--navy);
            outline-offset: 2px;
        }

        input,
        select {
            max-width: 100%;
            padding: 8px;
            border: 1px solid #aebdd1;
            border-radius: 8px;
            background: #fff;
            color: var(--text);
            font: inherit;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .item-row {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 12px;
            min-width: 0;
            margin: 0 0 12px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .item-row label {
            display: grid;
            gap: 4px;
            min-width: 0;
        }

        .item-row label:first-child {
            flex: 1 1 240px;
        }

        .item-row input {
            width: 7rem;
        }

        .purchase-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--navy);
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
        }

        .purchase-back:hover {
            text-decoration: underline;
        }

        .purchase-detail h1 {
            margin: 8px 0 16px;
            font-size: clamp(1.4rem, 3vw, 2rem);
            line-height: 1.2;
        }

        .purchase-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 32px;
            margin: 0 0 20px;
        }

        .purchase-meta dt {
            color: #475569;
            font-size: .85rem;
        }

        .purchase-detail dd {
            margin: 0;
            font-weight: 600;
        }

        .purchase-qty {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .purchase-qty input {
            width: 4.5rem;
        }

        .purchase-detail button {
            padding: 8px 10px;
            font-size: .875rem;
        }

        .purchase-delete {
            background: var(--danger-bg);
            color: var(--danger-text);
        }

        button.purchase-delete:enabled:hover {
            background: var(--danger-hover);
        }

        .purchase-summary {
            width: min(100%, 300px);
            margin: 20px 0 0 auto;
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #eff6ff;
        }

        .purchase-summary div {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 4px 0;
        }

        .purchase-summary .purchase-total {
            margin-top: 8px;
            padding-top: 10px;
            border-top: 1px solid var(--border);
            color: var(--navy);
            font-weight: 700;
        }

        .purchase-notice {
            padding: 10px 12px;
            border-radius: 8px;
            background: #e8f5ed;
            color: #20533b;
        }

        ul.purchase-notice {
            padding-inline-start: 32px;
        }

        .purchase-error {
            background: var(--danger-bg);
            color: var(--danger-text);
        }

        @media (max-width: 640px) {
            .app {
                grid-template-columns: minmax(0, 1fr);
                grid-template-rows: auto 1fr;
            }

            .sidebar {
                padding: 14px 16px;
                background: linear-gradient(
                    110deg,
                    var(--sidebar-start) 0%,
                    var(--sidebar-end) 100%
                );
            }

            .brand {
                margin-bottom: 8px;
            }

            .sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 4px;
            }

            .menu-link {
                margin-bottom: 0;
            }
            .barang-form-actions {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px;
            }

            .barang-form-actions .barang-form-cancel {
                background: #e2f2ff;
                color: #22376a;
            }

            .barang-form-actions .barang-form-cancel:hover {
                background: #cbe7ff;
            }
        }
    </style>
</head>
<body>
    <div class="app">
        <aside class="sidebar">
        @if (session()->has('daily_mart_user.iduser'))
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="button button-primary">Keluar</button>
            </form>
        @endif
            <span class="brand">Daily Mart</span>

            <nav aria-label="Menu utama">
                <a class="menu-link" href="{{ route('satuan.index') }}"
                   @if (request()->routeIs('satuan.*')) aria-current="page" @endif>
                    Satuan
                </a>

                <a class="menu-link" href="{{ route('barang.index') }}"
                    @if (request()->routeIs('barang.*')) aria-current="page" @endif>
                        Barang
                </a>

                    <a class="menu-link" href="{{ route('vendor.index') }}"
                    @if (request()->routeIs('vendor.*')) aria-current="page" @endif>
                        Vendor
                </a>

                <a class="menu-link" href="{{ route('role.index') }}"
                @if (request()->routeIs('role.*')) aria-current="page" @endif>
                    Role
                </a>

                <a class="menu-link" href="{{ route('user.index') }}"
                @if (request()->routeIs('user.*')) aria-current="page" @endif>
                    User
                </a>

                <a class="menu-link" href="{{ route('margin-penjualan.index') }}"
                @if (request()->routeIs('margin-penjualan.*')) aria-current="page" @endif>
                    Margin Penjualan
                </a>

                <a class="menu-link" href="{{ route('pengadaan.index') }}"
                   @if (request()->routeIs('pengadaan.*')) aria-current="page" @endif>
                    Pengadaan
                </a>

                <a class="menu-link" href="{{ route('penerimaan.index') }}"
                    @if (request()->routeIs('penerimaan.*')) aria-current="page" @endif>
                    Penerimaan
                </a>

                <a class="menu-link" href="{{ route('penjualan.index') }}"
                @if (request()->routeIs('penjualan.*')) aria-current="page" @endif>
                    Penjualan
                </a>

                <a class="menu-link" href="{{ route('kartu-stok.index') }}"
                @if (request()->routeIs('kartu-stok.*')) aria-current="page" @endif>
                    Kartu Stok
                </a>
            </nav>
        </aside>

        <main>
            <div class="panel">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
