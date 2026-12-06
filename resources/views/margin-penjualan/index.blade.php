@extends('layouts.app')

@section('title', 'Master Margin Penjualan')

@section('content')
    <div class="page-heading">
        <h1>Master Margin Penjualan</h1>

        <a class="button button-primary" href="{{ route('margin-penjualan.create') }}">
            Tambah Margin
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
                    <th scope="col">Persentase</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarMargin as $margin)
                    <tr>
                        <td>{{ $margin->idmargin_penjualan }}</td>
                        <td>
                            {{ $margin->persen === null
                                ? '—'
                                : number_format((float) $margin->persen, 2, ',', '.') . '%' }}
                        </td>
                        <td>
                            {{ ['1' => 'Aktif', '0' => 'Nonaktif'][(string) $margin->status] ?? '—' }}
                        </td>
                        <td>
                            <div class="form-actions">
                                <a class="button"
                                   href="{{ route('margin-penjualan.edit', $margin->idmargin_penjualan) }}">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('margin-penjualan.destroy', $margin->idmargin_penjualan) }}"
                                      onsubmit="return confirm('Hapus margin ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="purchase-delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data margin penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
