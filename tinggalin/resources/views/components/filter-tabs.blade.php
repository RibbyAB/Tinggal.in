@props(['tabs', 'current' => null, 'param' => 'status', 'label' => 'Filter'])
{{-- $tabs: [kunci => label]; kunci '' berarti "Semua". Query lain (mis. period) ikut dibawa. --}}
<nav aria-label="{{ $label }}">
    <ul class="filter-tabs nav nav-pills mb-0">
        @foreach ($tabs as $key => $text)
            @php $active = (string) $current === (string) $key; @endphp
            <li class="nav-item">
                <a class="nav-link {{ $active ? 'active' : '' }}"
                   href="{{ request()->url() }}?{{ http_build_query(array_filter(array_merge(request()->except([$param, 'page']), [$param => $key]), fn ($v) => $v !== '' && $v !== null)) }}"
                   @if ($active) aria-current="true" @endif>{{ $text }}</a>
            </li>
        @endforeach
    </ul>
</nav>
