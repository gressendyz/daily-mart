@extends('layouts.app')

@section('title', 'Kasir Penjualan')

@section('content')
    <style>
        .pos-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(300px, .8fr);
            gap: 20px;
            align-items: start;
        }

        .pos-panel {
            min-width: 0;
            padding: 16px;
            border: 1px solid #bedcf5;
            border-radius: 12px;
        }

        .pos-panel h2 { margin: 0 0 12px; font-size: 1.125rem; }
        .pos-search { width: 100%; }
        .pos-product, .pos-cart-item {
            padding: 12px 0;
            border-bottom: 1px solid #e1eaf4;
        }

        .pos-product:not([hidden]), .pos-line, .pos-quantity {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .pos-product small { display: block; color: #545a70; }
        .pos-quantity { justify-content: flex-start; margin-top: 8px; }
        .pos-submit { width: 100%; }

        @media (max-width: 800px) {
            .pos-layout { grid-template-columns: 1fr; }
        }
    </style>

    <div class="page-heading">
        <h1>Kasir Penjualan</h1>
        <a class="button" href="{{ route('penjualan.index') }}">Riwayat Penjualan</a>
    </div>

    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    @endif

    @if (!$marginValid)
        <p role="alert">Aktifkan tepat satu margin yang valid di Margin Penjualan.</p>
    @elseif ($daftarBarang === [])
        <p>Belum ada barang aktif dengan stok tersedia.</p>
    @else
        <div class="pos-layout">
            <section class="pos-panel" aria-labelledby="judul-produk">
                <h2 id="judul-produk">Barang</h2>
                <input id="cari-barang" class="pos-search" type="search"
                       placeholder="Cari nama barang…" aria-label="Cari nama barang">

                <p id="hasil-kosong" hidden>Barang tidak ditemukan.</p>

                @foreach ($daftarBarang as $barang)
                    <div class="pos-product" data-product-name="{{ $barang->nama }}">
                        <div>
                            <strong>{{ $barang->nama }}</strong>
                            <small>
                                Rp{{ number_format($barang->harga_jual, 0, ',', '.') }}
                                · Stok {{ $barang->stok }}
                            </small>
                        </div>

                        <button type="button" data-add="{{ $barang->idbarang }}"
                                aria-label="Tambah {{ $barang->nama }}">
                            Tambah
                        </button>
                    </div>
                @endforeach
            </section>

            <form class="pos-panel" method="POST" action="{{ route('penjualan.store') }}">
                @csrf
                <h2>Keranjang</h2>
                <p id="keranjang-kosong">Belum ada barang di keranjang.</p>
                <div id="isi-keranjang"></div>

                <p class="pos-line">
                    <span>Subtotal sebelum PPN</span>
                    <strong id="subtotal" aria-live="polite">Rp0</strong>
                </p>

                <button class="pos-submit" id="simpan-penjualan" type="submit" disabled>
                    Simpan Penjualan
                </button>
            </form>
        </div>

        <script>
            (() => {
                const produk = {{ \Illuminate\Support\Js::from($daftarBarang) }};
                const inputLama = {{ \Illuminate\Support\Js::from(old('barang', [])) }};
                const katalog = new Map(produk.map(barang => [String(barang.idbarang), barang]));
                const keranjang = new Map();
                const format = new Intl.NumberFormat('id-ID');
                const rupiah = nilai => 'Rp' + format.format(nilai);

                const isi = document.getElementById('isi-keranjang');
                const kosong = document.getElementById('keranjang-kosong');
                const subtotal = document.getElementById('subtotal');
                const simpan = document.getElementById('simpan-penjualan');
                const tombolTambah = document.querySelectorAll('[data-add]');

                for (const baris of Object.values(inputLama ?? {})) {
                    const id = String(baris?.idbarang ?? '');
                    const barang = katalog.get(id);
                    const jumlah = Number(baris?.jumlah);

                    if (barang && Number.isInteger(jumlah) && jumlah > 0) {
                        keranjang.set(id, Math.min(jumlah, Number(barang.stok)));
                    }
                }

                function kontrol(teks, label, aksi) {
                    const tombol = document.createElement('button');
                    tombol.type = 'button';
                    tombol.textContent = teks;
                    tombol.setAttribute('aria-label', label);
                    tombol.addEventListener('click', aksi);
                    return tombol;
                }

                function ubahJumlah(id, perubahan, fokus) {
                    const jumlah = (keranjang.get(id) ?? 0) + perubahan;
                    const stok = Number(katalog.get(id).stok);

                    if (jumlah > stok) return;

                    if (jumlah <= 0) {
                        keranjang.delete(id);
                    } else {
                        keranjang.set(id, jumlah);
                    }

                    tampilkanKeranjang();

                    if (fokus) {
                        (document.getElementById(`${fokus}-${id}`)
                            ?? document.querySelector(`[data-add="${id}"]`))?.focus();
                    }
                }

                function tampilkanKeranjang() {
                    isi.replaceChildren();
                    let total = 0;

                    for (const [id, jumlah] of keranjang) {
                        const barang = katalog.get(id);
                        const harga = Number(barang.harga_jual);
                        total += harga * jumlah;

                        const baris = document.createElement('div');
                        baris.className = 'pos-cart-item';

                        const ringkasan = document.createElement('div');
                        ringkasan.className = 'pos-line';

                        const nama = document.createElement('strong');
                        nama.textContent = barang.nama;
                        const nilai = document.createElement('span');
                        nilai.textContent = rupiah(harga * jumlah);
                        ringkasan.append(nama, nilai);

                        const kuantitas = document.createElement('div');
                        kuantitas.className = 'pos-quantity';
                        const kurang = kontrol('−', `Kurangi ${barang.nama}`,
                            () => ubahJumlah(id, -1, 'kurang'));
                        kurang.id = `kurang-${id}`;

                        const angka = document.createElement('span');
                        angka.textContent = `${jumlah} × ${rupiah(harga)}`;

                        const tambah = kontrol('+', `Tambah ${barang.nama}`,
                            () => ubahJumlah(id, 1, 'tambah'));
                        tambah.id = `tambah-${id}`;
                        tambah.disabled = jumlah >= Number(barang.stok);
                        kuantitas.append(kurang, angka, tambah);
                        baris.append(ringkasan, kuantitas);

                        for (const [kolom, nilaiInput] of Object.entries({ idbarang: id, jumlah })) {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = `barang[${id}][${kolom}]`;
                            input.value = nilaiInput;
                            baris.append(input);
                        }

                        isi.append(baris);
                    }

                    for (const tombol of tombolTambah) {
                        const id = tombol.dataset.add;
                        tombol.disabled = (keranjang.get(id) ?? 0) >= Number(katalog.get(id).stok);
                    }

                    kosong.hidden = keranjang.size > 0;
                    simpan.disabled = keranjang.size === 0;
                    subtotal.textContent = rupiah(total);
                }

                for (const tombol of tombolTambah) {
                    tombol.addEventListener('click', () => ubahJumlah(tombol.dataset.add, 1));
                }

                document.getElementById('cari-barang').addEventListener('input', event => {
                    const kata = event.target.value.trim().toLowerCase();
                    let adaHasil = false;

                    for (const baris of document.querySelectorAll('[data-product-name]')) {
                        baris.hidden = !baris.dataset.productName.toLowerCase().includes(kata);
                        adaHasil ||= !baris.hidden;
                    }

                    document.getElementById('hasil-kosong').hidden = adaHasil;
                });

                tampilkanKeranjang();
            })();
        </script>
    @endif
@endsection
