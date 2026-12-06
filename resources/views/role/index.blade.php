@extends('layouts.app')

@section('title', 'Master Role')

@section('content')
    <div class="page-heading">
        <h1>Master Role</h1>

        <a class="button button-primary" href="{{ route('role.create') }}">
            Tambah Role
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
                    <th scope="col">Nama Role</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarRole as $role)
                    <tr>
                        <td>{{ $role->idrole }}</td>
                        <td>{{ $role->nama_role }}</td>
                        <td>
                            <div class="form-actions">
                                <a class="button" href="{{ route('role.edit', $role->idrole) }}">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('role.destroy', $role->idrole) }}"
                                      onsubmit="return confirm('Hapus role ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="purchase-delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Belum ada data role.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
