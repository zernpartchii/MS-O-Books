@php
    $id = $address?->id ?? 'new';
    $val = fn ($field, $default = '') => $useOld ? old($field, $default) : ($address?->{$field} ?? $default);
    $err = fn ($field) => $useOld && $errors->has($field);
@endphp
<form action="{{ $action }}" method="POST" data-validate novalidate>
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    @if ($address)<input type="hidden" name="_address_id" value="{{ $address->id }}">@endif
    <div class="row g-3">
        <div class="col-sm-4">
            <label class="form-label" for="a{{ $id }}-label">Label</label>
            <input id="a{{ $id }}-label" name="label" class="form-control {{ $err('label') ? 'is-invalid' : '' }}" value="{{ $val('label', 'Home') }}" required maxlength="40" placeholder="Home, Office…">
            <div class="invalid-feedback">{{ $err('label') ? $errors->first('label') : 'Give this address a name.' }}</div>
        </div>
        <div class="col-sm-8">
            <label class="form-label" for="a{{ $id }}-name">Recipient name</label>
            <input id="a{{ $id }}-name" name="recipient_name" class="form-control {{ $err('recipient_name') ? 'is-invalid' : '' }}" value="{{ $val('recipient_name', $currentCustomer->name) }}" required maxlength="120">
            <div class="invalid-feedback">{{ $err('recipient_name') ? $errors->first('recipient_name') : 'Enter the recipient name.' }}</div>
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="a{{ $id }}-phone">Contact number</label>
            <input id="a{{ $id }}-phone" type="tel" name="phone" class="form-control {{ $err('phone') ? 'is-invalid' : '' }}" value="{{ $val('phone', $currentCustomer->phone) }}" required pattern="[0-9+\-\s()]{7,20}">
            <div class="invalid-feedback">{{ $err('phone') ? $errors->first('phone') : 'Enter a valid contact number.' }}</div>
        </div>
        <div class="col-12">
            <label class="form-label" for="a{{ $id }}-line">Complete address</label>
            <textarea id="a{{ $id }}-line" name="address_line" rows="2" class="form-control {{ $err('address_line') ? 'is-invalid' : '' }}" required maxlength="500" placeholder="House/unit no., street, barangay">{{ $val('address_line') }}</textarea>
            <div class="invalid-feedback">{{ $err('address_line') ? $errors->first('address_line') : 'Enter the complete address.' }}</div>
        </div>
        <div class="col-sm-5">
            <label class="form-label" for="a{{ $id }}-city">City / municipality</label>
            <input id="a{{ $id }}-city" name="city" class="form-control {{ $err('city') ? 'is-invalid' : '' }}" value="{{ $val('city') }}" required maxlength="120">
            <div class="invalid-feedback">{{ $err('city') ? $errors->first('city') : 'Enter the city.' }}</div>
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="a{{ $id }}-province">Province</label>
            <input id="a{{ $id }}-province" name="province" class="form-control {{ $err('province') ? 'is-invalid' : '' }}" value="{{ $val('province') }}" required maxlength="120">
            <div class="invalid-feedback">{{ $err('province') ? $errors->first('province') : 'Enter the province.' }}</div>
        </div>
        <div class="col-sm-3">
            <label class="form-label" for="a{{ $id }}-zip">Postal code</label>
            <input id="a{{ $id }}-zip" name="postal_code" class="form-control {{ $err('postal_code') ? 'is-invalid' : '' }}" value="{{ $val('postal_code') }}" required pattern="[0-9]{4}" maxlength="4" inputmode="numeric">
            <div class="invalid-feedback">{{ $err('postal_code') ? $errors->first('postal_code') : '4 digits.' }}</div>
        </div>
        @unless ($address)
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_default" value="1" id="a{{ $id }}-default">
                    <label class="form-check-label small" for="a{{ $id }}-default">Make this my default address</label>
                </div>
            </div>
        @endunless
    </div>
    <button type="submit" class="btn btn-brand mt-3" data-loading-text="Saving…">{{ $address ? 'Save address' : 'Add address' }}</button>
</form>
