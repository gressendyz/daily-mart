@extends('layouts.app')

@section('title', $judul)

@section('content')
    <style>
        .staff-heading { margin-bottom: 24px; }
        .staff-heading h1 { margin: 0; }
        .staff-cards, .staff-panels { display: grid; gap: 16px; }
        .staff-cards { grid-template-columns: repeat(auto-fit, minmax(min(210px, 100%), 1fr)); margin-bottom: 24px; }
        .staff-panels { grid-template-columns: repeat(auto-fit, minmax(min(440px, 100%), 1fr)); align-items: start; }
        .staff-card { min-width: 0; border: 1px solid var(--border); border-radius: 12px; background: #fff; }
        .staff-stat { padding: 20px; border-top: 3px solid var(--accent); }
        .staff-stat h2 { margin: 0; color: var(--muted); font-size: .95rem; }
        .staff-stat strong { display: block; font-family: var(--font-heading); font-variant-numeric: tabular-nums; margin-top: 8px; font-size: clamp(1.25rem, 3vw, 1.85rem); overflow-wrap: anywhere; }
        .staff-panel h2 { padding: 16px; margin: 0; font-size: 1.1rem; }
        .staff-panel .table-scroll { border: 0; border-radius: 0 0 12px 12px; }
        .staff-panel :is(th, td) { padding: 10px 14px; vertical-align: middle; }
        .staff-panel .staff-action { text-align: center; white-space: nowrap; }
        .staff-panel .staff-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 5px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            color: var(--navy);
            font-size: .875rem;
            white-space: nowrap;
            text-decoration: none;
        }
        .staff-panel .staff-detail:hover { background: var(--page-bg); }
    </style>

    <div class="page-heading staff-heading">
        <h1>{{ $judul }}</h1>
    </div>

    <div class="staff-cards">
        @foreach ($kartu as [$label, $nilai])
            <section class="staff-card staff-stat">
                <h2>{{ $label }}</h2>
                <strong>{{ $nilai }}</strong>
            </section>
        @endforeach
    </div>

    @if ($panel !== [])
        <div class="staff-panels">
            @foreach ($panel as $bagian)
                @php
                    $indeks = $loop->index;
                    $adaAksi = collect($bagian['baris'])->contains(fn ($baris) => $baris[1] !== null);
                @endphp
                <section class="staff-card staff-panel" aria-labelledby="staff-panel-{{ $indeks }}">
                    <h2 id="staff-panel-{{ $indeks }}">{{ $bagian['judul'] }}</h2>
                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    @foreach ($bagian['kolom'] as $kolom)
                                        <th scope="col">{{ $kolom }}</th>
                                    @endforeach
                                    @if ($adaAksi)
                                        <th scope="col" class="staff-action">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($bagian['baris'] as [$nilai, $aksi])
                                    <tr>
                                        @foreach ($nilai as $sel)
                                            <td>{{ $sel }}</td>
                                        @endforeach
                                        @if ($adaAksi)
                                            <td class="staff-action">
                                                @if ($aksi)
                                                    <a class="staff-detail" href="{{ $aksi[1] }}">{{ $aksi[0] }}</a>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr><td colspan="{{ count($bagian['kolom']) + (int) $adaAksi }}">Belum ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endforeach
        </div>
    @endif
@endsection
