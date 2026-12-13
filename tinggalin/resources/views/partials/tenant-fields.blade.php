@php $old = old('_modal') !== null; @endphp
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="t-name">{{ __('Nama Lengkap') }}</label>
        <input id="t-name" name="name" class="form-control" required value="{{ $old ? old('name') : $tenant?->user->name }}">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="t-email">Email</label>
        <input id="t-email" type="email" name="email" class="form-control" required value="{{ $old ? old('email') : $tenant?->user->email }}">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="t-phone">{{ __('No. HP / WhatsApp') }}</label>
        <input id="t-phone" name="phone" class="form-control" value="{{ $old ? old('phone') : $tenant?->user->phone }}">
    </div>
    @if ($withPassword ?? false)
        <div class="col-12">
            <label class="form-label" for="t-password">{{ __('Password awal') }}</label>
            <input id="t-password" type="password" name="password" class="form-control" minlength="6" required autocomplete="new-password">
        </div>
    @endif
    <div class="col-md-6">
        <label class="form-label" for="t-ktp">{{ __('Nomor KTP') }}</label>
        <input id="t-ktp" name="ktp_number" class="form-control" value="{{ $old ? old('ktp_number') : $tenant?->ktp_number }}">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="t-emergency">{{ __('Kontak Darurat') }}</label>
        <input id="t-emergency" name="emergency_contact" class="form-control" value="{{ $old ? old('emergency_contact') : $tenant?->emergency_contact }}">
    </div>
    <div class="col-12">
        <label class="form-label" for="t-address">{{ __('Alamat') }}</label>
        <textarea id="t-address" name="address" rows="2" class="form-control">{{ $old ? old('address') : $tenant?->address }}</textarea>
    </div>
</div>
