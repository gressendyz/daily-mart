@extends('layouts.app')

@section('title', 'Buat Pengadaan')

@section('content')
    <a class="purchase-back" href="{{ route('pengadaan.index') }}">
        <span aria-hidden="true">←</span> Daftar Pengadaan
    </a>

    <h1>Buat Pengadaan</h1>

    @if (session('berhasil'))
        <p class="purchase-notice" role="status">{{ session('berhasil') }}</p>
    @endif

    @if ($errors->any())
        <ul class="purchase-notice purchase-error" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="GET" action="{{ route('pengadaan.create') }}">
        <div class="form-actions">
            <label for="idvendor">Vendor</label>

            <select id="idvendor" name="idvendor" required>
                <option value="">Pilih vendor</option>

                @foreach ($vendors as $vendor)
                    <option value="{{ $vendor->idvendor }}"
                        @selected($idVendor === (int) $vendor->idvendor)>
                        {{ $vendor->nama_vendor }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Tampilkan Barang</button>
        </div>
    </form>

    @if ($idVendor > 0 && count($barangs) > 0)
        <h2>Barang yang Dipesan</h2>

        <form method="POST" action="{{ route('pengadaan.store') }}">
            @csrf

            <input type="hidden" name="idvendor" value="{{ $idVendor }}">

            @php
                $barisBarang = (array) old('barang', []);

                if ($barisBarang === []) {
                    $barisBarang = [['idbarang' => '', 'jumlah' => 1]];
                }
            @endphp

            <div id="daftar-barang">
                @foreach ($barisBarang as $baris)
                    <fieldset class="item-row">
                        <label>
                            Barang
                            <select name="barang[{{ $loop->index }}][idbarang]" required>
                                <option value="">Pilih barang</option>

                                @foreach ($barangs as $barang)
                                    <option value="{{ $barang->idbarang }}"
                                        @selected((int) ($baris['idbarang'] ?? 0) === (int) $barang->idbarang)>
                                        {{ $barang->nama }}
                                        (Rp{{ number_format($barang->harga, 0, ',', '.') }}/{{ $barang->nama_satuan }})
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label>
                            Jumlah
                            <input type="number"
                                   name="barang[{{ $loop->index }}][jumlah]"
                                   min="1" max="2147483647" step="1"
                                   value="{{ $baris['jumlah'] ?? 1 }}"
                                   required>
                        </label>
                    </fieldset>
                @endforeach
            </div>

            <div class="form-actions">
                <button type="button" id="tambah-barang">+ Tambah Barang</button>
                <button type="button" id="hapus-baris">Hapus Baris Terakhir</button>
                <button type="submit" class="button-primary">Simpan Pengadaan</button>
            </div>
        </form>

        <script>
            const daftarBarang = document.getElementById('daftar-barang');
            const tambahBarang = document.getElementById('tambah-barang');
            const hapusBaris = document.getElementById('hapus-baris');

            hapusBaris.disabled = daftarBarang.children.length === 1;

            tambahBarang.addEventListener('click', () => {
                const indeks = daftarBarang.children.length;
                const baris = daftarBarang.firstElementChild.cloneNode(true);
                const pilihan = baris.querySelector('select');
                const jumlah = baris.querySelector('input');

                pilihan.name = `barang[${indeks}][idbarang]`;
                pilihan.value = '';
                jumlah.name = `barang[${indeks}][jumlah]`;
                jumlah.value = '1';

                daftarBarang.appendChild(baris);
                hapusBaris.disabled = false;
                pilihan.focus();
            });

            hapusBaris.addEventListener('click', () => {
                if (daftarBarang.children.length > 1) {
                    daftarBarang.lastElementChild.remove();
                }

                hapusBaris.disabled = daftarBarang.children.length === 1;

                if (hapusBaris.disabled) {
                    tambahBarang.focus();
                }
            });
        </script>
    @elseif ($idVendor > 0)
        <p>Vendor tidak aktif atau belum ada barang aktif yang tersedia.</p>
    @endif
@endsection
