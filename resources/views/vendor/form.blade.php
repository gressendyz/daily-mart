@extends('layouts.app')

@php
    $sedangEdit = $vendor !== null;
    $judul = $sedangEdit ? 'Edit Vendor' : 'Tambah Vendor';
    $badanHukum = (string) old('badan_hukum', $vendor->badan_hukum ?? '');
    $status = (string) old('status', $vendor->status ?? '1');
@endphp

@section('title', $judul)

@section('content')
    <a class="purchase-back" href="{{ route('vendor.index') }}">
        <span aria-hidden="true">←</span> Master Vendor
    </a>

    <h1>{{ $judul }}</h1>

    <form method="POST"
          action="{{ $sedangEdit ? route('vendor.update', $vendor->idvendor) : route('vendor.store') }}">
        @csrf

        @if ($sedangEdit)
            @method('PATCH')
        @endif

        <p>
            <label for="nama_vendor">Nama Vendor</label><br>
            <input type="text"
                   id="nama_vendor"
                   name="nama_vendor"
                   maxlength="100"
                   value="{{ old('nama_vendor', $vendor->nama_vendor ?? '') }}"
                   required>
        </p>

        @error('nama_vendor')
            <p class="purchase-notice purchase-error" role="alert">{{ $message }}</p>
        @enderror

        <p>
            <label for="badan_hukum">Badan Hukum</label><br>
            <select id="badan_hukum" name="badan_hukum" required>
                <option value="">Pilih badan hukum</option>
                <option value="1" @selected($badanHukum === '1')>PT</option>
                <option value="2" @selected($badanHukum === '2')>CV</option>
            </select>
        </p>

        @error('badan_hukum')
            <p class="purchase-notice purchase-error" role="alert">{{ $message }}</p>
        @enderror

        <p>
            <label for="status">Status</label><br>
            <select id="status" name="status" required>
                <option value="">Pilih status</option>
                <option value="1" @selected($status === '1')>Aktif</option>
                <option value="0" @selected($status === '0')>Nonaktif</option>
            </select>
        </p>

        @error('status')
            <p class="purchase-notice purchase-error" role="alert">{{ $message }}</p>
        @enderror

        <div class="form-actions">
            <button class="button-primary" type="submit">Simpan</button>
            <a class="purchase-back" href="{{ route('vendor.index') }}">Batal</a>
        </div>
    </form>
@endsection
