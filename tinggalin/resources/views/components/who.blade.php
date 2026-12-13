@props(['name', 'sub' => null])
<div class="d-flex align-items-center gap-2">
    <span class="avatar avatar-sm">{{ strtoupper(mb_substr($name, 0, 1)) }}</span>
    <div>
        <div class="fw-semibold">{{ $name }}</div>
        @if ($sub)<div class="small text-secondary">{{ $sub }}</div>@endif
    </div>
</div>
