@extends('layouts.panel')

@section('title', $report->report_number)

@section('content')
<div class="lw-rt-page">
@include('rt.partials.page-head', [
    'eyebrow' => $report->rtProfile?->displayName(),
    'title' => $report->report_number,
    'lead' => $report->categoryLabel().' · Dikirim '.$report->created_at->timezone('Asia/Jayapura')->translatedFormat('d M Y H:i').' WIT',
    'actions' => '<span class="lw-badge '.$report->status->badgeClass().'">'.$report->status->label().'</span>',
])

<p class="lw-mb-0">
    <a href="{{ route('rt.reports.index') }}" class="lw-panel-page-back">← Daftar pengaduan</a>
</p>

<div class="lw-rt-report-show">
    <article class="lw-panel-card lw-panel-card--full">
        @include('rt.reports.partials.report-detail', ['report' => $report])

        @include('rt.partials.whatsapp-notification-logs', [
            'logs' => $notificationLogs,
            'contextLabel' => 'Riwayat notifikasi WhatsApp ke nomor pelapor.',
        ])
    </article>

    <aside class="lw-panel-stack lw-rt-report-show__aside">
        <x-rt.sidebar-action-card
            title="Tindak lanjut"
            tag="form"
            method="POST"
            action="{{ route('rt.reports.status', $report) }}">
            @csrf
            <p class="lw-rt-report-followup-status lw-mb-3">
                <span class="lw-rt-application-detail__meta-label">Status saat ini</span>
                <span class="lw-badge {{ $report->status->badgeClass() }}">{{ $report->status->label() }}</span>
            </p>
            <div class="lw-panel-field">
                <label for="status">Perbarui status <span class="lw-form-label-required">*</span></label>
                <select id="status" name="status" required>
                    <option value="ditindak" @selected(old('status', $report->status->value) === 'ditindak')>Sedang ditindak</option>
                    <option value="selesai" @selected(old('status', $report->status->value) === 'selesai')>Selesai</option>
                </select>
            </div>
            <div class="lw-panel-field">
                <label for="response_note">Catatan internal (opsional)</label>
                <textarea id="response_note" name="response_note" rows="4" maxlength="2000"
                    placeholder="Catatan untuk arsip pengurus RT.">{{ old('response_note', $report->response_note) }}</textarea>
            </div>
            @if($report->handler)
                <p class="lw-panel-card-note">Terakhir ditangani {{ $report->handled_at?->timezone('Asia/Jayapura')->translatedFormat('d M Y H:i') }} WIT oleh {{ $report->handler->name }}.</p>
            @endif
            <button type="submit" class="lw-panel-btn lw-panel-btn--block">Simpan status</button>
        </x-rt.sidebar-action-card>

        @include('rt.partials.instant-delete-zone', [
            'action' => route('rt.reports.destroy', $report),
            'label' => 'Hapus laporan',
            'description' => 'Menghapus laporan kontak/pengaduan beserta lampiran foto dari arsip RT.',
            'confirm' => 'Hapus laporan '.$report->report_number.'? Tindakan ini tidak dapat dibatalkan.',
        ])
    </aside>
</div>
</div>
@endsection
