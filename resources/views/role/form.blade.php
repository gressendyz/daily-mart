@extends('layouts.app')

@php
    $sedangEdit = $role !== null;
    $judul = $sedangEdit ? 'Edit Role' : 'Tambah Role';
@endphp

@section('title', $judul)

@section('content')
    <a class="purchase-back" href="{{ route('role.index') }}">
        <span aria-hidden="true">←</span> Master Role
    </a>

    <h1>{{ $judul }}</h1>

    <form method="POST"
          action="{{ $sedangEdit ? route('role.update', $role->idrole) : route('role.store') }}">
        @csrf

        @if ($sedangEdit)
            @method('PATCH')
        @endif

        <p>
            <label for="nama_role">Nama Role</label><br>
            <input type="text" id="nama_role" name="nama_role"
                   maxlength="100"
                   value="{{ old('nama_role', $role->nama_role ?? '') }}"
                   required>
        </p>

        @error('nama_role')
            <p class="purchase-notice purchase-error" role="alert">{{ $message }}</p>
        @enderror

        <div class="form-actions">
            <button class="button-primary" type="submit">Simpan</button>
            <a class="purchase-back" href="{{ route('role.index') }}">Batal</a>
        </div>
    </form>
@endsection
