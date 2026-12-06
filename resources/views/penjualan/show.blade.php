@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')
    <div class="page-heading">
        <h1>Detail Penjualan #{{ $penjualan->idpenjualan }}</h1>

        <a class="button" href="{{ route('penjualan.index') }}">
            Kembali ke Daftar Penjualan
        </a>
    </div>

    <p><strong>Kasir</strong> {{ $penjualan->nama_user ?? '—' }}</p>
    <p><strong>Tanggal</strong> {{ $penjualan->tanggal_penjualan ?? '—' }}</p>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">Barang</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col" class="money">Harga Satuan</th>
                    <th scope="col" class="money">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($detail as $barang)
                    <tr>
                        <td>{{ $barang->nama_barang ?? '—' }}</td>
                        <td>{{ $barang->jumlah }}</td>
                        <td class="money">Rp{{ number_format($barang->harga_satuan, 0, ',', '.') }}</td>
                        <td class="money">Rp{{ number_format($barang->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada detail barang.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">Subtotal Penjualan</td>
                    <td class="money">Rp{{ number_format($penjualan->subtotal_nilai, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3">PPN</td>
                    <td class="money">Rp{{ number_format($penjualan->ppn, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td class="money"><strong>Rp{{ number_format($penjualan->total_nilai, 0, ',', '.') }}</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
