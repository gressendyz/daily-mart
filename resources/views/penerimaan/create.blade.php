@extends('layouts.app')

@section('title', 'Buat Penerimaan')

@section('content')
    <h1>Buat Penerimaan</h1>

    @if ($errors->any())
        <ul class="purchase-notice purchase-error" role="alert">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    @endif

    <form method="GET" action="{{ route('penerimaan.create') }}">
        <label for="idpengadaan">Pengadaan</label>
        <select id="idpengadaan" name="idpengadaan" required>
            <option value="">Pilih pengadaan</option>
            @foreach ($daftarPengadaan as $pengadaan)
                <option value="{{ $pengadaan->idpengadaan }}"
                        @selected((int) $pengadaan->idpengadaan === $idPengadaan)>
                    {{ sprintf('PGD-%06d', $pengadaan->idpengadaan) }} — {{ $pengadaan->nama_vendor }}
                </option>
            @endforeach
        </select>
        <button type="submit">Tampilkan Barang</button>
    </form>

    @if ($daftarPengadaan === [])
        <p>Tidak ada pengadaan dengan sisa barang yang bisa diterima.</p>
    @endif

    @if ($detail !== [])
        @php
            $inputLama = collect(old('barang', []))->keyBy('idbarang');
        @endphp

        <form method="POST" action="{{ route('penerimaan.store') }}">
            @csrf
            <input type="hidden" name="idpengadaan" value="{{ $idPengadaan }}">

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Barang</th>
                            <th scope="col">Dipesan</th>
                            <th scope="col">Sudah Diterima</th>
                            <th scope="col">Sisa</th>
                            <th scope="col">Jumlah Diterima</th>
                            <th scope="col">Harga Aktual per Satuan (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($detail as $barang)
                            @php
                                $lama = $inputLama->get($barang->idbarang, []);
                            @endphp
                            <tr>
                                <th scope="row">{{ $barang->nama }}</th>
                                <td>{{ $barang->jumlah_dipesan }}</td>
                                <td>{{ $barang->sudah_diterima }}</td>
                                <td>{{ $barang->sisa }}</td>
                                @if ($barang->sisa > 0)
                                    <td>
                                        <input type="hidden"
                                               name="barang[{{ $loop->index }}][idbarang]"
                                               value="{{ $barang->idbarang }}">
                                        <input type="number"
                                               name="barang[{{ $loop->index }}][jumlah_terima]"
                                               aria-label="Jumlah diterima {{ $barang->nama }}"
                                               min="0" max="{{ $barang->sisa }}" step="1"
                                               value="{{ $lama['jumlah_terima'] ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="number"
                                               name="barang[{{ $loop->index }}][harga_satuan_terima]"
                                               aria-label="Harga aktual {{ $barang->nama }}"
                                               min="1" max="2147483647" step="1"
                                               value="{{ array_key_exists('harga_satuan_terima', $lama)
                                                    ? $lama['harga_satuan_terima']
                                                    : ((int) $barang->harga_master > 0 ? $barang->harga_master : '') }}">
                                    </td>
                                @else
                                    <td colspan="2">Sudah lengkap</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if (collect($detail)->contains(fn ($barang) => $barang->sisa > 0))
                <button type="submit">Simpan Penerimaan</button>
            @endif

            <a class="button" href="{{ route('penerimaan.index') }}">Batal</a>
        </form>
    @elseif ($idPengadaan > 0)
        <p>Barang untuk pengadaan tersebut tidak ditemukan.</p>
    @else
        <p><a class="button" href="{{ route('penerimaan.index') }}">Kembali</a></p>
    @endif
@endsection
