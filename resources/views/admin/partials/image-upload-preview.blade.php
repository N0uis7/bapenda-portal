@php
    $inputId = 'upload_' . str_replace(['[', ']'], '_', $name);
    $previewId = $inputId . '_preview';
    $metaId = $inputId . '_meta';
    $fitClass = match ($fit ?? 'cover-center') {
        'cover-top' => 'is-cover-top',
        'contain-white' => 'is-contain-white',
        default => 'is-cover-center',
    };
    $boxMaxWidth = $maxWidth ?? '300px';
@endphp

<div class="admin-upload-field">
    <label for="{{ $inputId }}" class="form-label small fw-semibold">
        {{ $label }}
        @if(!empty($required))
            <span class="text-danger">*</span>
        @endif
    </label>

    <input
        id="{{ $inputId }}"
        type="file"
        name="{{ $name }}"
        class="form-control"
        accept="image/jpeg,image/png,image/webp"
        data-preview-target="{{ $previewId }}"
        data-meta-target="{{ $metaId }}"
        {{ !empty($required) ? 'required' : '' }}>

    @if(!empty($helper))
        <div class="form-text text-muted small mt-1">{{ $helper }}</div>
    @endif

    <div class="mt-2">
        <div
            class="admin-upload-preview-box {{ $fitClass }} {{ !empty($currentUrl) ? 'has-image' : '' }}"
            style="aspect-ratio: {{ $ratio ?? '16 / 10' }}; max-width: {{ $boxMaxWidth }};">
            <img
                id="{{ $previewId }}"
                src="{{ $currentUrl ?: '' }}"
                alt="Pratinjau {{ $label }}"
                class="{{ !empty($currentUrl) ? '' : 'd-none' }}">
            <div class="admin-upload-placeholder {{ !empty($currentUrl) ? 'd-none' : '' }}" data-placeholder-for="{{ $previewId }}">
                <i class="bi bi-image fs-4 text-muted mb-1" aria-hidden="true"></i>
                <span class="small text-muted">Pratinjau rasio {{ str_replace(' ', '', $ratio ?? '16/10') }}</span>
            </div>
        </div>
        <div id="{{ $metaId }}" class="small text-muted mt-1" style="font-size: 0.75rem;"></div>
    </div>
</div>
