@extends('layouts.app')

@section('title', 'Detail Penerimaan')

@section('content')
    <style>
        .receipt-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 32px;
            margin: 0 0 24px;
        }

        .receipt-meta dt {
            color: #545a70;
            font-size: .875rem;
        }

        .receipt-meta dd {
            margin: 2px 0 0;
            font-weight: 600;
        }

        .receipt-meta a {
            color: #22376a;
        }
    </style>
    <p>
        <a href="{{ route('penerimaan.index') }}">← Daftar Penerimaan</a>
    </p>

    <div class="page-heading">
        <h1>Detail Penerimaan {{ sprintf('PNR-%06d', $penerimaan->idpenerimaan) }}</h1>

        <a class="button button-primary"
         href="{{ route('retur.create', $penerimaan->idpenerimaan) }}">
            Buat Retur
        </a>
    </div>

    @if (session('berhasil'))
        <p role="status">{{ session('berhasil') }}</p>
    @endif

    <dl class="receipt-meta">
        <div>
            <dt>Pengadaan</dt>
            <dd>
                @if ($penerimaan->idpengadaan !== null)
                    <a href="{{ route('pengadaan.show', $penerimaan->idpengadaan) }}">
                        {{ sprintf('PGD-%06d', $penerimaan->idpengadaan) }}
                    </a>
                @else
                    —
                @endif
            </dd>
        </div>

        <div>
            <dt>Vendor</dt>
            <dd>{{ $penerimaan->nama_vendor ?? '—' }}</dd>
        </div>

        <div>
            <dt>Tanggal Penerimaan</dt>
            <dd>{{ $penerimaan->created_at ?? '—' }}</dd>
        </div>
    </dl>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">Barang</th>
                    <th scope="col">Jumlah Diterima</th>
                    <th scope="col" class="money">Harga Aktual per Satuan</th>
                    <th scope="col" class="money">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($detail as $barang)
                    <tr>
                        <td>{{ $barang->nama_barang ?? '—' }}</td>
                        <td>{{ $barang->jumlah_terima ?? '—' }}</td>
                        <td class="money">
                            @if ($barang->harga_satuan_terima !== null)
                                Rp{{ number_format($barang->harga_satuan_terima, 0, ',', '.') }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="money">
                            @if ($barang->sub_total_terima !== null)
                                Rp{{ number_format($barang->sub_total_terima, 0, ',', '.') }}
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada detail barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
