@extends('layouts.app')

@section('title', 'Detail Retur')

@section('content')
    <p><a href="{{ route('retur.index') }}">← Daftar Retur</a></p>
    <div class="page-heading">
        <h1>Detail Retur {{ sprintf('RTR-%06d', $retur->idretur) }}</h1>
    </div>

    @if (session('berhasil'))
        <p role="status">{{ session('berhasil') }}</p>
    @endif

    <div class="panel">
        <dl style="display: flex; flex-wrap: wrap; gap: 24px; margin: 0 0 20px">
            <div>
                <dt>Penerimaan Asal</dt>
                <dd style="margin: 0">
                    @if ($retur->idpenerimaan !== null)
                        <a href="{{ route('penerimaan.show', $retur->idpenerimaan) }}">
                            {{ sprintf('PNR-%06d', $retur->idpenerimaan) }}
                        </a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div>
                <dt>Vendor</dt>
                <dd style="margin: 0">{{ $retur->nama_vendor ?? '—' }}</dd>
            </div>
            <div>
                <dt>Tanggal Retur</dt>
                <dd style="margin: 0">{{ $retur->created_at ?? '—' }}</dd>
            </div>
        </dl>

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
                        <tr><td colspan="3">Belum ada detail barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
