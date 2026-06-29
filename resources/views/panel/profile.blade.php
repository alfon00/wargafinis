@extends('layouts.panel')

@section('title', 'Profil saya')

@section('content')
@php
    $linkedRt = $user->isRtStaff() ? $user->resolvedRtProfile() : null;
    $publicProfileUrl = $linkedRt ? route('profile.show', $linkedRt) : route('profile.index');
@endphp

<div class="lw-rt-page lw-rt-profile-page">
@include('rt.partials.page-head', [
    'eyebrow' => $linkedRt?->displayName() ?? 'Panel RT',
    'title' => 'Profil saya',
    'lead' => 'Kelola foto, kontak, dan keamanan akun pengurus. Perubahan nama, foto, dan telepon disinkronkan ke halaman Profil publik.',
    'actions' => $linkedRt
        ? '<a href="'.$publicProfileUrl.'" target="_blank" rel="noopener" class="lw-panel-btn lw-panel-btn--secondary lw-panel-btn--sm">Lihat di portal</a>'
        : '',
])

@if($user->isRtStaff() && ! $linkedRt)
    <div class="lw-panel-alert lw-panel-alert--warn lw-mb-0">
        Akun belum terhubung ke profil RT di halaman publik. Hubungi admin untuk menetapkan RT.
    </div>
@endif

<article class="lw-panel-card lw-panel-card--full lw-rt-profile-overview">
    <div class="lw-panel-profile-show-hero lw-rt-profile-overview__hero">
        <div class="lw-panel-profile-show-hero__photo-wrap">
            @if($user->hasUploadedAvatar())
                <img src="{{ $user->avatarUrl() }}" alt="Foto profil {{ $user->name }}" class="lw-panel-profile-show-hero__photo" width="112" height="112">
            @else
                <x-photo-empty :name="$user->name" size="lg" class="lw-panel-profile-show-hero__photo lw-panel-profile-show-hero__photo--placeholder" />
            @endif
        </div>
        <div class="lw-panel-profile-show-hero__content">
            <p class="lw-panel-page-eyebrow">Akun pengurus</p>
            <h2 class="lw-panel-profile-show-hero__title">{{ $user->name }}</h2>
            <p class="lw-panel-profile-show-hero__role">
                <span class="lw-badge">{{ $user->role->label() }}</span>
                @if($linkedRt)
                    <span class="lw-badge lw-badge--muted">{{ $linkedRt->displayName() }}</span>
                @endif
            </p>
            <dl class="lw-rt-profile-overview__meta">
                <div>
                    <dt>Email login</dt>
                    <dd>{{ $user->email }}</dd>
                </div>
                @if($user->phone)
                <div>
                    <dt>Telepon / WA</dt>
                    <dd>{{ $user->phone }}</dd>
                </div>
                @endif
                @if($linkedRt && filled($linkedRt->email))
                <div>
                    <dt>Email kontak RT</dt>
                    <dd>{{ $linkedRt->email }}</dd>
                </div>
                @endif
            </dl>
        </div>
    </div>
</article>

<form method="POST" action="{{ $user->profileUpdateRoute() }}" enctype="multipart/form-data" class="lw-panel-card lw-panel-card--full lw-panel-profile-form lw-panel-profile-form--grid lw-rt-profile-form">
    @csrf
    @method('PUT')

    <div class="lw-panel-profile-photo-column">
        @include('panel.partials.profile-avatar-fields', ['user' => $user])
        <p class="lw-panel-card-note lw-rt-profile-form__photo-note">
            Foto ini tampil di menu panel dan halaman
            <a href="{{ route('profile.index') }}" class="lw-inline-link" target="_blank" rel="noopener">Profil</a>
            publik.
        </p>
    </div>

    <div class="lw-rt-profile-form__fields">
        <section class="lw-panel-section" aria-labelledby="profile-public-heading">
            <h2 id="profile-public-heading" class="lw-panel-section-title">Profil publik</h2>
            <p class="lw-panel-card-note lw-mb-3">Data berikut ditampilkan kepada warga di halaman Profil RT.</p>
            <div class="lw-panel-form lw-panel-form--wide">
                <div class="lw-panel-field">
                    <label for="name">Nama lengkap</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                </div>
                <div class="lw-panel-field">
                    <label for="phone">Telepon / WhatsApp</label>
                    <x-phone-input id="phone" name="phone" :value="old('phone', $user->phone)" />
                    @error('phone')<p class="lw-form-error">{{ $message }}</p>@enderror
                </div>
                @if($user->isRtStaff())
                <div class="lw-panel-field">
                    <label for="public_bio">Bio singkat</label>
                    <textarea id="public_bio" name="public_bio" rows="3" maxlength="1000" placeholder="Tugas, pengalaman, atau pesan untuk warga.">{{ old('public_bio', $user->public_bio) }}</textarea>
                </div>
                @endif
                @if($user->isRtStaff() && $linkedRt)
                <div class="lw-panel-field">
                    <label for="contact_email">Email kontak RT</label>
                    <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $linkedRt->email) }}" autocomplete="email" placeholder="contoh: rt001@kelurahan.example">
                    <p class="lw-panel-field-hint">Ditampilkan di halaman Profil publik. Bukan email untuk masuk panel.</p>
                </div>
                @endif
            </div>
        </section>

        <section class="lw-panel-section lw-rt-profile-form__security" aria-labelledby="profile-security-heading">
            <h2 id="profile-security-heading" class="lw-panel-section-title">Keamanan akun</h2>
            <p class="lw-panel-card-note lw-mb-3">Email login dan kata sandi hanya untuk akses panel pengurus.</p>
            <div class="lw-panel-form lw-panel-form--wide">
                <div class="lw-panel-field">
                    <label for="email">Email login</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                </div>
                <div class="lw-panel-form-grid lw-panel-form-grid--2">
                    <div class="lw-panel-field">
                        <label for="password">Kata sandi baru</label>
                        <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah">
                    </div>
                    <div class="lw-panel-field">
                        <label for="password_confirmation">Konfirmasi kata sandi</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                    </div>
                </div>
                <div class="lw-panel-field">
                    <label for="current_password">Kata sandi saat ini</label>
                    <input type="password" id="current_password" name="current_password" autocomplete="current-password" placeholder="Wajib jika mengganti kata sandi">
                    <p class="lw-panel-field-hint">Isi hanya ketika Anda mengubah kata sandi.</p>
                </div>
            </div>
        </section>

        <div class="lw-panel-form-actions lw-rt-profile-form__actions">
            <button type="submit" class="lw-panel-btn">Simpan perubahan</button>
            <a href="{{ $user->dashboardRoute() }}" class="lw-panel-btn lw-panel-btn--secondary">Batal</a>
        </div>
    </div>
</form>

@include('panel.partials.profile-avatar-delete', ['user' => $user])
</div>
@endsection
