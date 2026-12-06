@extends('layouts.store')

@section('title', 'Reset password')

@section('content')
    <section class="auth-page">
        <div class="container">
            <div class="surface surface-pad mx-auto" style="max-width: 480px">
                <h1 class="h3 mb-1">Set a new password</h1>
                <p class="text-muted mb-4">Choose a strong password you haven't used before.</p>

                <form action="{{ route('password.update') }}" method="POST" data-validate novalidate>
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="mb-3">
                        <label class="form-label" for="rp-email">Email address</label>
                        <input id="rp-email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $email) }}" required>
                        <div class="invalid-feedback">@error('email'){{ $message }}@else Enter your email address. @enderror</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="rp-password">New password</label>
                        <div class="password-field">
                            <input id="rp-password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" minlength="8" required data-strength="rp-meter">
                            <button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><i class="bi bi-eye"></i></button>
                            <div class="invalid-feedback">@error('password'){{ $message }}@else Use at least 8 characters. @enderror</div>
                        </div>
                        <div class="password-meter" id="rp-meter"><span></span></div>
                        <div class="form-text" id="rp-meter-label">Use 8+ characters with letters and numbers.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="rp-password2">Confirm new password</label>
                        <div class="password-field">
                            <input id="rp-password2" type="password" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                            <button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-brand btn-lg w-100" data-loading-text="Saving…">Reset password</button>
                </form>
            </div>
        </div>
    </section>
@endsection
