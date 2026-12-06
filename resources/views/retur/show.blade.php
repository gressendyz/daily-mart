@extends('layouts.app')

@section('title', 'Detail Retur')

@section('content')
    <div class="page-heading">
        <h1>{{ sprintf('RETUR-%06d', $retur->idretur) }}</h1>
        <a class="button" href="{{ route('retur.index') }}">Kembali ke Riwayat Retur</a>
    </div>

    @if (session('berhasil'))
        <p role="status">{{ session('berhasil') }}</p>
    @endif

    <p>
        <strong>Penerimaan Asal</strong>
        @if ($retur->idpenerimaan !== null)
            <a href="{{ route('penerimaan.show', $retur->idpenerimaan) }}">
                {{ sprintf('PENERIMAAN-%06d', $retur->idpenerimaan) }}
            </a>
        @else
            —
        @endif
    </p>

    <p><strong>Vendor</strong> {{ $retur->nama_vendor ?? '—' }}</p>
    <p><strong>Tanggal Retur</strong> {{ $retur->created_at ?? '—' }}</p>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">Barang</th>
                    <th scope="col">Jumlah Retur</th>
                    <th scope="col">Alasan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($detail as $barang)
                    <tr>
                        <td>{{ $barang->nama_barang ?? '—' }}</td>
                        <td>{{ $barang->jumlah }}</td>
                        <td>{{ $barang->alasan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Belum ada detail barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
