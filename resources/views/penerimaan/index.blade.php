@extends('layouts.app')

@section('title', 'Daftar Penerimaan')

@section('content')

    <div class="page-heading penerimaan-heading">
        <div>
            <h1>Daftar Penerimaan</h1>
            <p>Daftar transaksi penerimaan yang telah dilakukan.</p>
        </div>

        <a class="button button-primary" href="{{ route('penerimaan.create') }}">
            <span aria-hidden="true">＋</span>&nbsp; Buat Penerimaan
        </a>
    </div>

    @if (session('berhasil'))
        <p role="status">{{ session('berhasil') }}</p>
    @endif

    <div class="table-scroll penerimaan-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">No. Penerimaan</th>
                    <th scope="col">No. Pengadaan</th>
                    <th scope="col">Vendor</th>
                    <th scope="col">Tanggal Penerimaan</th>
                    <th scope="col" class="actions">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPenerimaan as $penerimaan)
                    <tr>
                        <td>{{ sprintf('PNR-%06d', $penerimaan->idpenerimaan) }}</td>
                        <td>
                            {{ $penerimaan->idpengadaan === null
                                ? '—'
                                : sprintf('PGD-%06d', $penerimaan->idpengadaan) }}
                        </td>
                        <td>{{ $penerimaan->nama_vendor ?? '—' }}</td>
                        <td>{{ $penerimaan->created_at ?? '—' }}</td>
                         <td class="actions">
                            <a class="detail-button"
                               href="{{ route('penerimaan.show', $penerimaan->idpenerimaan) }}"
                               aria-label="Lihat detail penerimaan nomor {{ $penerimaan->idpenerimaan }}"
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
                    <tr><td colspan="5">Belum ada data penerimaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
