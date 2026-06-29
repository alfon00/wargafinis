<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Warga RT</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 8pt; color: #1e293b; margin: 0; line-height: 1.35; }
        .doc-header { border-bottom: 2px solid #0f766e; padding-bottom: 8px; margin-bottom: 12px; text-align: center; }
        .doc-header .org { margin: 0; font-size: 10pt; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
        .doc-header .sub { margin: 2px 0 0; font-size: 7.5pt; color: #475569; }
        .doc-title { margin: 12px 0 10px; text-align: center; }
        .doc-title h1 { margin: 0; font-size: 11pt; font-weight: 700; text-decoration: underline; letter-spacing: 0.02em; }
        .doc-title p { margin: 4px 0 0; font-size: 8pt; color: #475569; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .meta-table th, .meta-table td { border: 1px solid #94a3b8; padding: 4px 6px; font-size: 7.5pt; vertical-align: top; }
        .meta-table th { width: 18%; background: #f1f5f9; font-weight: 700; text-align: left; }
        .kk-block { margin: 0 0 14px; page-break-inside: avoid; }
        .kk-head { background: #0f766e; color: #ffffff; padding: 5px 8px; font-size: 8.5pt; font-weight: 700; }
        .kk-info { width: 100%; border-collapse: collapse; border: 1px solid #cbd5e1; border-top: none; }
        .kk-info th, .kk-info td { border: 1px solid #cbd5e1; padding: 3px 5px; font-size: 7.5pt; vertical-align: top; }
        .kk-info th { width: 14%; background: #f8fafc; font-weight: 700; text-align: left; }
        .members { width: 100%; border-collapse: collapse; border: 1px solid #cbd5e1; border-top: none; }
        .members th, .members td { border: 1px solid #cbd5e1; padding: 3px 4px; text-align: left; vertical-align: top; font-size: 7pt; }
        .members th { background: #ecfdf5; font-size: 6.5pt; text-transform: uppercase; letter-spacing: 0.03em; font-weight: 700; }
        .members-caption { margin: 0; padding: 4px 6px; font-size: 7.5pt; font-weight: 700; background: #f8fafc; border: 1px solid #cbd5e1; border-top: none; border-bottom: none; }
        .muted { color: #64748b; }
        .empty { margin-top: 16px; padding: 10px; border: 1px dashed #94a3b8; text-align: center; color: #64748b; font-size: 8pt; }
        .footer-note { margin-top: 14px; font-size: 6.5pt; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <header class="doc-header">
        <p class="org">{{ $kelurahanName ?? config('kelurahan.nama') }}</p>
        <p class="sub">{{ $rt->displayName() }}@if(filled($rt->ketua_rt)) · Ketua RT: {{ $rt->ketua_rt }}@endif</p>
    </header>

    <div class="doc-title">
        <h1>Laporan Data Warga RT</h1>
        <p>Daftar kartu keluarga dan anggota keluarga</p>
    </div>

    <table class="meta-table">
        <tr>
            <th>Dicetak</th>
            <td>{{ $generatedAt->format('d/m/Y H:i') }} WIT</td>
            <th>Filter status</th>
            <td>{{ $filterLabel ?? ucfirst($filter) }}</td>
        </tr>
        <tr>
            <th>Kategori data</th>
            <td>{{ $kategoriLabel }}</td>
            <th>Ringkasan</th>
            <td>{{ $totalHouseholds }} KK · {{ $totalResidents }} jiwa</td>
        </tr>
        @if($search !== '')
            <tr>
                <th>Pencarian</th>
                <td colspan="3">«{{ $search }}»</td>
            </tr>
        @endif
        @if(($issuedBy ?? 'rt') === 'kelurahan')
            <tr>
                <th>Diterbitkan oleh</th>
                <td colspan="3">Panel kelurahan — mode monitoring (salinan data {{ $rt->displayName() }})</td>
            </tr>
        @endif
    </table>

    @forelse($households as $index => $household)
        @php
            $head = $household->headResident
                ?? $household->residents->firstWhere('is_head_of_family', true);
            $members = $household->residents;
        @endphp
        <section class="kk-block">
            <p class="kk-head">
                Keluarga {{ $index + 1 }} · No. KK: {{ $household->family_card_number ?: '—' }}
                · Kepala: {{ $head?->name ?: '—' }}
                · {{ $members->count() }} jiwa
            </p>

            <table class="kk-info">
                <tr>
                    <th>Alamat</th>
                    <td>{{ $household->address ?: '—' }}</td>
                    <th>No. rumah</th>
                    <td>{{ $household->house_number ?: '—' }}</td>
                </tr>
                <tr>
                    <th>Suku</th>
                    <td>{{ $household->suku ?: '—' }}</td>
                    <th>Kategori data</th>
                    <td>{{ $household->dataSourceLabel() }}</td>
                </tr>
                @if(filled($household->status_rumah_tinggal) || filled($household->kondisi_rumah_milik))
                    <tr>
                        <th>Status rumah</th>
                        <td>{{ \App\Support\HouseholdHousingOptions::statusLabel($household->status_rumah_tinggal) }}</td>
                        <th>Kondisi rumah</th>
                        <td>{{ \App\Support\HouseholdHousingOptions::kondisiLabel($household->kondisi_rumah_milik) }}</td>
                    </tr>
                @endif
            </table>

            <p class="members-caption">Anggota keluarga ({{ $members->count() }})</p>
            @if($members->isEmpty())
                <p class="muted" style="padding: 6px 8px; border: 1px solid #cbd5e1; border-top: none;">Tidak ada anggota sesuai filter.</p>
            @else
                <table class="members">
                    <thead>
                        <tr>
                            <th style="width: 3%">No</th>
                            <th style="width: 17%">Nama</th>
                            <th style="width: 11%">Hubungan</th>
                            <th style="width: 15%">NIK</th>
                            <th style="width: 19%">Tempat, tanggal lahir</th>
                            <th style="width: 4%">JK</th>
                            <th style="width: 11%">Pekerjaan</th>
                            <th style="width: 8%">Agama</th>
                            <th style="width: 8%">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $memberIndex => $member)
                            <tr>
                                <td>{{ $memberIndex + 1 }}</td>
                                <td>
                                    {{ $member->name }}
                                    @if($member->is_head_of_family)
                                        (KK)
                                    @endif
                                </td>
                                <td>{{ $member->relationship_to_head ?: ($member->is_head_of_family ? 'Kepala Keluarga' : '—') }}</td>
                                <td>{{ $member->nik ?: '—' }}</td>
                                <td>{{ $member->birthPlaceDate() }}</td>
                                <td>{{ $member->gender ?: '—' }}</td>
                                <td>{{ $member->occupation ?: '—' }}</td>
                                <td>{{ $member->religion ?: '—' }}</td>
                                <td>{{ $member->domicile_status?->label() ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    @empty
        <p class="empty">Tidak ada data keluarga sesuai filter saat ini.</p>
    @endforelse

    <p class="footer-note">Dokumen ini dicetak otomatis dari sistem {{ config('kelurahan.portal_nama') }}.</p>
</body>
</html>
