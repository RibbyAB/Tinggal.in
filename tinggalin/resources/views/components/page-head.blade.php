@props(['title', 'subtitle' => null])
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="dashboard-title">{{ $title }}</h1>
        @if ($subtitle)<p class="text-secondary mb-0">{{ $subtitle }}</p>@endif
    </div>
    @if (! $slot->isEmpty())
        <div class="d-flex flex-wrap align-items-center gap-2">{{ $slot }}</div>
    @endif
</div>
