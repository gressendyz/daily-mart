@extends('layouts.app')

@section('title', 'Retur ke Vendor')

@section('content')
    <style>
        .retur-heading p {
            margin: 4px 0 0;
            color: #475569;
        }

        .retur-table {
            background: #fff;
            box-shadow: 0 1px 2px rgb(20 43 85 / 8%);
        }

        .retur-table :is(th, td) { padding: 15px 20px; }
        .retur-table thead th { background: #f5f7fc; color: #334155; }
        .retur-table .retur-aksi { text-align: right; white-space: nowrap; }
        .retur-nomor { white-space: nowrap; }
        .retur-table a { color: #174ead; }

        .retur-table .retur-detail {
            display: inline-block;
            border: 1px solid #cfd8eb;
            border-radius: 8px;
            padding: 6px 12px;
            text-decoration: none;
        }

        .retur-table .retur-detail:hover { background: #eff3ff; }

        .retur-dialog {
            width: min(560px, calc(100% - 32px));
            padding: 24px;
            border: 1px solid #cfd8eb;
            border-radius: 12px;
            color: #142b55;
            background: #fff;
        }

        .retur-dialog::backdrop { background: rgb(15 23 42 / 45%); }
        .retur-dialog h2 { margin: 0 0 16px; }
        .retur-dialog label { display: block; margin-bottom: 6px; }
        .retur-dialog select { width: 100%; min-width: 0; }

        .retur-dialog-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 16px;
        }

        .retur-dialog .retur-batal {
            background: #eff3ff;
            color: #142b55;
        }

        .retur-dialog .retur-batal:hover { background: #e2e8f6; }
        .retur-error { color: #9f1239; }
    </style>

    <div class="page-heading retur-heading">
        <div>
            <h1>Retur ke Vendor</h1>
            <p>Daftar pengembalian barang ke vendor berdasarkan nomor penerimaan asal.</p>
        </div>
        <button type="button" class="button button-primary" id="buat-retur">
            <span aria-hidden="true">＋</span>&nbsp; Buat Retur
        </button>
    </div>

    @if (session('berhasil'))
        <p role="status">{{ session('berhasil') }}</p>
    @endif

    <dialog id="pilih-penerimaan" class="retur-dialog" aria-labelledby="judul-pilih-penerimaan">
        <h2 id="judul-pilih-penerimaan">Pilih Penerimaan Asal</h2>

        @if ($daftarPenerimaan === [])
            <p>Belum ada penerimaan yang berisi barang.</p>
            <form method="dialog" class="retur-dialog-actions">
                <button type="submit" class="retur-batal">Tutup</button>
            </form>
        @else
            <form method="GET" action="{{ route('retur.pilih-penerimaan') }}">
                <label for="idpenerimaan">Penerimaan Asal</label>
                <select id="idpenerimaan" name="idpenerimaan" required
                        @error('idpenerimaan') aria-invalid="true" aria-describedby="error-idpenerimaan" @enderror>
                    <option value="">Pilih penerimaan</option>
                    @foreach ($daftarPenerimaan as $penerimaan)
                        <option value="{{ $penerimaan->idpenerimaan }}"
                                @selected((string) old('idpenerimaan') === (string) $penerimaan->idpenerimaan)>
                            {{ sprintf('PNR-%06d', $penerimaan->idpenerimaan) }}
                            — {{ $penerimaan->nama_vendor ?? 'Vendor tidak tercatat' }}
                            — {{ $penerimaan->created_at ?? '—' }}
                        </option>
                    @endforeach
                </select>

                @error('idpenerimaan')
                    <p class="retur-error" id="error-idpenerimaan" role="alert">{{ $message }}</p>
                @enderror

                <div class="retur-dialog-actions">
                    <button type="button" class="retur-batal" id="batal-retur">Batal</button>
                    <button type="submit" class="button button-primary">Lanjut</button>
                </div>
            </form>
        @endif
    </dialog>

    <div class="table-scroll retur-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">No. Retur</th>
                    <th scope="col">No. Penerimaan</th>
                    <th scope="col">Vendor</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col" class="actions">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarRetur as $retur)
                    <tr>
                        <td class="retur-nomor">{{ sprintf('RTR-%06d', $retur->idretur) }}</td>
                        <td class="retur-nomor">
                            @if ($retur->idpenerimaan !== null)
                                <a href="{{ route('penerimaan.show', $retur->idpenerimaan) }}">
                                    {{ sprintf('PNR-%06d', $retur->idpenerimaan) }}
                                </a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $retur->nama_vendor ?? '—' }}</td>
                        <td>{{ $retur->created_at ?? '—' }}</td>
                        <td class="actions">
                            <a class="detail-button"
                               href="{{ route('retur.show', $retur->idretur) }}"
                               aria-label="Lihat detail retur nomor {{ $retur->idretur }}"
                               title="Lihat Detail">
                                <svg width="20" height="20" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round"
                                     aria-hidden="true">
                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada retur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        (() => {
            const dialog = document.getElementById('pilih-penerimaan');
            document.getElementById('buat-retur').addEventListener('click', () => dialog.showModal());
            document.getElementById('batal-retur')?.addEventListener('click', () => dialog.close());

            if (dialog.querySelector('[aria-invalid="true"]')) {
                dialog.showModal();
            }
        })();
    </script>
@endsection
