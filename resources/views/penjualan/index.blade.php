@extends('layouts.app')

@section('title', 'Daftar Penjualan')

@section('content')
    <div class="page-heading">
        <h1>Daftar Penjualan</h1>
    </div>

    <a class="button button-primary" href="{{ route('penjualan.create') }}">
        Buat Penjualan
    </a>

    @if (session('berhasil'))
        <p role="status">{{ session('berhasil') }}</p>
    @endif

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">No. Penjualan</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">User</th>
                    <th scope="col">Margin</th>
                    <th scope="col" class="money">Subtotal</th>
                    <th scope="col" class="money">PPN</th>
                    <th scope="col" class="money">Total</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPenjualan as $penjualan)
                    <tr>
                        <td>{{ sprintf('PJL-%06d', $penjualan->idpenjualan) }}</td>
                        <td>{{ $penjualan->tanggal_penjualan ?? '—' }}</td>
                        <td>{{ $penjualan->nama_user ?? '—' }}</td>
                        <td>{{ $penjualan->margin ?? '—' }}</td>
                        <td class="money">Rp{{ number_format($penjualan->subtotal_nilai ?? 0, 0, ',', '.') }}</td>
                        <td class="money">Rp{{ number_format($penjualan->ppn ?? 0, 0, ',', '.') }}</td>
                        <td class="money">Rp{{ number_format($penjualan->total_nilai ?? 0, 0, ',', '.') }}</td>
                        <td><a class="button" href="{{ route('penjualan.show', $penjualan->idpenjualan) }}">Lihat Detail</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Belum ada transaksi penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
