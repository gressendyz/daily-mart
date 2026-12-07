@extends('layouts.app')

@section('title', 'Daftar Pengadaan')

@section('content')

    <div class="page-heading pengadaan-heading">
        <div>
            <h1>Daftar Pengadaan</h1>
            <p>Daftar transaksi pengadaan yang telah dilakukan.</p>
        </div>

        <a class="button button-primary" href="{{ route('pengadaan.create') }}">
            <span aria-hidden="true">＋</span>&nbsp; Buat Pengadaan
        </a>
    </div>

    @if (session('berhasil'))
        <p class="purchase-notice" role="status">{{ session('berhasil') }}</p>
    @endif

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">No. Pengadaan</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Vendor</th>
                    <th scope="col" class="money">Subtotal</th>
                    <th scope="col" class="money">PPN</th>
                    <th scope="col" class="money">Total</th>
                    <th scope="col" class="actions">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPengadaan as $pengadaan)
                    <tr>
                        <td>{{ sprintf('PGD-%06d', $pengadaan->idpengadaan) }}</td>
                        <td>{{ $pengadaan->tanggal_pengadaan }}</td>
                        <td>{{ $pengadaan->nama_vendor }}</td>
                        <td class="money">
                            Rp{{ number_format($pengadaan->subtotal_nilai, 0, ',', '.') }}
                        </td>
                        <td class="money">
                            Rp{{ number_format($pengadaan->ppn, 0, ',', '.') }}
                        </td>
                        <td class="money">
                            Rp{{ number_format($pengadaan->total_nilai, 0, ',', '.') }}
                        </td>
                        <td class="actions">
                            <a class="detail-button"
                               href="{{ route('pengadaan.show', $pengadaan->idpengadaan) }}"
                               aria-label="Lihat detail pengadaan nomor {{ $pengadaan->idpengadaan }}"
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
                        <td colspan="7">Belum ada pengadaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
