@extends('layouts.app')

@section('title', 'Daftar Penerimaan')

@section('content')
    <h1>Daftar Penerimaan</h1>

    <a class="button button-primary" href="{{ route('penerimaan.create') }}">
        Buat Penerimaan
    </a>

    @if (session('berhasil'))
        <p role="status">{{ session('berhasil') }}</p>
    @endif

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">No. Penerimaan</th>
                    <th scope="col">No. Pengadaan</th>
                    <th scope="col">Vendor</th>
                    <th scope="col">Tanggal Penerimaan</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPenerimaan as $penerimaan)
                    <tr>
                        <td>#{{ $penerimaan->idpenerimaan }}</td>
                        <td>
                            @if ($penerimaan->idpengadaan !== null)
                                #{{ $penerimaan->idpengadaan }}
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $penerimaan->nama_vendor ?? '—' }}</td>
                        <td>{{ $penerimaan->created_at ?? '—' }}</td>
                        <td>
                            <a class="button"
                               href="{{ route('penerimaan.show', $penerimaan->idpenerimaan) }}">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada data penerimaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
