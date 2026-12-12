@extends('layouts.app')

@section('title', 'Buat Retur')

@section('content')
    <p><a href="{{ route('penerimaan.show', $penerimaan->idpenerimaan) }}">← Detail Penerimaan</a></p>
    <div class="page-heading">
        <h1>Buat Retur dari {{ sprintf('PNR-%06d', $penerimaan->idpenerimaan) }}</h1>
    </div>

    <div class="panel" style="max-width: 640px">
        @if ($errors->any())
            <ul class="purchase-notice purchase-error" role="alert">
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        @endif

        @if ($daftarBarang === [])
            <p>Tidak ada barang yang masih bisa diretur dari penerimaan ini.</p>
        @else
            <form method="POST" action="{{ route('retur.store', ['id' => $penerimaan->idpenerimaan]) }}">
                @csrf

                <p>
                    <label for="iddetail_penerimaan">Barang</label><br>
                    <select id="iddetail_penerimaan" name="iddetail_penerimaan" required>
                        <option value="">Pilih barang</option>
                        @foreach ($daftarBarang as $barang)
                            <option value="{{ $barang->iddetail_penerimaan }}"
                                @selected((string) old('iddetail_penerimaan') === (string) $barang->iddetail_penerimaan)>
                                {{ $barang->nama }} — maksimal {{ $barang->batas_retur }} unit
                            </option>
                        @endforeach
                    </select>
                </p>

                <p>
                    <label for="jumlah">Jumlah Retur</label><br>
                    <input id="jumlah" name="jumlah" type="number" min="1" step="1"
                           value="{{ old('jumlah') }}" required>
                </p>

                <p>
                    <label for="alasan">Alasan</label><br>
                    <textarea id="alasan" name="alasan" rows="3" maxlength="200" required>{{ old('alasan') }}</textarea>
                </p>

                <button class="button button-primary" type="submit">Konfirmasi Retur</button>
            </form>
        @endif
    </div>
@endsection
