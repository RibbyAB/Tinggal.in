{{-- Field form kamar. Variabel: $room (boleh null), $formId (id modal, untuk old()) --}}
@php
    $isOld = old('_modal') === $formId;
    $val = fn ($key, $default = null) => $isOld ? old($key) : ($room?->{$key} ?? $default);
@endphp
<input type="hidden" name="_modal" value="{{ $formId }}">
@if ($isOld && $errors->any())
    <div class="alert alert-danger py-2 small" role="alert">
        <ul class="mb-0 ps-3">@foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
    </div>
@endif
<div class="row g-3">
    <div class="col-6">
        <label class="form-label" for="{{ $formId }}-number">{{ __('Nomor Kamar') }}</label>
        <input type="text" id="{{ $formId }}-number" name="room_number" class="form-control" value="{{ $val('room_number') }}" required>
    </div>
    <div class="col-6">
        <label class="form-label" for="{{ $formId }}-floor">{{ __('Lantai') }}</label>
        <input type="number" min="1" id="{{ $formId }}-floor" name="floor" class="form-control" value="{{ $val('floor', 1) }}" required>
    </div>
    <div class="col-6">
        <label class="form-label" for="{{ $formId }}-type">{{ __('Tipe') }}</label>
        <select id="{{ $formId }}-type" name="type" class="form-select">
            @foreach (['STANDARD' => 'Standard', 'DELUXE' => 'Deluxe', 'VIP' => 'VIP'] as $k => $l)
                <option value="{{ $k }}" @selected($val('type', 'STANDARD') === $k)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6">
        <label class="form-label" for="{{ $formId }}-capacity">{{ __('Kapasitas (orang)') }}</label>
        <input type="number" min="1" id="{{ $formId }}-capacity" name="capacity" class="form-control" value="{{ $val('capacity', 1) }}">
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $formId }}-price">{{ __('Harga per bulan (Rp)') }}</label>
        <input type="number" min="1" step="1000" id="{{ $formId }}-price" name="price" class="form-control" value="{{ $isOld ? old('price') : ($room ? (int) $room->price : '') }}" required>
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $formId }}-facilities">{{ __('Fasilitas') }} <span class="text-secondary small">({{ __('pisahkan dengan koma') }})</span></label>
        <input type="text" id="{{ $formId }}-facilities" name="facilities" class="form-control" value="{{ $val('facilities') }}" placeholder="AC, WiFi, Kamar mandi dalam">
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $formId }}-description">{{ __('Deskripsi') }}</label>
        <textarea id="{{ $formId }}-description" name="description" rows="2" class="form-control">{{ $val('description') }}</textarea>
    </div>
</div>
