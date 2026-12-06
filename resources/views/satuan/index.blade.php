@extends('layouts.app')

@section('title', 'Master Satuan')

@section('content')
    <div class="page-heading">
        <h1>Master Satuan</h1>

        <a class="button button-primary" href="{{ route('satuan.create') }}">
            Tambah Satuan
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
                    <th scope="col">Satuan</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($satuan as $item)
                    <tr>
                        <td>{{ $item->No }}</td>
                        <td>{{ $item->Satuan }}</td>
                        <td>{{ $item->Status }}</td>
                        <td>
                            <div class="form-actions">
                                <a class="button" href="{{ route('satuan.edit', $item->No) }}">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('satuan.destroy', $item->No) }}"
                                      onsubmit="return confirm('Hapus satuan ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="purchase-delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data satuan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
