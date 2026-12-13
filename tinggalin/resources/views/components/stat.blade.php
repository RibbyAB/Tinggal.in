@props(['label', 'value', 'sub' => null, 'icon' => 'bi-circle', 'variant' => null])
{{-- variant: null (putih) | primary (hijau) | warning | danger --}}
<div class="card {{ $variant === 'primary' ? 'stat-card-primary' : '' }} h-100 border-0 shadow-sm rounded-4 p-3">
    <div class="d-flex justify-content-between align-items-start">
        <dl class="mb-0">
            <dt class="stat-label">{{ $label }}</dt>
            <dd class="stat-value">{{ $value }}</dd>
        </dl>
        <span class="stat-icon {{ in_array($variant, ['warning', 'danger']) ? 'stat-icon-'.$variant : '' }}"><i class="bi {{ $icon }}" aria-hidden="true"></i></span>
    </div>
    @if ($sub)<p class="stat-text">{{ $sub }}</p>@endif
</div>
