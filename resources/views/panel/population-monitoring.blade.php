{{-- Expects $analytics, $monograph, $populationResidentsActive --}}
<section class="lw-kel-population-panel" aria-labelledby="kel-population-panel-heading">
    <header class="lw-kel-population-panel__head">
        <div class="lw-kel-population-panel__intro">
            <p class="lw-kel-population-panel__eyebrow">Monitoring · {{ config('kelurahan.nama') }}</p>
            <h2 id="kel-population-panel-heading" class="lw-kel-population-panel__title">Kependudukan kelurahan</h2>
            <p class="lw-kel-population-panel__lead">Ringkasan warga aktif seluruh RT untuk pemantauan cepat. Status domisili tidak dapat diubah dari panel ini.</p>
        </div>
        <a href="{{ route('kelurahan.population.index') }}" class="lw-panel-btn lw-panel-btn--secondary lw-panel-btn--sm">Data warga lengkap →</a>
    </header>

    <div class="lw-kel-population-panel__block">
        <h3 id="admin-population-analytics-heading" class="lw-kel-population-panel__section-title">Monitoring kependudukan</h3>
        <x-rt.population-analytics-widgets :analytics="$analytics" />
    </div>

    <div class="lw-kel-population-panel__block lw-kel-population-panel__block--monograph">
        <div class="lw-kel-population-panel__section-head">
            <h3 id="admin-monograph-heading" class="lw-kel-population-panel__section-title">Monografi kependudukan</h3>
            <p class="lw-kel-population-panel__section-note">Rekap per RT · usia, pendidikan, dan pekerjaan</p>
        </div>
        <x-rt.population-monograph-table :monograph="$monograph" />
        @if(($populationResidentsActive ?? 0) === 0)
            <p class="lw-kel-population-panel__empty-note">Belum ada warga aktif — angka monografi ditampilkan sebagai «—» sampai data didaftarkan.</p>
        @endif
    </div>
</section>
