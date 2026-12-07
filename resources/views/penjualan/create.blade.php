@extends('layouts.app')

@section('title', 'Kasir Penjualan')

@section('content')
    <style>
        .pos-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .pos-heading h1 {
        margin: 0;
    }

    .pos-history {
        flex: 0 0 auto;
        white-space: nowrap;
    }
        .pos-layout { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); gap: 24px; align-items: start; }
        .pos-panel { min-width: 0; overflow: hidden; margin: 0; background: #fff; border: 1px solid #cfd8eb; border-radius: 12px; box-shadow: 0 1px 2px #142b5514; }
        .pos-filter, .pos-cart-header, .pos-summary { padding: 16px; }
        .pos-filter, .pos-summary { background: #f5f7fc; }
        .pos-filter { border-bottom: 1px solid #cfd8eb; }
        .pos-filter input { width: 100%; min-width: 0; }
        .pos-products { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(160px, 100%), 1fr)); gap: 14px; padding: 16px; }
        .pos-product { padding: 14px; border: 1px solid #cfd8eb; border-radius: 12px; min-width: 0; }
        .pos-product:not([hidden]) { display: flex; flex-direction: column; }
        .pos-product h2 { font-size: .95rem; margin: 0; overflow-wrap: anywhere; }
        .pos-stock { display: block; margin-top: 3px; color: #475569; }
        .pos-product-bottom { margin-top: auto; padding-top: 12px; }
        .pos-price { display: block; border-top: 1px solid #cfd8eb; padding-block: 8px; font-size: 1.15rem; }
        .pos-product button, .pos-submit { width: 100%; }
        .pos-cart-header, .pos-row, .pos-controls { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .pos-cart-header { border-bottom: 1px solid #cfd8eb; }
        .pos-cart-header h2 { margin: 0; font-size: 1.2rem; }
        .pos-empty, .pos-cart-item { margin: 0; padding: 14px 16px; }
        .pos-cart-item { border-bottom: 1px solid #cfd8eb; }
        .pos-cart-item small { display: block; color: #475569; }
        .pos-controls { justify-content: flex-start; flex-wrap: wrap; margin-top: 8px; }
        .pos-controls button { min-width: 32px; min-height: 32px; padding: 4px 8px; background: #fff; color: #142b55; border: 1px solid #cfd8eb; }
        .pos-controls button:enabled:hover { background: #eff3ff; }
        .pos-controls .pos-remove { margin-left: auto; color: #9f1239; }
        .pos-summary p { margin: 0 0 8px; }
        .pos-summary .pos-total { border-top: 1px solid #cfd8eb; padding-top: 8px; font-size: 1.15rem; }
        .pos-amount { white-space: nowrap; font-variant-numeric: tabular-nums; }
        @media (max-width: 800px) {
            .pos-layout { grid-template-columns: minmax(0, 1fr); }
        }
    </style>

    <div class="page-heading pos-heading">
        <h1>Buat Penjualan</h1>

        <a class="button button-primary pos-history" href="{{ route('penjualan.index') }}">
            Riwayat Penjualan
        </a>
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
            <section class="pos-panel" aria-label="Daftar barang">
                <div class="pos-filter">
                    <input id="cari-barang" type="search" placeholder="Cari nama barang…" aria-label="Cari nama barang">
                </div>
                <p class="pos-empty" id="hasil-kosong" hidden>Barang tidak ditemukan.</p>
                <div class="pos-products">
                    @foreach ($daftarBarang as $barang)
                        <article class="pos-product" data-product-name="{{ $barang->nama }}">
                            <h2>{{ $barang->nama }}</h2>
                            <small class="pos-stock">Stok {{ $barang->stok }}</small>
                            <div class="pos-product-bottom">
                                <strong class="pos-price">Rp{{ number_format($barang->harga_jual, 0, ',', '.') }}</strong>
                                <button type="button" data-add="{{ $barang->idbarang }}"
                                        aria-label="Tambah {{ $barang->nama }}">＋ Tambah</button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <form class="pos-panel" method="POST" action="{{ route('penjualan.store') }}">
                @csrf
                <div class="pos-cart-header">
                    <h2>Keranjang Belanja</h2>
                    <span id="jumlah-item" aria-live="polite">0 item</span>
                </div>
                <p class="pos-empty" id="keranjang-kosong">Belum ada barang di keranjang.</p>
                <div id="isi-keranjang"></div>
                <div class="pos-summary" aria-live="polite">
                    <p class="pos-row"><span>Subtotal</span><strong class="pos-amount" id="subtotal">Rp0</strong></p>
                    <p class="pos-row"><span>Estimasi PPN (11%)</span><span class="pos-amount" id="ppn">Rp0</span></p>
                    <p class="pos-row pos-total"><strong>Estimasi Total</strong><strong class="pos-amount" id="total">Rp0</strong></p>
                    <button class="pos-submit" id="simpan-penjualan" type="submit" disabled>Simpan Penjualan</button>
                </div>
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
                const tombolTambah = document.querySelectorAll('[data-add]');

                for (const baris of Object.values(inputLama ?? {})) {
                    const id = String(baris?.idbarang ?? '');
                    const barang = katalog.get(id);
                    const jumlah = Number(baris?.jumlah);

                    if (barang && Number.isInteger(jumlah) && jumlah > 0) {
                        keranjang.set(id, Math.min(jumlah, Number(barang.stok)));
                    }
                }

                function elemen(tag, className, teks) {
                    const node = document.createElement(tag);
                    node.className = className;
                    if (teks !== undefined) node.textContent = teks;
                    return node;
                }

                function kontrol(teks, label, idKontrol, aksi, className = '') {
                    const tombol = elemen('button', className, teks);
                    tombol.type = 'button';
                    tombol.id = idKontrol;
                    tombol.setAttribute('aria-label', label);
                    tombol.addEventListener('click', aksi);
                    return tombol;
                }

                function aturJumlah(id, jumlah, fokus) {
                    if (jumlah > Number(katalog.get(id).stok)) return;
                    if (jumlah <= 0) {
                        keranjang.delete(id);
                    } else {
                        keranjang.set(id, jumlah);
                    }

                    tampilkanKeranjang();
                    if (fokus) {
                        const kontrolBaru = document.getElementById(fokus + '-' + id);
                        const kurang = document.getElementById('kurang-' + id);
                        const tombolKatalog = [...tombolTambah].find(tombol => tombol.dataset.add === id);
                        (kontrolBaru && !kontrolBaru.disabled ? kontrolBaru : kurang ?? tombolKatalog)?.focus();
                    }
                }

                function tampilkanKeranjang() {
                    isi.replaceChildren();
                    let subtotal = 0;

                    for (const [id, jumlah] of keranjang) {
                        const barang = katalog.get(id);
                        const harga = Number(barang.harga_jual);
                        subtotal += harga * jumlah;

                        const baris = elemen('div', 'pos-cart-item');
                        const ringkasan = elemen('div', 'pos-row');
                        const nama = elemen('div', '');
                        nama.append(elemen('strong', '', barang.nama), elemen('small', '', rupiah(harga) + ' / satuan'));
                        ringkasan.append(nama, elemen('strong', 'pos-amount', rupiah(harga * jumlah)));

                        const kontrolJumlah = elemen('div', 'pos-controls');
                        const kurang = kontrol('−', 'Kurangi ' + barang.nama, 'kurang-' + id,
                            () => aturJumlah(id, jumlah - 1, 'kurang'));
                        const tambah = kontrol('+', 'Tambah ' + barang.nama, 'tambah-' + id,
                            () => aturJumlah(id, jumlah + 1, 'tambah'));
                        tambah.disabled = jumlah >= Number(barang.stok);
                        const hapus = kontrol('Hapus', 'Hapus ' + barang.nama, 'hapus-' + id,
                            () => aturJumlah(id, 0, 'hapus'), 'pos-remove');
                        kontrolJumlah.append(kurang, elemen('span', '', String(jumlah)), tambah, hapus);
                        baris.append(ringkasan, kontrolJumlah);

                        for (const [kolom, nilai] of Object.entries({ idbarang: id, jumlah })) {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'barang[' + id + '][' + kolom + ']';
                            input.value = nilai;
                            baris.append(input);
                        }
                        isi.append(baris);
                    }

                    for (const tombol of tombolTambah) {
                        const id = tombol.dataset.add;
                        tombol.disabled = (keranjang.get(id) ?? 0) >= Number(katalog.get(id).stok);
                    }

                    const ppn = Math.round(subtotal * 11 / 100);
                    document.getElementById('subtotal').textContent = rupiah(subtotal);
                    document.getElementById('ppn').textContent = rupiah(ppn);
                    document.getElementById('total').textContent = rupiah(subtotal + ppn);
                    document.getElementById('jumlah-item').textContent = keranjang.size + ' item';
                    document.getElementById('keranjang-kosong').hidden = keranjang.size > 0;
                    document.getElementById('simpan-penjualan').disabled = keranjang.size === 0;
                }

                for (const tombol of tombolTambah) {
                    tombol.addEventListener('click', () => {
                        const id = tombol.dataset.add;
                        aturJumlah(id, (keranjang.get(id) ?? 0) + 1);
                    });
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
