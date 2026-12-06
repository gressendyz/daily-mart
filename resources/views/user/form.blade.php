@extends('layouts.app')

@php
    $sedangEdit = $user !== null;
    $judul = $sedangEdit ? 'Edit User' : 'Tambah User';
    $idRole = (string) old('idrole', $user->idrole ?? '');
@endphp

@section('title', $judul)

@section('content')
    <a class="purchase-back" href="{{ route('user.index') }}">
        <span aria-hidden="true">←</span> Master User
    </a>

    <h1>{{ $judul }}</h1>

    @if ($errors->any())
        <ul class="purchase-notice purchase-error" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST"
          action="{{ $sedangEdit ? route('user.update', $user->iduser) : route('user.store') }}">
        @csrf

        @if ($sedangEdit)
            @method('PATCH')
        @endif

        <p>
            <label for="username">Username</label><br>
            <input type="text" id="username" name="username"
                   maxlength="45" autocomplete="username"
                   value="{{ old('username', $user->username ?? '') }}" required>
        </p>

        <p>
            <label for="idrole">Role</label><br>
            <select id="idrole" name="idrole" required>
                <option value="">Pilih role</option>

                @foreach ($daftarRole as $role)
                    <option value="{{ $role->idrole }}"
                            @selected($idRole === (string) $role->idrole)>
                        {{ $role->nama_role }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="password">{{ $sedangEdit ? 'Password Baru' : 'Password' }}</label><br>
            <input type="password" id="password" name="password"
                   minlength="8" autocomplete="new-password" @required(!$sedangEdit)>
        </p>

        @if ($sedangEdit)
            <p>Kosongkan kedua kolom password untuk tetap memakai password lama.</p>
        @endif

        <p>
            <label for="password_confirmation">Konfirmasi Password</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   autocomplete="new-password" @required(!$sedangEdit)>
        </p>

        <div class="form-actions">
            <button class="button-primary" type="submit">Simpan</button>
            <a class="purchase-back" href="{{ route('user.index') }}">Batal</a>
        </div>
    </form>
@endsection
