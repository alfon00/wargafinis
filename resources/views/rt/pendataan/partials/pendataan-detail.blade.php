@php
    $household = $head->household;
    $documents = $household?->pendataanDocuments
        ->sortBy(fn (\App\Models\PendataanDocument $doc) => match ($doc->document_type) {
            'kk' => 0,
            'ktp_kepala' => 1,
            default => 2,
        })
        ->values() ?? collect();
    $documentCount = $documents->count();
@endphp

<section class="lw-rt-application-detail">
    <header class="lw-rt-application-detail__meta">
        <div class="lw-rt-application-detail__meta-primary">
            <h2 class="lw-rt-application-detail__title">{{ $head->name }}</h2>
            <p class="lw-rt-application-detail__subtitle">{{ $categoryLabel }} · {{ $household?->rtProfile?->displayName() ?? '—' }}</p>
        </div>
        <div class="lw-rt-application-detail__meta-chips">
            <span class="lw-rt-application-detail__meta-item">
                <span class="lw-rt-application-detail__meta-label">Kategori</span>
                <span class="lw-rt-application-detail__meta-value">{{ $categoryLabel }}</span>
            </span>
            <span class="lw-rt-application-detail__meta-item">
                <span class="lw-rt-application-detail__meta-label">Status</span>
                <span class="lw-badge {{ $head->domicile_status?->badgeClass() }}">{{ $head->domicile_status?->label() }}</span>
            </span>
            <span class="lw-rt-application-detail__meta-item">
                <span class="lw-rt-application-detail__meta-label">Anggota</span>
                <span class="lw-rt-application-detail__meta-value">{{ $members->count() }} orang</span>
            </span>
            <span class="lw-rt-application-detail__meta-item">
                <span class="lw-rt-application-detail__meta-label">Lampiran</span>
                <span class="lw-rt-application-detail__meta-value">{{ $documentCount }} berkas</span>
            </span>
            <span class="lw-rt-application-detail__meta-item">
                <span class="lw-rt-application-detail__meta-label">Dikirim</span>
                <span class="lw-rt-application-detail__meta-value">{{ $head->updated_at->timezone('Asia/Jayapura')->translatedFormat('d M Y H:i') }} WIT</span>
            </span>
            <span class="lw-rt-application-detail__meta-item">
                <span class="lw-rt-application-detail__meta-label">Notifikasi WA</span>
                <span class="lw-rt-application-detail__meta-value">{{ $head->whatsapp_notify ? 'Ya' : 'Tidak' }}</span>
            </span>
        </div>
    </header>

    <p class="lw-rt-application-detail__card-note lw-rt-pendataan-detail__hint">
        Bandingkan berkas dengan data di bawah. Gunakan <strong>Perbarui</strong> untuk mengedit data sebelum menyetujui atau menolak.
    </p>

    <div class="lw-rt-application-detail__body">
        <section class="lw-rt-application-detail__card">
            <div class="lw-rt-application-detail__card-head">
                <h3 class="lw-rt-application-detail__card-title">Data kartu keluarga</h3>
                <div class="lw-rt-application-detail__card-actions">
                    @if($kkDocument)
                        <a href="{{ route('rt.pendataan.document.view', [$head, $kkDocument]) }}" target="_blank" rel="noopener" class="lw-panel-btn lw-panel-btn--secondary lw-panel-btn--sm">Lihat berkas KK</a>
                    @endif
                    @if($household)
                        <a href="{{ route('rt.households.edit', array_merge([$household], $pendataanQuery)) }}" class="lw-panel-btn lw-panel-btn--sm">Perbarui data KK</a>
                    @endif
                </div>
            </div>
            <div class="lw-rt-application-detail__fields">
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">No. KK</span>
                    <span class="lw-rt-application-detail__field-value lw-rt-application-detail__field-value--mono">{{ $household?->family_card_number ?: '—' }}</span>
                </div>
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">No. rumah</span>
                    <span class="lw-rt-application-detail__field-value">{{ $household?->house_number ?: '—' }}</span>
                </div>
                <div class="lw-rt-application-detail__field lw-rt-application-detail__field--wide">
                    <span class="lw-rt-application-detail__field-label">Alamat</span>
                    <span class="lw-rt-application-detail__field-value">{{ $household?->address ?: '—' }}</span>
                </div>
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">Status rumah</span>
                    <span class="lw-rt-application-detail__field-value">{{ $household?->status_rumah_tinggal ?: '—' }}</span>
                </div>
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">Suku</span>
                    <span class="lw-rt-application-detail__field-value">{{ $household?->suku ?: '—' }}</span>
                </div>
                <div class="lw-rt-application-detail__field">
                    <span class="lw-rt-application-detail__field-label">Kontak WA</span>
                    <span class="lw-rt-application-detail__field-value">{{ $head->phone ?: '—' }}</span>
                </div>
            </div>
            @if(! $kkDocument)
                <div class="lw-alert lw-alert--warn lw-mt-3 lw-mb-0">Berkas KK belum diunggah.</div>
            @endif
        </section>

        @foreach($memberDocuments as $row)
            @php
                /** @var \App\Models\Resident $member */
                $member = $row['member'];
                $document = $row['document'];
                $isHead = $member->is_head_of_family;
            @endphp
            <section class="lw-rt-application-detail__card">
                <div class="lw-rt-application-detail__card-head">
                    <h3 class="lw-rt-application-detail__card-title">{{ $isHead ? 'Kepala keluarga' : 'Anggota: '.$member->name }}</h3>
                    <div class="lw-rt-application-detail__card-actions">
                        @if($document)
                            <a href="{{ route('rt.pendataan.document.view', [$head, $document]) }}" target="_blank" rel="noopener" class="lw-panel-btn lw-panel-btn--secondary lw-panel-btn--sm">Lihat berkas</a>
                        @endif
                        <a href="{{ route('rt.residents.edit', array_merge([$member], $pendataanQuery, ['household' => $head->household_id])) }}" class="lw-panel-btn lw-panel-btn--sm">Perbarui data</a>
                    </div>
                </div>
                <div class="lw-rt-application-detail__fields">
                    <div class="lw-rt-application-detail__field">
                        <span class="lw-rt-application-detail__field-label">Nama</span>
                        <span class="lw-rt-application-detail__field-value">{{ $member->name }}</span>
                    </div>
                    <div class="lw-rt-application-detail__field">
                        <span class="lw-rt-application-detail__field-label">NIK</span>
                        <span class="lw-rt-application-detail__field-value lw-rt-application-detail__field-value--mono">{{ $member->nik ?: 'belum ada' }}</span>
                    </div>
                    <div class="lw-rt-application-detail__field">
                        <span class="lw-rt-application-detail__field-label">TTL</span>
                        <span class="lw-rt-application-detail__field-value">{{ $member->birthPlaceDate() }}</span>
                    </div>
                    <div class="lw-rt-application-detail__field">
                        <span class="lw-rt-application-detail__field-label">Jenis kelamin</span>
                        <span class="lw-rt-application-detail__field-value">{{ $member->gender ?: '—' }}</span>
                    </div>
                    <div class="lw-rt-application-detail__field">
                        <span class="lw-rt-application-detail__field-label">Hubungan</span>
                        <span class="lw-rt-application-detail__field-value">{{ $member->relationship_to_head ?: '—' }}</span>
                    </div>
                    <div class="lw-rt-application-detail__field">
                        <span class="lw-rt-application-detail__field-label">Pekerjaan</span>
                        <span class="lw-rt-application-detail__field-value">{{ $member->occupation ?: '—' }}</span>
                    </div>
                    <div class="lw-rt-application-detail__field">
                        <span class="lw-rt-application-detail__field-label">Pendidikan</span>
                        <span class="lw-rt-application-detail__field-value">{{ $member->education ?: '—' }}</span>
                    </div>
                    <div class="lw-rt-application-detail__field">
                        <span class="lw-rt-application-detail__field-label">Agama</span>
                        <span class="lw-rt-application-detail__field-value">{{ $member->religion ?: '—' }}</span>
                    </div>
                    <div class="lw-rt-application-detail__field">
                        <span class="lw-rt-application-detail__field-label">Status perkawinan</span>
                        <span class="lw-rt-application-detail__field-value">{{ $member->marital_status ?: '—' }}</span>
                    </div>
                    <div class="lw-rt-application-detail__field">
                        <span class="lw-rt-application-detail__field-label">Kewarganegaraan</span>
                        <span class="lw-rt-application-detail__field-value">{{ $member->citizenship ?: '—' }}</span>
                    </div>
                </div>
                @if(! $document)
                    <div class="lw-alert lw-alert--warn lw-mt-3 lw-mb-0">Berkas KTP/KIA belum diunggah untuk anggota ini.</div>
                @endif
            </section>
        @endforeach

        <section class="lw-rt-application-detail__card">
            <h3 class="lw-rt-application-detail__card-title">Lampiran berkas</h3>

            @if($documents->isEmpty())
                <div class="lw-rt-application-detail__empty">
                    <p class="lw-rt-application-detail__empty-title">Belum ada lampiran</p>
                    <p class="lw-rt-application-detail__empty-note">Pendaftaran sebelum fitur unggah berkas, atau warga belum mengunggah dokumen pendukung.</p>
                </div>
            @else
                <div class="lw-rt-application-detail__doc-grid">
                    @foreach($documents as $doc)
                        @php
                            $canStream = $doc->fileExists();
                        @endphp
                        <article class="lw-rt-application-detail__doc-card">
                            <div class="lw-rt-application-detail__doc-preview">
                                @if($canStream && $doc->isImage())
                                    <a href="{{ route('rt.pendataan.document.view', [$head, $doc]) }}" target="_blank" rel="noopener" class="lw-rt-application-detail__doc-preview-link">
                                        <img src="{{ route('rt.pendataan.document.view', [$head, $doc]) }}"
                                            alt="{{ $doc->typeLabel() }}"
                                            class="lw-rt-application-detail__doc-preview-img"
                                            loading="lazy">
                                    </a>
                                @else
                                    <div class="lw-rt-application-detail__doc-placeholder" aria-hidden="true">
                                        <span class="lw-rt-application-detail__doc-placeholder-label">{{ $doc->isPdf() ? 'PDF' : 'Berkas' }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="lw-rt-application-detail__doc-body">
                                <div class="lw-rt-application-detail__doc-head">
                                    <span class="lw-badge lw-badge--muted lw-rt-application-detail__doc-type">
                                        {{ match ($doc->document_type) {
                                            'kk' => 'KK',
                                            'ktp_kepala' => 'KTP',
                                            default => ($doc->isPdf() ? 'PDF' : ($doc->isImage() ? 'Gambar' : 'Berkas')),
                                        } }}
                                    </span>
                                    <h4 class="lw-rt-application-detail__doc-title">{{ $doc->typeLabel() }}</h4>
                                </div>
                                @if($doc->original_name)
                                    <p class="lw-rt-application-detail__doc-meta">{{ $doc->original_name }}</p>
                                @elseif($doc->isPdf())
                                    <p class="lw-rt-application-detail__doc-meta">Berkas PDF — gunakan Lihat untuk membuka di tab baru.</p>
                                @elseif(! $canStream)
                                    <p class="lw-rt-application-detail__doc-meta">Berkas tidak ditemukan di server.</p>
                                @endif
                                @if($canStream)
                                    <div class="lw-rt-application-detail__doc-actions">
                                        <a href="{{ route('rt.pendataan.document.view', [$head, $doc]) }}" target="_blank" rel="noopener" class="lw-panel-btn lw-panel-btn--secondary lw-panel-btn--sm">Lihat</a>
                                        @if($doc->isPdf())
                                            <a href="{{ route('rt.pendataan.document.print', [$head, $doc]) }}" target="_blank" rel="noopener" class="lw-panel-btn lw-panel-btn--secondary lw-panel-btn--sm">Cetak</a>
                                        @endif
                                        <a href="{{ route('rt.pendataan.document.download', [$head, $doc]) }}" class="lw-panel-btn lw-panel-btn--secondary lw-panel-btn--sm">Unduh</a>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        @if($head->verification_notes)
            <section class="lw-rt-application-detail__card">
                <h3 class="lw-rt-application-detail__card-title">Catatan sebelumnya</h3>
                <div class="lw-rt-application-detail__purpose">{{ $head->verification_notes }}</div>
            </section>
        @endif
    </div>
</section>
