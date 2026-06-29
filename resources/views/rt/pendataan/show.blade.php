@extends('layouts.panel')

@section('title', 'Verifikasi Pendataan')

@section('content')
@php
    $categoryLabel = $head->household?->pendataanCategoryLabel() ?? 'Pendataan';
@endphp
<div class="lw-rt-page">
@include('rt.partials.page-head', [
    'eyebrow' => $head->household?->rtProfile?->displayName(),
    'title' => 'Verifikasi: '.$head->name,
    'lead' => $categoryLabel.' · Dikirim '.$head->updated_at->timezone('Asia/Jayapura')->translatedFormat('d M Y H:i').' WIT',
    'actions' => '<span class="lw-badge '.$head->domicile_status?->badgeClass().'">'.$head->domicile_status?->label().'</span>',
])

<p class="lw-mb-0">
    <a href="{{ route('rt.pendataan.index') }}" class="lw-panel-page-back">← Daftar pendataan</a>
</p>

<div class="lw-rt-pendataan-show">
    <article class="lw-panel-card lw-panel-card--full">
        @include('rt.pendataan.partials.pendataan-detail', [
            'head' => $head,
            'members' => $members,
            'kkDocument' => $kkDocument,
            'memberDocuments' => $memberDocuments,
            'pendataanQuery' => $pendataanQuery,
            'categoryLabel' => $categoryLabel,
        ])

        @include('rt.partials.whatsapp-notification-logs', [
            'logs' => $notificationLogs,
            'contextLabel' => 'Riwayat notifikasi WhatsApp ke kepala keluarga untuk pendataan ini.',
        ])
    </article>

    <aside class="lw-panel-stack lw-rt-pendataan-show__aside">
        <x-rt.sidebar-action-card
            title="Setujui pendataan"
            note="Data dan berkas sudah sesuai. Warga terdata aktif di RT ini."
            tag="form"
            method="POST"
            action="{{ route('rt.pendataan.approve', $head) }}"
            onsubmit="return confirm('Setujui {{ $categoryLabel }} ini? Warga akan terdata aktif dan menerima notifikasi WhatsApp.');">
            @csrf
            <button type="submit" class="lw-panel-btn lw-panel-btn--block">Setujui — warga terdata</button>
        </x-rt.sidebar-action-card>

        <x-rt.sidebar-action-card
            title="Tolak pendataan"
            note="Berkas tidak sesuai atau tidak dapat diterima. Warga kembali status aktif dan menerima notifikasi."
            variant="warn"
            tag="form"
            method="POST"
            action="{{ route('rt.pendataan.reject', $head) }}"
            onsubmit="return confirm('Tolak {{ $categoryLabel }} ini? Warga akan menerima notifikasi WhatsApp.');">
            @csrf
            <div class="lw-panel-field">
                <label for="rejection_notes">Alasan penolakan</label>
                <textarea id="rejection_notes" name="rejection_notes" rows="4" required
                    placeholder="Contoh: Scan KK buram, NIK tidak cocok, berkas KTP kedaluwarsa, dll.">{{ old('rejection_notes') }}</textarea>
                @error('rejection_notes')
                <p class="lw-form-error">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="lw-panel-btn lw-panel-btn--block lw-panel-btn--danger">Tolak pendataan</button>
        </x-rt.sidebar-action-card>
    </aside>
</div>
</div>
@endsection
