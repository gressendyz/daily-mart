@extends('layouts.app')

@section('title', 'Retur ke Vendor')

@section('content')
    <div class="page-heading">
        <h1>Retur ke Vendor</h1>
    </div>

    @if (session('berhasil'))
        <p role="status">{{ session('berhasil') }}</p>
    @endif

    @if ($daftarPenerimaan === [])
        <p>Belum ada penerimaan yang berisi barang.</p>
    @else
        <form method="GET" action="{{ route('retur.pilih-penerimaan') }}">
            <label for="idpenerimaan">Penerimaan Asal</label>

            <select id="idpenerimaan" name="idpenerimaan" required>
                <option value="">Pilih penerimaan</option>

                @foreach ($daftarPenerimaan as $penerimaan)
                    <option value="{{ $penerimaan->idpenerimaan }}"
                            @selected((string) old('idpenerimaan') === (string) $penerimaan->idpenerimaan)>
                        {{ sprintf('PENERIMAAN-%06d', $penerimaan->idpenerimaan) }}
                        — {{ $penerimaan->nama_vendor ?? 'Vendor tidak tercatat' }}
                        — {{ $penerimaan->created_at ?? '—' }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Lanjut</button>

            @error('idpenerimaan')
                <p role="alert">{{ $message }}</p>
            @enderror
        </form>
    @endif

    <h2>Riwayat Retur</h2>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">No. Retur</th>
                    <th scope="col">Penerimaan Asal</th>
                    <th scope="col">Vendor</th>
                    <th scope="col">Tanggal Retur</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarRetur as $retur)
                    <tr>
                        <td>
                            <a href="{{ route('retur.show', $retur->idretur) }}">
                                {{ sprintf('RETUR-%06d', $retur->idretur) }}
                            </a>
                        </td>
                        <td>
                            @if ($retur->idpenerimaan !== null)
                                <a href="{{ route('penerimaan.show', $retur->idpenerimaan) }}">
                                    {{ sprintf('PENERIMAAN-%06d', $retur->idpenerimaan) }}
                                </a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $retur->nama_vendor ?? '—' }}</td>
                        <td>{{ $retur->created_at ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada retur.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
