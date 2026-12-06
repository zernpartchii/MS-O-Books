@extends('account.layout')

@section('title', 'Profile & password')
@section('heading', 'Profile & password')
@section('crumb', 'Profile')

@section('account')
    <div class="surface surface-pad mb-4">
        <h2 class="h5 mb-1">Personal details</h2>
        <p class="small text-muted mb-4">Used for your orders and to contact you about deliveries.</p>
        <form action="{{ route('account.profile.update') }}" method="POST" data-validate novalidate>
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label" for="pf-name">Full name</label>
                    <input id="pf-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required minlength="2" maxlength="120" autocomplete="name">
                    <div class="invalid-feedback">@error('name'){{ $message }}@else Enter your full name. @enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="pf-email">Email address</label>
                    <input id="pf-email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="email">
                    <div class="invalid-feedback">@error('email'){{ $message }}@else Enter a valid email address. @enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="pf-phone">Contact number</label>
                    <input id="pf-phone" type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" required pattern="[0-9+\-\s()]{7,20}" autocomplete="tel">
                    <div class="invalid-feedback">@error('phone'){{ $message }}@else Enter a valid contact number. @enderror</div>
                </div>
            </div>
            <button type="submit" class="btn btn-brand mt-4" data-loading-text="Saving…">Save changes</button>
        </form>
    </div>

    <div class="surface surface-pad">
        <h2 class="h5 mb-1">Change password</h2>
        <p class="small text-muted mb-4">Use at least 8 characters with letters and numbers.</p>
        <form action="{{ route('account.password.update') }}" method="POST" data-validate novalidate>
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label" for="pw-current">Current password</label>
                    <div class="password-field" style="max-width: 420px">
                        <input id="pw-current" type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                        <button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><i class="bi bi-eye"></i></button>
                        <div class="invalid-feedback">@error('current_password'){{ $message }}@else Enter your current password. @enderror</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="pw-new">New password</label>
                    <div class="password-field">
                        <input id="pw-new" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8" autocomplete="new-password" data-strength="pw-meter">
                        <button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><i class="bi bi-eye"></i></button>
                        <div class="invalid-feedback">@error('password'){{ $message }}@else Use at least 8 characters. @enderror</div>
                    </div>
                    <div class="password-meter" id="pw-meter"><span></span></div>
                    <div class="form-text" id="pw-meter-label">Use 8+ characters with letters and numbers.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="pw-confirm">Confirm new password</label>
                    <div class="password-field">
                        <input id="pw-confirm" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                        <button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-brand mt-4" data-loading-text="Updating…">Update password</button>
        </form>
    </div>
@endsection
