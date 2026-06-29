{{--
    $photoUrl — nullable, URL foto unggahan
    $name — nama untuk alt/inisial
    $variant — lurah | rt
    $chip — opsional label chip (mis. RT 001)
    $compact — layout kompak (avatar kecil)
    $fill — isi penuh kontainer induk (lingkaran kartu)
--}}
@php
    $compact = $compact ?? false;
    $fill = $fill ?? false;
    $photoClass = $variant === 'lurah'
        ? 'lw-profile-detail-photo lw-profile-detail-photo--lurah'
        : 'lw-profile-detail-photo';
    $wrapClass = 'lw-profile-detail-photo-wrap lw-profile-detail-photo-wrap--'.$variant;
    $wrapStateClass = $photoUrl ? ' has-photo' : ' is-placeholder';
    $emptyClass = 'lw-profile-detail-photo-empty lw-profile-detail-photo-empty--'.$variant
        .($compact ? ' lw-profile-detail-photo-empty--compact' : '')
        .($fill ? ' lw-profile-detail-photo-empty--fill' : '');
@endphp

<div class="{{ $wrapClass }}{{ $wrapStateClass }}">
    @if($photoUrl)
        <img src="{{ $photoUrl }}"
            alt="Foto {{ $name }}"
            class="{{ $photoClass }}"
            width="{{ $compact ? 112 : 280 }}"
            height="{{ $compact ? 112 : 280 }}"
            loading="lazy"
            decoding="async"
            onerror="this.closest('.lw-profile-detail-photo-wrap')?.classList.add('is-photo-error')">
    @endif
    <x-photo-empty
        :name="$name"
        label=""
        :size="$fill ? 'fill' : ($compact ? 'sm' : 'md')"
        class="{{ $emptyClass }}"
    />
    @if(! empty($chip))
        <span class="lw-profile-rt-chip lw-profile-detail-chip">{{ $chip }}</span>
    @endif
</div>
