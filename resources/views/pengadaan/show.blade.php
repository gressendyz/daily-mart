@extends('layouts.app')

@section('title', 'Detail Pengadaan')

@section('content')
    <div class="purchase-detail">
        <a class="purchase-back" href="{{ route('pengadaan.index') }}">
            <span aria-hidden="true">←</span> Daftar Pengadaan
        </a>

        <h1>Detail Pengadaan {{ sprintf('PGD-%06d', $pengadaan->idpengadaan) }}</h1>

        <dl class="purchase-meta">
            <div>
                <dt>Vendor</dt>
                <dd>{{ $pengadaan->nama_vendor }}</dd>
            </div>
            <div>
                <dt>Tanggal</dt>
                <dd>{{ $pengadaan->tanggal_pengadaan }}</dd>
            </div>
        </dl>

        @if (session('berhasil'))
            <p class="purchase-notice" role="status">{{ session('berhasil') }}</p>
        @endif

        @error('jumlah')
            <p class="purchase-notice purchase-error" role="alert">{{ $message }}</p>
        @enderror

        @error('hapus')
            <p class="purchase-notice purchase-error" role="alert">{{ $message }}</p>
        @enderror

        <div class="purchase-table">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Barang</th>
                        <th scope="col" class="purchase-money">Harga Satuan</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col" class="purchase-money">Subtotal</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($detail as $barang)
                        <tr>
                            <td>{{ $barang->nama_barang }}</td>
                            <td class="purchase-money">
                                Rp{{ number_format($barang->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ((int) $barang->sudah_diterima === 1)
                                    {{ $barang->jumlah }}
                                @else
                                    <form class="purchase-qty" method="POST"
                                      action="{{ route('pengadaan.detail.update', [
                                          $pengadaan->idpengadaan,
                                          $barang->iddetail_pengadaan,
                                      ]) }}">
                                    @csrf
                                    @method('PATCH')

                                    <input type="number" name="jumlah"
                                           value="{{ $barang->jumlah }}"
                                           min="1" step="1" required
                                           aria-label="Jumlah {{ $barang->nama_barang }}">

                                    <button type="submit"
                                            aria-label="Simpan jumlah {{ $barang->nama_barang }}">
                                        Simpan
                                    </button>
                                </form>
                                @endif

                            </td>
                            <td class="purchase-money">
                                Rp{{ number_format($barang->sub_total, 0, ',', '.') }}
                            </td>
                            <td>
                            @if ((int) $barang->sudah_diterima === 1)
                                <span>Sudah diterima</span>
                            @else
                                    <form method="POST"
                                      action="{{ route('pengadaan.detail.destroy', [
                                          $pengadaan->idpengadaan,
                                          $barang->iddetail_pengadaan,
                                      ]) }}"
                                      onsubmit="return confirm('Hapus barang ini? Jika ini barang terakhir, nomor pengadaan juga akan dihapus.')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="purchase-delete" type="submit"
                                            aria-label="Hapus {{ $barang->nama_barang }}">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada barang pada pengadaan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <dl class="purchase-summary">
            <div>
                <dt>Subtotal</dt>
                <dd>Rp{{ number_format($pengadaan->subtotal_nilai, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt>PPN</dt>
                <dd>Rp{{ number_format($pengadaan->ppn, 0, ',', '.') }}</dd>
            </div>
            <div class="purchase-total">
                <dt>Total</dt>
                <dd>Rp{{ number_format($pengadaan->total_nilai, 0, ',', '.') }}</dd>
            </div>
        </dl>
    </div>
@endsection
