@extends('layouts.app')

@section('title', 'Daftar Penjualan')

@section('content')

    <div class="page-heading penjualan-heading">
        <div>
            <h1>Daftar Penjualan</h1>
            <p>Daftar transaksi penjualan yang telah dilakukan.</p>
        </div>

        <a class="button button-primary" href="{{ route('penjualan.create') }}">
            <span aria-hidden="true">＋</span>&nbsp; Buat Penjualan
        </a>
    </div>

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
                    <th scope="col" class="actions">Aksi</th>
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
                        <td class="actions">
                            <a class="detail-button"
                               href="{{ route('penjualan.show', $penjualan->idpenjualan) }}"
                               aria-label="Lihat detail penjualan nomor {{ $penjualan->idpenjualan }}"
                               title="Lihat Detail">
                                <svg width="20" height="20" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round"
                                     aria-hidden="true">
                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                            </a>
                        </td>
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
