<section class="lw-rt-application-detail">
    <header class="lw-rt-application-detail__meta">
        <div class="lw-rt-application-detail__meta-primary">
            <h2 class="lw-rt-application-detail__title">{{ $report->subject }}</h2>
            <p class="lw-rt-application-detail__subtitle">No. {{ $report->report_number }}</p>
        </div>
        <div class="lw-rt-application-detail__meta-chips">
            <span class="lw-rt-application-detail__meta-item">
                <span class="lw-rt-application-detail__meta-label">Kategori</span>
                <span class="lw-rt-application-detail__meta-value">{{ $report->categoryLabel() }}</span>
            </span>
            <span class="lw-rt-application-detail__meta-item">
                <span class="lw-rt-application-detail__meta-label">Status</span>
                <span class="lw-badge {{ $report->status->badgeClass() }}">{{ $report->status->label() }}</span>
            </span>
            <span class="lw-rt-application-detail__meta-item">
                <span class="lw-rt-application-detail__meta-label">Dikirim</span>
                <span class="lw-rt-application-detail__meta-value">{{ $report->created_at->timezone('Asia/Jayapura')->translatedFormat('d M Y H:i') }} WIT</span>
            </span>
            @if($report->handler && $report->handled_at)
            <span class="lw-rt-application-detail__meta-item">
                <span class="lw-rt-application-detail__meta-label">Ditangani</span>
                <span class="lw-rt-application-detail__meta-value">{{ $report->handled_at->timezone('Asia/Jayapura')->translatedFormat('d M Y H:i') }}</span>
            </span>
            @endif
        </div>
    </header>

    <div class="lw-rt-application-detail__body">
        <section class="lw-rt-application-detail__card">
            <h3 class="lw-rt-application-detail__card-title">Data pelapor</h3>
            <div class="lw-rt-application-detail__fields">
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">Nama</span>
                    <span class="lw-rt-application-detail__field-value">{{ $report->reporter_name }}</span>
                </div>
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">HP / WhatsApp</span>
                    <span class="lw-rt-application-detail__field-value">
                        @if($report->whatsAppUrl())
                            <a href="{{ $report->whatsAppUrl() }}" class="lw-inline-link" target="_blank" rel="noopener noreferrer">{{ $report->phone }}</a>
                        @else
                            {{ $report->phone ?: '—' }}
                        @endif
                    </span>
                </div>
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">NIK</span>
                    <span class="lw-rt-application-detail__field-value lw-rt-application-detail__field-value--mono">{{ $report->nik ?: '—' }}</span>
                </div>
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">Email</span>
                    <span class="lw-rt-application-detail__field-value">
                        @if($report->email)
                            <a href="mailto:{{ $report->email }}" class="lw-inline-link">{{ $report->email }}</a>
                        @else
                            —
                        @endif
                    </span>
                </div>
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">RT</span>
                    <span class="lw-rt-application-detail__field-value">{{ $report->rtProfile?->displayName() ?: '—' }}</span>
                </div>
                @if($report->application_number)
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">No. permohonan</span>
                    <span class="lw-rt-application-detail__field-value lw-rt-application-detail__field-value--mono">{{ $report->application_number }}</span>
                </div>
                @endif
            </div>
        </section>

        @if($report->incident_type)
        <section class="lw-rt-application-detail__card">
            <h3 class="lw-rt-application-detail__card-title">Detail pengaduan lingkungan</h3>
            <div class="lw-rt-application-detail__fields">
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">Jenis masalah</span>
                    <span class="lw-rt-application-detail__field-value">{{ $report->incidentTypeLabel() }}</span>
                </div>
            </div>
        </section>
        @endif

        <section class="lw-rt-application-detail__card">
            <h3 class="lw-rt-application-detail__card-title">Isi pesan</h3>
            @if($report->incident_location)
            <div class="lw-rt-application-detail__fields lw-mb-3">
                <div class="lw-rt-application-detail__field lw-rt-application-detail__field--wide">
                    <span class="lw-rt-application-detail__field-label">Lokasi</span>
                    <span class="lw-rt-application-detail__field-value">{{ $report->incident_location }}</span>
                </div>
            </div>
            @endif
            <div class="lw-rt-application-detail__purpose">{{ $report->message }}</div>
        </section>

        @if($report->hasPhoto())
        <section class="lw-rt-application-detail__card">
            <h3 class="lw-rt-application-detail__card-title">Foto bukti</h3>
            <a href="{{ $report->photoUrl() }}" target="_blank" rel="noopener noreferrer" class="lw-rt-report-detail__photo-link">
                <img src="{{ $report->photoUrl() }}" alt="Foto bukti laporan {{ $report->report_number }}" class="lw-rt-report-detail__photo-img" loading="lazy">
            </a>
            <p class="lw-panel-card-note lw-mb-0 lw-mt-2">Klik foto untuk melihat ukuran penuh.</p>
        </section>
        @endif
    </div>
</section>
