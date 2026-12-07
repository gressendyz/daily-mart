@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')
    @php
        $nomorNota = sprintf('PJL-%06d', $penjualan->idpenjualan);
        $rupiah = static fn ($nilai) => 'Rp' . number_format($nilai, 0, ',', '.');
    @endphp

    <style>
        .sales-page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .sales-back { color: #174ead; text-decoration: none; }
        .sales-back:hover { text-decoration: underline; }
        .sales-detail-grid .sales-transaction { padding: 0; }
        .sales-card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 20px;
        }
        .sales-detail-grid .sales-card-heading h1 { font-size: 1.25rem; margin: 0; overflow-wrap: anywhere; }
        .sales-status { background: #dcfce7; color: #166534; border-radius: 99px; padding: 4px 10px; font-size: .8rem; }
        .sales-metadata {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(140px, 100%), 1fr));
            gap: 12px;
            margin: 0;
            padding: 14px 20px;
            background: #f4f7fd;
        }
        .sales-metadata dt { font-size: .8rem; color: #475569; }
        .sales-metadata dd { margin: 0; font-weight: 600; }
        .sales-transaction .table-scroll { border: 0; border-radius: 0; }
        .sales-transaction :is(thead, tfoot) th,
        .sales-transaction tfoot td { background: #f4f7fd; color: #17263b; }
        .sales-transaction tfoot th { text-align: right; font-weight: 500; }
        .receipt-preview-heading { font-size: 1rem; padding-bottom: 12px; border-bottom: 1px solid #e1e9f5; }
        .sales-receipt h3 { text-transform: uppercase; }
        .sales-detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
            align-items: start;
            gap: 20px;
        }
        .sales-detail-grid .panel { min-width: 0; }
        .sales-detail-grid h2 { margin-top: 0; }
        .sales-receipt {
            box-sizing: border-box;
            width: 80mm;
            max-width: 100%;
            margin: 0 auto;
            padding: 4mm;
            background: #fff;
            color: #000;
            border: 1px solid #dbe4f0;
            font: 12px/1.45 ui-monospace, Consolas, monospace;
            overflow-wrap: anywhere;
        }
        .sales-receipt h3 { margin: 0 0 8px; text-align: center; }
        .receipt-meta { margin-bottom: 8px; }
        .receipt-items { padding-block: 8px; border-block: 1px dashed; }
        .receipt-item { margin: 4px 0; break-inside: avoid; }
        .receipt-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 8px;
        }
        .receipt-row > :last-child { white-space: nowrap; }
        .receipt-totals { margin-top: 8px; break-inside: avoid; }

        .receipt-thanks {
            border-top: 1px dashed;
            margin: 8px 0 0;
            padding-top: 8px;
            text-align: center;
        }

        @media (max-width: 900px) {
            .sales-detail-grid { grid-template-columns: minmax(0, 1fr); }
        }

        @media print {
            @page { margin: 0; }
            html, body { margin: 0; padding: 0; background: #fff; }
            .dm-header, .sales-page-heading, .sales-transaction, .receipt-preview-heading {
                display: none !important;
            }
            .app.dm-shell, .app.dm-shell .dm-content,
            .sales-detail-grid, .sales-detail-grid .receipt-preview {
                display: block;
                width: auto;
                max-width: none;
                min-height: 0;
                margin: 0;
                padding: 0;
                border: 0;
                overflow: visible;
                background: #fff;
            }
            .sales-receipt { max-width: 100%; margin: 0; border: 0; }
        }
    </style>

    <div class="sales-page-heading">
        <a class="sales-back" href="{{ route('penjualan.index') }}">← Kembali ke Daftar Penjualan</a>
        <button type="button" class="button button-primary" id="cetak-nota">Cetak Nota</button>
    </div>

    <div class="sales-detail-grid">
        <section class="panel sales-transaction" aria-labelledby="judul-rincian">
            <div class="sales-card-heading">
                <h1 id="judul-rincian">{{ $nomorNota }}</h1>
                <span class="sales-status">Terkonfirmasi</span>
            </div>

            <dl class="sales-metadata">
                <div><dt>Tanggal Transaksi</dt><dd>{{ $penjualan->tanggal_penjualan ?? '—' }}</dd></div>
                <div><dt>Akun Petugas</dt><dd>{{ $penjualan->nama_user ?? '—' }}</dd></div>
                <div><dt>Total Pembayaran</dt><dd>{{ $rupiah($penjualan->total_nilai) }}</dd></div>
            </dl>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Barang</th>
                            <th scope="col" class="money">Harga Satuan</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col" class="money">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($detail as $barang)
                            <tr>
                                <td>{{ $barang->nama_barang ?? '—' }}</td>
                                <td class="money">{{ $rupiah($barang->harga_satuan) }}</td>
                                <td>{{ $barang->jumlah }}</td>
                                <td class="money">{{ $rupiah($barang->subtotal) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Belum ada detail barang.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th scope="row" colspan="3">Subtotal Penjualan</th>
                            <td class="money">{{ $rupiah($penjualan->subtotal_nilai) }}</td>
                        </tr>
                        <tr>
                            <th scope="row" colspan="3">PPN</th>
                            <td class="money">{{ $rupiah($penjualan->ppn) }}</td>
                        </tr>
                        <tr>
                            <th scope="row" colspan="3">Total</th>
                            <td class="money"><strong>{{ $rupiah($penjualan->total_nilai) }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <aside class="panel receipt-preview">
            <h2 class="receipt-preview-heading">Pratinjau Nota</h2>

            <article class="sales-receipt" aria-label="Nota penjualan">
                <h3>Daily Mart</h3>
                <div class="receipt-meta">
                    <div class="receipt-row"><span>No.</span><span>{{ $nomorNota }}</span></div>
                    <div class="receipt-row"><span>Tanggal</span><span>{{ $penjualan->tanggal_penjualan ?? '—' }}</span></div>
                    <div class="receipt-row"><span>Petugas</span><span>{{ $penjualan->nama_user ?? '—' }}</span></div>
                </div>

                <div class="receipt-items">
                    @forelse ($detail as $barang)
                        <div class="receipt-item">
                            <strong>{{ $barang->nama_barang ?? '—' }}</strong>
                            <div class="receipt-row">
                                <span>{{ $barang->jumlah }} × {{ $rupiah($barang->harga_satuan) }}</span>
                                <span>{{ $rupiah($barang->subtotal) }}</span>
                            </div>
                        </div>
                    @empty
                        <div>Belum ada detail barang.</div>
                    @endforelse
                </div>

                <div class="receipt-totals">
                    <div class="receipt-row"><span>Subtotal</span><span>{{ $rupiah($penjualan->subtotal_nilai) }}</span></div>
                    <div class="receipt-row"><span>PPN</span><span>{{ $rupiah($penjualan->ppn) }}</span></div>
                    <div class="receipt-row"><strong>Total</strong><strong>{{ $rupiah($penjualan->total_nilai) }}</strong></div>
                </div>
                <p class="receipt-thanks">Terima kasih telah berbelanja</p>
            </article>
        </aside>
    </div>

    <script>
        document.getElementById('cetak-nota').addEventListener('click', () => window.print());
    </script>
@endsection
