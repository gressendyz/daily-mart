@extends('layouts.app')

@section('title', 'Master Barang')

@section('content')

    <div class="page-heading">
        <h1>Master Barang</h1>

        <a class="button button-primary" href="{{ route('barang.create') }}">
            Tambah Barang
        </a>
    </div>

    @if (session('berhasil'))
        <p role="status">{{ session('berhasil') }}</p>
    @endif

    @error('hapus')
        <p class="purchase-notice purchase-error" role="alert">{{ $message }}</p>
    @enderror

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nama Barang</th>
                    <th scope="col">Jenis</th>
                    <th scope="col">Satuan</th>
                    <th scope="col" class="money">Harga Master</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarBarang as $barang)
                    <tr>
                        <td>{{ $barang->No }}</td>
                        <td>{{ $barang->Barang }}</td>
                        <td>{{ $barang->Jenis ?? 'Belum ditentukan' }}</td>
                        <td>{{ $barang->Satuan ?? '—' }}</td>
                        <td class="money">
                            {{ $barang->harga === null ? '—' : 'Rp' . number_format($barang->harga, 0, ',', '.') }}
                        </td>
                        <td>{{ $barang->Status }}</td>
                        <td>
                            <a class="button" href="{{ route('barang.edit', $barang->No) }}">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('barang.destroy', $barang->No) }}"
                                  style="display: inline-block"
                                  onsubmit="return confirm('Hapus barang ini dari master barang?')">
                                @csrf
                                @method('DELETE')

                                <button class="purchase-delete" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada data barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
