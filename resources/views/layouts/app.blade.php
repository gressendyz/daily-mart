<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Daily Mart</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --accent: #47a5ff;
            --accent-hover: #2e95fa;
            --accent-active: #1d86ee;
            --ink: #000000;
            --muted: #4c5055;
            --surface: #ffffff;
            --brand-orange: #ff8f00;

            --font-heading: 'Montserrat', system-ui, sans-serif;
            --font-body: 'Roboto', system-ui, sans-serif;
            --page-bg: #dce7f2;
            --border: #dce6f2;
            --field-border: #a2b5c8;
            --table-header: #ecf5ff;
            --table-hover-bg: #f5faff;
            --card-border: var(--border);
            --card-shadow: 0 4px 14px rgb(0 0 0 / 5%), 0 1px 3px rgb(0 0 0 / 4%);

            --text: var(--ink);
            --sidebar-start: #142b49;
            --header-end: #245a87;
            --navy: #174985;
            --warning-bg: #fff3e0;
            --warning-text: #713700;
            --danger-bg: #fce8eb;
            --danger-hover: #f8d1d9;
            --danger-text: #8a243b;
            --error-bg: var(--danger-bg);
            --error-text: var(--danger-text);
        }
    </style>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page-bg);
            color: var(--text);
            font: 16px/1.5 var(--font-body);
        }

        .dm-shell {
            min-height: 100vh;
        }

        .dm-header {
            background: linear-gradient(105deg, var(--sidebar-start), var(--header-end));
            color: #fff;
        }

        .dm-header-inner,
        .dm-shell .dm-content {
            width: min(calc(100% - 48px), 1280px);
            margin-inline: auto;
        }

        .dm-header-inner {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-block: 12px;
            min-height: 65px;
        }

        .dm-identity {
            margin-right: auto;
        }

        .dm-identity strong,
        .dm-identity span {
            display: block;
        }

        .dm-identity strong {
            font-size: 1.25rem;
        }

        .dm-identity span {
            color: #dceeff;
            font-size: .85rem;
            overflow-wrap: anywhere;
        }

        .dm-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
        }

        .dm-header .dm-link,
        .dm-header summary,
        .dm-header .dm-logout button {
            padding: 8px 12px;
            border-radius: 8px;
            color: inherit;
            font: inherit;
            text-decoration: none;
        }

        .dm-link {
            display: block;
        }

        .dm-header :is(.dm-link, summary, button):hover,
        .dm-dropdown[open] summary {
            background: #ffffff20;
        }

        .dm-header .dm-link[aria-current="page"],
        .dm-header .dm-link[aria-current="page"]:hover {
            background: rgb(255 255 255 / 16%);
            color: #fff;
        }

        .dm-header :is(a, summary, button):focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .dm-dropdown {
            position: relative;
        }

        .dm-dropdown summary {
            cursor: pointer;
        }

        .dm-dropdown-panel {
            position: absolute;
            z-index: 20;
            top: calc(100% + 4px);
            right: 0;
            min-width: max-content;
            padding: 6px;
            border-radius: 8px;
            background: var(--sidebar-start);
            box-shadow: 0 8px 24px #0f172a40;
        }

        .dm-header .dm-logout {
            margin: 0;
        }

        .dm-header .dm-logout button {
            flex-shrink: 0;
            background: transparent;
            border: 1px solid #ffffff66;
            cursor: pointer;
        }

        .dm-shell .dm-content {
            min-width: 0;
            margin-block: 32px;
        }

        .panel {
            overflow-x: auto;
            padding: clamp(16px, 3vw, 28px);
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
        }

        .dm-content h1 { font-size: 1.55rem; }

        .dm-content :is(.table-scroll, .purchase-table, .pos-panel) {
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
            color: var(--text);
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .dm-content h1,
        .dm-content h2,
        .dm-content h3,
        .dm-identity strong {
            font-family: var(--font-heading);
        }

        .dm-content tbody tr:hover td {
            background-color: var(--table-hover-bg);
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
            background: var(--accent);
            color: var(--ink);
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        button:enabled:hover,
        .button:hover,
        a.button-primary:hover {
            background: var(--accent-hover);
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
            background: var(--accent);
            color: var(--ink);
        }

        main :is(a, button, input, select, textarea):focus-visible {
            outline: 2px solid var(--navy);
            outline-offset: 2px;
        }

        input,
        select,
        textarea {
            max-width: 100%;
            padding: 8px;
            border: 1px solid var(--field-border);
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
            color: var(--muted);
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
            .dm-header-inner,
            .dm-shell .dm-content {
                width: calc(100% - 32px);
            }

            .dm-header-inner {
                flex-wrap: wrap;
            }

            .dm-nav {
                order: 1;
                width: 100%;
            }

            .dm-dropdown-panel {
                position: static;
                min-width: 0;
                margin-top: 4px;
            }

            .barang-form-actions {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px;
            }

            .barang-form-actions .barang-form-cancel {
                background: var(--page-bg);
                color: var(--navy);
            }

            .barang-form-actions .barang-form-cancel:hover {
                background: #cbe7ff;
            }
        }
    </style>
    @stack('head')
</head>
<body class="@yield('body_class')">
    <div class="app dm-shell">
        @php
            $idRole = request()->attributes->get('daily_mart_role');
            $username = request()->attributes->get('daily_mart_username');
            $namaRole = request()->attributes->get('daily_mart_role_name');

            $grupMenu = [
                'Data Master' => [
                    'barang' => ['Barang', 1],
                    'satuan' => ['Satuan', 1],
                    'vendor' => ['Vendor', 1],
                    'user' => ['User', 1],
                    'role' => ['Role', 1],
                    'margin-penjualan' => ['Margin Penjualan', 1],
                ],
                'Transaksi' => [
                    'pengadaan' => ['Pengadaan', 2],
                    'penerimaan' => ['Penerimaan', 3],
                    'penjualan' => ['Penjualan', 4],
                    'retur' => ['Retur ke Vendor', 3],
                ],
            ];
        @endphp

        <header class="dm-header">
            <div class="dm-header-inner">
                <div class="dm-identity">
                    <strong>Daily Mart</strong>
                    @if ($username && $namaRole)
                        <span>{{ $username }} · {{ $namaRole }}</span>
                    @endif
                </div>

                <nav class="dm-nav" aria-label="Navigasi utama">
                @if (in_array((int) $idRole, [1, 2, 3, 4, 5], true))
                    <a class="dm-link"
                    href="{{ route((int) $idRole === 5 ? 'dashboard.owner' : 'dashboard.staff') }}"
                    @if (request()->routeIs('dashboard.owner', 'dashboard.staff')) aria-current="page" @endif>
                        Dashboard
                    </a>
                @endif
                    @foreach ($grupMenu as $judul => $daftar)
                        @php
                            $menu = array_filter(
                                $daftar,
                                fn ($item) => $idRole === 5 || $idRole === $item[1]
                            );
                        @endphp

                        @if (count($menu) === 1)
                            @php
                            $modul = array_key_first($menu);
                        @endphp

                            <a class="dm-link" href="{{ route($modul . '.index') }}"
                            @if (request()->routeIs($modul . '.*')) aria-current="page" @endif>
                                {{ $menu[$modul][0] }}
                            </a>
                        @elseif (count($menu) > 1)
                            <details class="dm-dropdown">
                                <summary>{{ $judul }}</summary>
                                <div class="dm-dropdown-panel">
                                    @foreach ($menu as $modul => [$label])
                                        <a class="dm-link" href="{{ route($modul . '.index') }}"
                                        @if (request()->routeIs($modul . '.*')) aria-current="page" @endif>
                                            {{ $label }}
                                        </a>
                                    @endforeach
                                </div>
                            </details>
                        @endif
                    @endforeach

                    @if (in_array($idRole, [2, 3, 4, 5], true))
                        <a class="dm-link" href="{{ route('kartu-stok.index') }}"
                        @if (request()->routeIs('kartu-stok.*')) aria-current="page" @endif>
                            Kartu Stok
                        </a>
                    @endif
                </nav>

                @if (session()->has('daily_mart_user.iduser'))
                    <form class="dm-logout" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                @endif
            </div>
        </header>
        <main class="dm-content">
            @yield('content')
        </main>
    </div>
</body>
</html>
