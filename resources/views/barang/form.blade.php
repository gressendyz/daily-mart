@extends('layouts.app')

@section('title', $barang ? 'Edit Barang' : 'Tambah Barang')

@section('content')
    <h1>{{ $barang ? 'Edit Barang' : 'Tambah Barang' }}</h1>

    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST"
          action="{{ $barang ? route('barang.update', $barang->idbarang) : route('barang.store') }}">
        @csrf

        @if ($barang)
            @method('PATCH')
        @endif

        <p>
            <label for="nama">Nama Barang</label><br>
            <input id="nama" name="nama" type="text" maxlength="45"
                   value="{{ old('nama', $barang?->nama) }}" required>
        </p>

        <p>
            <label for="idvendor">Vendor</label><br>
            <select id="idvendor" name="idvendor" required>
                <option value="">Pilih vendor</option>

                @foreach ($daftarVendor as $vendor)
                    <option value="{{ $vendor->idvendor }}"
                            data-punya-barang="{{ (int) $vendor->punya_barang }}"
                            @selected((string) old('idvendor', $barang?->idvendor) === (string) $vendor->idvendor)>
                        {{ $vendor->nama_vendor }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="jenis">Jenis Barang</label><br>
            <select id="jenis" name="jenis" aria-describedby="pesan-jenis" required>
                <option value="">Pilih jenis</option>

                @foreach ($jenisBarang as $kode => $label)
                    <option value="{{ $kode }}" @selected(old('jenis', $barang?->jenis) === $kode)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <small id="pesan-jenis" aria-live="polite"></small>
        </p>

        <p>
            <label for="idsatuan">Satuan</label><br>
            <select id="idsatuan" name="idsatuan" required>
                <option value="">Pilih satuan</option>
                @foreach ($daftarSatuan as $satuan)
                    <option value="{{ $satuan->idsatuan }}"
                            @selected((string) old('idsatuan', $barang?->idsatuan) === (string) $satuan->idsatuan)>
                        {{ $satuan->nama_satuan }}
                    </option>
                @endforeach
            </select>
        </p>

        @if ($barang)
            <p>
                Harga Master<br>
                {{ $barang->harga === null ? '—' : 'Rp' . number_format($barang->harga, 0, ',', '.') }}
            </p>
        @else
            <p>
                <label for="harga">Harga Master Awal</label><br>
                <input id="harga" name="harga" type="number" min="0" step="1"
                       max="2147483647" value="{{ old('harga') }}" required>
            </p>
        @endif

        <p>
            <label for="status">Status</label><br>
            <select id="status" name="status" required>
                <option value="">Pilih status</option>
                <option value="1" @selected((string) old('status', $barang ? $barang->status : 1) === '1')>
                    Aktif
                </option>
                <option value="0" @selected((string) old('status', $barang?->status) === '0')>
                    Tidak Aktif
                </option>
            </select>
        </p>

        <div class="barang-form-actions">
        <button type="submit">
            {{ $barang ? 'Simpan Perubahan' : 'Simpan Barang' }}
        </button>

        <a class="button barang-form-cancel" href="{{ route('barang.index') }}">
            Batal
        </a>
</div>
    </form>

    @if ($barang === null)
    <script>
        const vendor = document.getElementById('idvendor');
        const jenis = document.getElementById('jenis');
        const pesan = document.getElementById('pesan-jenis');

        const jenisPerVendor = {{ Illuminate\Support\Js::from($jenisPerVendor) }};
        const semuaJenis = {{ Illuminate\Support\Js::from($jenisBarang) }};

        function isiPilihanJenis() {
            const pilihanLama = jenis.value;
            const idVendor = vendor.value;
            const punyaBarang = vendor.selectedOptions[0]?.dataset.punyaBarang === '1';
            const kodeJenis = punyaBarang
                ? (jenisPerVendor[idVendor] ?? [])
                : Object.keys(semuaJenis);

            jenis.replaceChildren(new Option('Pilih jenis', ''));
            jenis.disabled = !idVendor || kodeJenis.length === 0;

            if (!idVendor) {
                pesan.textContent = 'Pilih vendor terlebih dahulu.';
                return;
            }

            for (const kode of kodeJenis) {
                jenis.add(new Option(semuaJenis[kode], kode));
            }

            if (kodeJenis.includes(pilihanLama)) {
                jenis.value = pilihanLama;
            }

            pesan.textContent = !punyaBarang
                ? 'Katalog vendor masih kosong. Pilih jenis untuk barang pertama.'
                : kodeJenis.length === 0
                    ? 'Katalog vendor belum memiliki kode jenis yang valid.'
                    : '';
        }

        vendor.addEventListener('change', isiPilihanJenis);
        isiPilihanJenis();
    </script>
@endif
@endsection

