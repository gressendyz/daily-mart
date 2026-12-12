@extends('layouts.app')

@section('title', 'Dashboard Owner')
@section('body_class', 'owner-dashboard-page')

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
@endpush

@section('content')
    @php
        $rupiah = static fn ($nilai) => 'Rp' . number_format($nilai, 0, ',', '.');
    @endphp

    <style>
        .owner-heading {
            margin-bottom: 24px;
        }

        .owner-heading h1 {
            margin: 0;
            font-family: 'Montserrat', system-ui, sans-serif;
            font-weight: 700;
            font-size: clamp(1.55rem, 2.4vw, 1.85rem);
            line-height: 1.2;
            color: var(--ink);
        }

        .owner-heading p {
            margin: 6px 0 0;
            color: var(--muted);
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 400;
        }

        .owner-grid {
            display: grid;
            gap: 24px;
            align-items: start;
        }

        .owner-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin-bottom: 24px;
        }

        .owner-lists {
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
        }

        .owner-card {
            min-width: 0;
            border: 1px solid var(--card-border);
            border-radius: 14px;
            background: var(--surface);
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .owner-stat {
            padding: 20px 24px;
            border-top: 3px solid var(--accent);
        }

        .owner-stat-warning {
            border-top-color: var(--brand-orange);
        }

        .owner-stat h2 {
            margin: 0;
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 500;
            font-size: 0.925rem;
            color: var(--muted);
        }

        .owner-stat strong {
            display: block;
            margin-top: 10px;
            font-family: 'Montserrat', system-ui, sans-serif;
            font-weight: 700;
            font-size: clamp(1.45rem, 3vw, 2.25rem);
            line-height: 1.15;
            color: var(--ink);
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .owner-panel-heading,
        .owner-stock-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 16px 20px;
        }

        .owner-panel-heading h2 {
            margin: 0;
            font-family: 'Montserrat', system-ui, sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--ink);
        }

        .owner-card .owner-button {
            white-space: nowrap;
            min-height: 36px;
            padding: 6px 12px;
            border-radius: 8px;
            background: var(--accent);
            color: var(--ink);
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .owner-card .owner-button:hover {
            background: var(--accent-hover);
            color: var(--ink);
        }

        .owner-card .owner-button:focus-visible {
            outline: 2.5px solid var(--ink);
            outline-offset: 2px;
            box-shadow: 0 0 0 4px rgba(71, 165, 255, 0.45);
        }

        .owner-card .owner-button-detail {
            background: var(--surface);
            color: var(--ink);
            border: 1px solid var(--card-border);
        }

        .owner-card .owner-button-detail:hover {
            background: var(--table-hover-bg);
            border-color: var(--accent);
            color: var(--ink);
        }

        .owner-card .owner-button-detail:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
            box-shadow: none;
        }

        .owner-card .table-scroll {
            border: 0;
            border-radius: 0 0 14px 14px;
        }

        .owner-sales-table th {
            background: var(--table-header);
            color: var(--ink);
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 500;
            border-bottom: 1px solid var(--card-border);
        }

        .owner-sales-table :is(th, td) {
            padding: 11px 16px;
            vertical-align: middle;
            text-align: left;
        }

        .owner-sales-table td {
            color: var(--ink);
            border-bottom-color: #EBF1F7;
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 400;
        }

        .owner-sales-table tbody tr:hover td {
            background: var(--table-hover-bg);
        }

        .owner-sales-empty {
            color: var(--muted) !important;
        }

        .owner-sales-table .money {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .owner-sales-table .owner-action {
            text-align: center;
            white-space: nowrap;
        }

        .owner-sales-table .owner-ref {
            white-space: nowrap;
            font-weight: 500;
        }

        .owner-sales-table .owner-button-detail {
            min-height: 32px;
            padding: 4px 10px;
            font-size: 0.875rem;
        }

        .owner-stock {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .owner-stock-row {
            border-top: 1px solid #EBF1F7;
            transition: background-color 0.12s ease;
        }

        .owner-stock-row:hover {
            background: var(--table-hover-bg);
        }

        .owner-stock-row strong {
            color: var(--ink);
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 500;
        }

        .owner-stock-row small {
            color: var(--muted);
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 400;
        }

        .owner-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            padding: 4px 11px;
            border-radius: 999px;
            border: 1px solid rgba(255, 143, 0, 0.42);
            background: #FFF3E0;
            color: var(--ink);
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 500;
            font-size: 0.875rem;
            font-variant-numeric: tabular-nums;
        }

        @media (max-width: 800px) {
            .owner-lists {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 580px) {
            .owner-stats {
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
            }
        }
    </style>

    <div class="owner-heading">
        <h1>Dashboard Owner</h1>
        <p>Ringkasan operasional Daily Mart hari ini.</p>
    </div>

    <div class="owner-grid owner-stats">
        <section class="owner-card owner-stat">
            <h2>Penjualan Hari Ini</h2>
            <strong>{{ $rupiah($ringkasan->penjualan) }}</strong>
        </section>
        <section class="owner-card owner-stat">
            <h2>Transaksi Hari Ini</h2>
            <strong>{{ $ringkasan->transaksi }}</strong>
        </section>
        <section class="owner-card owner-stat owner-stat-warning">
            <h2>Barang Stok Rendah</h2>
            <strong>{{ count($stokRendah) }}</strong>
        </section>
    </div>

    <div class="owner-grid owner-lists">
        <section class="owner-card" aria-labelledby="judul-penjualan-terbaru">
            <div class="owner-panel-heading">
                <h2 id="judul-penjualan-terbaru">Penjualan Terbaru</h2>
                <a class="button button-primary owner-button" href="{{ route('penjualan.index') }}">Daftar Penjualan →</a>
            </div>
            <div class="table-scroll">
                <table class="owner-sales-table">
                    <thead>
                        <tr>
                            <th scope="col">No. Penjualan</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Petugas</th>
                            <th scope="col" class="money">Total</th>
                            <th scope="col" class="owner-action">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjualanTerbaru as $penjualan)
                            <tr>
                                <td class="owner-ref">{{ sprintf('PJL-%06d', $penjualan->No) }}</td>
                                <td>{{ $penjualan->{'Tanggal Penjualan'} ?? '—' }}</td>
                                <td>{{ $penjualan->{'Nama User'} ?? '—' }}</td>
                                <td class="money">{{ $rupiah($penjualan->Total) }}</td>
                                <td class="owner-action">
                                    <a class="button owner-button owner-button-detail"
                                       href="{{ route('penjualan.show', $penjualan->No) }}">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="owner-sales-empty">Belum ada penjualan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="owner-card" aria-labelledby="judul-stok-rendah">
            <div class="owner-panel-heading">
                <h2 id="judul-stok-rendah">Barang Stok Rendah</h2>
                <a class="button button-primary owner-button" href="{{ route('kartu-stok.index') }}">Kartu Stok →</a>
            </div>
            <ul class="owner-stock">
                @forelse (array_slice($stokRendah, 0, 5) as $barang)
                    <li class="owner-stock-row">
                        <div><strong>{{ $barang->nama }}</strong><br><small>Batas stok rendah: {{ $batasStokRendah }}</small></div>
                        <span class="owner-badge">{{ $barang->saldo }}</span>
                    </li>
                @empty
                    <li class="owner-stock-row owner-sales-empty">Belum ada barang dengan stok rendah.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
