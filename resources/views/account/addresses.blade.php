@extends('account.layout')

@section('title', 'Addresses')
@section('heading', 'Saved addresses')
@section('crumb', 'Addresses')

@section('heading-actions')
    <button class="btn btn-brand btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#newAddress" aria-expanded="{{ $errors->any() && ! old('_address_id') ? 'true' : 'false' }}" aria-controls="newAddress">
        <i class="bi bi-plus-lg me-1"></i>Add address
    </button>
@endsection

@section('account')
    @php($newHasErrors = $errors->any() && ! old('_address_id'))
    <div class="collapse {{ $newHasErrors || $addresses->isEmpty() ? 'show' : '' }} mb-4" id="newAddress">
        <div class="surface surface-pad">
            <h2 class="h5 mb-3">New address</h2>
            @include('account.partials.address-form', ['action' => route('account.addresses.store'), 'method' => 'POST', 'address' => null, 'useOld' => $newHasErrors])
        </div>
    </div>

    @if ($addresses->isEmpty())
        <p class="text-muted small">You have no saved addresses yet. Addresses you save here, or at checkout, will be ready to pick next time.</p>
    @else
        <div class="row g-3">
            @foreach ($addresses as $address)
                <div class="col-md-6">
                    <div class="surface address-card {{ $address->is_default ? 'is-default' : '' }}">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <strong><i class="bi bi-geo-alt me-1 text-walnut"></i>{{ $address->label }}</strong>
                            @if ($address->is_default)<span class="status-pill status-delivered">Default</span>@endif
                        </div>
                        <p class="small mb-3">{{ $address->recipient_name }} · {{ $address->phone }}<br><span class="text-muted">{{ $address->summary }}</span></p>
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-outline-brand btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#edit-{{ $address->id }}">Edit</button>
                            @unless ($address->is_default)
                                <form action="{{ route('account.addresses.default', $address->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-ghost btn-sm" type="submit">Set as default</button>
                                </form>
                            @endunless
                            <form action="{{ route('account.addresses.destroy', $address->id) }}" method="POST" class="ms-auto"
                                data-confirm="“{{ $address->label }}” will be removed from your saved addresses." data-confirm-title="Delete this address?" data-confirm-button="Delete" data-confirm-danger>
                                @csrf @method('DELETE')
                                <button class="btn btn-ghost btn-sm text-rose" type="submit" aria-label="Delete {{ $address->label }}"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                        @php($editHasErrors = $errors->any() && (int) old('_address_id') === $address->id)
                        <div class="collapse {{ $editHasErrors ? 'show' : '' }}" id="edit-{{ $address->id }}">
                            <div class="border-top mt-3 pt-3">
                                @include('account.partials.address-form', ['action' => route('account.addresses.update', $address->id), 'method' => 'PUT', 'address' => $address, 'useOld' => $editHasErrors])
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
