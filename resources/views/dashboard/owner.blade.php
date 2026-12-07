        @extends('layouts.app')

@section('title', 'Dashboard Owner')

@section('content')
    @php
        $rupiah = static fn ($nilai) => 'Rp' . number_format($nilai, 0, ',', '.');
    @endphp

    <style>
        .owner-heading { margin-bottom: 24px; }
        .owner-heading h1 { margin: 0; }
        .owner-heading p { color: #475569; margin: 4px 0 0; }
        .owner-grid { display: grid; gap: 24px; align-items: start; }
        .owner-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); margin-bottom: 24px; }
        .owner-lists { grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); }
        .owner-card { min-width: 0; border: 1px solid #cfd8eb; border-radius: 12px; background: #fff; box-shadow: 0 1px 2px #142b5514; }
        .owner-stat { padding: 20px 24px; }
        .owner-stat h2 { margin: 0; font-size: .95rem; color: #475569; }
        .owner-stat strong { display: block; margin-top: 8px; font-size: clamp(1.35rem, 3vw, 2.2rem); overflow-wrap: anywhere; }
        .owner-panel-heading, .owner-stock-row { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px; padding: 14px 20px; }
        .owner-panel-heading h2 { margin: 0; font-size: 1.1rem; }
        .owner-card .owner-button {
            white-space: nowrap;
            min-height: 34px;
            padding: 6px 10px;
        }

        .owner-card .owner-button-detail {
            background: #fff;
            color: #174ead;
            border: 1px solid #cfd8eb;
        }

        .owner-card .owner-button-detail:hover {
            background: #eff3ff;
        }
        .owner-card .table-scroll { border: 0; border-radius: 0 0 12px 12px; }
        .owner-sales-table :is(th, td) {
            padding: 10px 14px;
            vertical-align: middle;
            text-align: left;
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
        }

        .owner-sales-table .owner-button-detail {
            min-height: 32px;
            padding: 4px 10px;
            font-size: .875rem;
        }

        .owner-stock-row { border-top: 1px solid #cfd8eb; }
        .owner-stock { list-style: none; margin: 0; padding: 0; }
        .owner-badge { padding: 3px 10px; border-radius: 99px; color: #92400e; background: #fef3c7; }
        @media (max-width: 800px) {
            .owner-lists { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 580px) {
            .owner-stats { grid-template-columns: minmax(0, 1fr); gap: 12px; }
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
        <section class="owner-card owner-stat">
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
                            <tr><td colspan="5">Belum ada penjualan.</td></tr>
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
                    <li class="owner-stock-row">Belum ada barang dengan stok rendah.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
