@extends('layouts.app')

@php
    $sedangEdit = $item !== null;
    $judul = $sedangEdit ? 'Edit Satuan' : 'Tambah Satuan';
    $status = (string) old('status', $item->status ?? 1);
@endphp

@section('title', $judul)

@section('content')
    <a class="purchase-back" href="{{ route('satuan.index') }}">
        <span aria-hidden="true">←</span> Master Satuan
    </a>

    <h1>{{ $judul }}</h1>

    <form method="POST"
          action="{{ $sedangEdit ? route('satuan.update', $item->idsatuan) : route('satuan.store') }}">
        @csrf

        @if ($sedangEdit)
            @method('PATCH')
        @endif

        <p>
            <label for="nama_satuan">Nama Satuan</label><br>
            <input type="text"
                   id="nama_satuan"
                   name="nama_satuan"
                   maxlength="45"
                   value="{{ old('nama_satuan', $item->nama_satuan ?? '') }}"
                   required>
        </p>

        @error('nama_satuan')
            <p class="purchase-notice purchase-error" role="alert">{{ $message }}</p>
        @enderror

        <p>
            <label for="status">Status</label><br>
            <select id="status" name="status" required>
                <option value="1" @selected($status === '1')>Aktif</option>
                <option value="0" @selected($status === '0')>Nonaktif</option>
            </select>
        </p>

        @error('status')
            <p class="purchase-notice purchase-error" role="alert">{{ $message }}</p>
        @enderror

        <div class="form-actions">
            <button class="button-primary" type="submit">Simpan</button>
            <a class="purchase-back" href="{{ route('satuan.index') }}">Batal</a>
        </div>
    </form>
@endsection
