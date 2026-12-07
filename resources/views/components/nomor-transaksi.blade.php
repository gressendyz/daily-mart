@props(['prefix', 'nomor'])

<span {{ $attributes->merge(['class' => 'nomor-transaksi']) }}>
    {{ $nomor === null ? '—' : sprintf('%s-%06d', strtoupper($prefix), $nomor) }}
</span>
