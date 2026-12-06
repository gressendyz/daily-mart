@extends('layouts.app')

@php
    $sedangEdit = $margin !== null;
    $judul = $sedangEdit ? 'Edit Margin' : 'Tambah Margin';
    $status = (string) old('status', $margin->status ?? '0');
    $sedangAktif = $sedangEdit && (int) $margin->status === 1;
@endphp

@section('title', $judul)

@section('content')
    <a class="purchase-back" href="{{ route('margin-penjualan.index') }}">
        <span aria-hidden="true">←</span> Master Margin Penjualan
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
          action="{{ $sedangEdit
              ? route('margin-penjualan.update', $margin->idmargin_penjualan)
              : route('margin-penjualan.store') }}">
        @csrf

        @if ($sedangEdit)
            @method('PATCH')
        @endif

        <p>
            <label for="persen">Persentase Margin (%)</label><br>

            @if ($sudahDipakai)
                <input type="text" id="persen" value="{{ $margin->persen }}" readonly>
            @else
                <input type="number" id="persen" name="persen"
                       min="0" step="any"
                       value="{{ old('persen', $margin->persen ?? '') }}" required>
            @endif
        </p>

        @if ($sudahDipakai)
            <p>Persentase terkunci karena margin ini sudah dipakai dalam penjualan.</p>
        @else
            <p>Masukkan 20 untuk margin 20%.</p>
        @endif

        <p>
            <label for="status">Status</label><br>
            <select id="status" name="status" required>
                <option value="0" @selected($status === '0') @disabled($sedangAktif)>
                    Nonaktif
                </option>
                <option value="1" @selected($status === '1' || $sedangAktif)>Aktif</option>
            </select>
        </p>

        @if ($sedangAktif)
            <p>Untuk menonaktifkan margin ini, aktifkan margin pengganti.</p>
        @endif

        <div class="form-actions">
            <button class="button-primary" type="submit">Simpan</button>
            <a class="purchase-back" href="{{ route('margin-penjualan.index') }}">Batal</a>
        </div>
    </form>
@endsection
