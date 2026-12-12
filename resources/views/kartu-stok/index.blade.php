@extends('layouts.app')

@section('title', 'Kartu Stok')

@section('content')
    @php
        $jenis = [
            'M' => ['label' => 'Stok Masuk', 'prefix' => 'PENERIMAAN', 'warna' => 'masuk'],
            'K' => ['label' => 'Stok Keluar', 'prefix' => 'PENJUALAN', 'warna' => 'keluar'],
            'R' => ['label' => 'Retur ke Vendor', 'prefix' => 'RETUR', 'warna' => 'retur'],
        ];
    @endphp

    <style>
        .stok-heading { margin-bottom: 24px; }
        .stok-heading h1 { margin: 0; }
        .stok-heading p { margin: 4px 0 0; color: var(--muted); }
        .stok-filter,
        .stok-tabel {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 1px 2px rgb(20 43 85 / 8%);
        }
        .stok-filter {
            display: flex;
            align-items: end;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px;
            margin-bottom: 24px;
        }
        .stok-filter label { display: block; margin-bottom: 4px; }
        .stok-filter select { width: 100%; min-width: 0; }
        .stok-filter-barang { flex: 1 1 240px; }
        .stok-filter-jenis { flex: 0 1 200px; }
        .stok-filter-aksi { display: flex; flex-wrap: wrap; gap: 8px; }
        .stok-tabel { overflow-x: auto; }
        .stok-tabel table { width: 100%; border-collapse: collapse; }
        .stok-tabel :is(th, td) { padding: 14px 16px; border-bottom: 1px solid var(--border); text-align: left; }
        .stok-tabel thead th { background: var(--table-header); color: var(--muted); }
        .stok-tabel .stok-angka { text-align: right; font-variant-numeric: tabular-nums; }
        .stok-tabel .stok-nomor { white-space: nowrap; font: inherit; }
        .stok-label { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: .85em; white-space: nowrap; }
        .stok-label-masuk { background: #dcfce7; color: #166534; }
        .stok-label-keluar { background: #fee2e2; color: #991b1b; }
        .stok-label-retur { background: var(--warning-bg); color: var(--warning-text); }
        .stok-label-lain { background: #f1f5f9; color: var(--muted); }
    </style>

    <div class="stok-heading">
        <h1>Kartu Stok</h1>
        <p>Riwayat stok masuk, stok keluar, dan retur ke vendor.</p>
    </div>

    @if ($errors->any())
        <ul class="purchase-notice purchase-error" role="alert">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    @endif

    <form class="stok-filter" method="GET" action="{{ route('kartu-stok.index') }}">
        <div class="stok-filter-barang">
            <label for="filter-barang">Barang</label>
            <select id="filter-barang" name="barang">
                <option value="">Semua Barang</option>
                @foreach ($daftarBarang as $barang)
                    <option value="{{ $barang->idbarang }}" @selected((string) $idBarang === (string) $barang->idbarang)>
                        {{ $barang->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="stok-filter-jenis">
            <label for="filter-mutasi">Jenis Mutasi</label>
            <select id="filter-mutasi" name="mutasi">
                <option value="">Semua Jenis Mutasi</option>
                @foreach ($jenis as $kode => $info)
                    <option value="{{ $kode }}" @selected($jenisMutasi === $kode)>{{ $info['label'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="stok-filter-aksi">
            <button class="button button-primary" type="submit">Terapkan</button>
            <a class="detail-button" href="{{ route('kartu-stok.index') }}">Reset Filter</a>
        </div>
    </form>

    <div class="stok-tabel">
        <table>
            <thead>
                <tr>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Barang</th>
                    <th scope="col">Referensi Transaksi</th>
                    <th scope="col">Jenis Mutasi</th>
                    <th scope="col" class="stok-angka">Masuk</th>
                    <th scope="col" class="stok-angka">Keluar</th>
                    <th scope="col" class="stok-angka">Saldo</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mutasiStok as $mutasi)
                    @php
                        $info = $jenis[$mutasi->jenis_transaksi] ?? null;
                        $referensi = $mutasi->idtransaksi;
                        if ($referensi !== null) {
                            $referensi = $info
                                ? sprintf('%s-%06d', $info['prefix'], $referensi)
                                : (string) $referensi;
                        }
                    @endphp
                    <tr>
                        <td>{{ $mutasi->created_at ?? '—' }}</td>
                        <td>{{ $mutasi->nama_barang ?? '—' }}</td>
                        <td class="stok-nomor">{{ $referensi ?? '—' }}</td>
                        <td>
                            <span class="stok-label stok-label-{{ $info['warna'] ?? 'lain' }}">
                                {{ $info['label'] ?? $mutasi->jenis_transaksi ?? '—' }}
                            </span>
                        </td>
                        <td class="stok-angka">{{ (int) $mutasi->masuk === 0 ? '—' : $mutasi->masuk }}</td>
                        <td class="stok-angka">{{ (int) $mutasi->keluar === 0 ? '—' : $mutasi->keluar }}</td>
                        <td class="stok-angka">{{ $mutasi->stock ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">{{ $idBarang !== null || $jenisMutasi !== null ? 'Tidak ada mutasi yang cocok dengan filter.' : 'Belum ada mutasi stok.' }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
