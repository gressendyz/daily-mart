@extends('layouts.app')

@section('title', 'Master Vendor')

@section('content')
    <div class="page-heading">
        <h1>Master Vendor</h1>

        <a class="button button-primary" href="{{ route('vendor.create') }}">
            Tambah Vendor
        </a>
    </div>

    @if (session('berhasil'))
        <p class="purchase-notice" role="status">{{ session('berhasil') }}</p>
    @endif

    @error('hapus')
        <p class="purchase-notice purchase-error" role="alert">{{ $message }}</p>
    @enderror

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nama Vendor</th>
                    <th scope="col">Badan Hukum</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarVendor as $vendor)
                    <tr>
                        <td>{{ $vendor->idvendor }}</td>
                        <td>{{ $vendor->nama_vendor }}</td>
                        <td>{{ ['1' => 'PT', '2' => 'CV'][(string) $vendor->badan_hukum] ?? '—' }}</td>
                        <td>{{ ['1' => 'Aktif', '0' => 'Nonaktif'][(string) $vendor->status] ?? '—' }}</td>
                        <td>
                            <div class="form-actions">
                                <a class="button" href="{{ route('vendor.edit', $vendor->idvendor) }}">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('vendor.destroy', $vendor->idvendor) }}"
                                      onsubmit="return confirm('Hapus vendor ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="purchase-delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada data vendor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
