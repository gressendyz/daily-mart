@extends('layouts.app')

@section('title', 'Kartu Stok')

@section('content')
    <div class="page-heading">
        <h1>Kartu Stok</h1>
    </div>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Barang</th>
                    <th scope="col">Mutasi</th>
                    <th scope="col">No. Transaksi</th>
                    <th scope="col">Masuk</th>
                    <th scope="col">Keluar</th>
                    <th scope="col">Saldo Setelah Mutasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mutasiStok as $mutasi)
                    <tr>
                        <td>{{ $mutasi->created_at ?? '—' }}</td>
                        <td>{{ $mutasi->nama_barang ?? '—' }}</td>
                        <td>
                            {{ match ($mutasi->jenis_transaksi) {
                                'M' => 'Stok Masuk',
                                'K' => 'Stok Keluar',
                                default => $mutasi->jenis_transaksi ?? '—',
                            } }}
                        </td>
                        <td>
                            {{ $mutasi->idtransaksi === null ? '—' : '#' . $mutasi->idtransaksi }}
                        </td>
                        <td>{{ $mutasi->masuk ?? 0 }}</td>
                        <td>{{ $mutasi->keluar ?? 0 }}</td>
                        <td>{{ $mutasi->stock ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada mutasi stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
