@extends('layouts.app')

@section('title', 'Master User')

@section('content')
    <div class="page-heading">
        <h1>Master User</h1>

        <a class="button button-primary" href="{{ route('user.create') }}">
            Tambah User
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
                    <th scope="col">Username</th>
                    <th scope="col">Role</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarUser as $user)
                    <tr>
                        <td>{{ $user->iduser }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->nama_role ?? '—' }}</td>
                        <td>
                            <div class="form-actions">
                                <a class="button" href="{{ route('user.edit', $user->iduser) }}">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('user.destroy', $user->iduser) }}"
                                      onsubmit="return confirm('Hapus user ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="purchase-delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
