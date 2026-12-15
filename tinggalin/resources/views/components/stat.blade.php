@props(['label', 'value', 'sub' => null, 'icon' => 'bi-circle', 'variant' => null, 'href' => null])
{{-- variant: null (putih) | primary (hijau) | warning | danger --}}
@if ($href)
    <a href="{{ $href }}" class="card {{ $variant === 'primary' ? 'stat-card-primary' : '' }} stat-card-clickable text-decoration-none h-100 border-0 shadow-sm rounded-4 p-3">
@else
    <div class="card {{ $variant === 'primary' ? 'stat-card-primary' : '' }} h-100 border-0 shadow-sm rounded-4 p-3">
@endif
    <div class="d-flex justify-content-between align-items-start">
        <dl class="mb-0">
            <dt class="stat-label">{{ $label }}</dt>
            <dd class="stat-value">{{ $value }}</dd>
        </dl>
        <span class="stat-icon {{ in_array($variant, ['warning', 'danger']) ? 'stat-icon-'.$variant : '' }}"><i class="bi {{ $icon }}" aria-hidden="true"></i></span>
    </div>
    @if ($sub)<p class="stat-text">{{ $sub }}</p>@endif
@if ($href)
    </a>
@else
    </div>
@endif
