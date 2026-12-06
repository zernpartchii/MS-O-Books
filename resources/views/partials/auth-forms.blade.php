{{--
    Sign-up and sign-in forms, shared by the checkout modal and the full pages.
    $prefix keeps element ids unique when both appear on one page.
    $active: 'register' | 'login'
--}}
@php
    $prefix = $prefix ?? 'auth';
    $active = $active ?? 'register';
    $redirectTo = $redirectTo ?? '';
@endphp

<div class="auth-tabs" role="tablist">
    <button type="button" role="tab" class="{{ $active === 'register' ? 'active' : '' }}" data-auth-tab="register" aria-selected="{{ $active === 'register' ? 'true' : 'false' }}">Create account</button>
    <button type="button" role="tab" class="{{ $active === 'login' ? 'active' : '' }}" data-auth-tab="login" aria-selected="{{ $active === 'login' ? 'true' : 'false' }}">Sign in</button>
</div>

{{-- Sign up --}}
<div class="auth-panel {{ $active === 'register' ? 'active' : '' }}" data-auth-panel="register" role="tabpanel">
    <form action="{{ route('registervalidate') }}" method="POST" data-auth-form="register" novalidate>
        @csrf
        <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
        <div class="alert alert-danger form-alert" data-form-alert hidden></div>

        <div class="mb-3">
            <label class="form-label" for="{{ $prefix }}-name">Full name</label>
            <input class="form-control @error('name') is-invalid @enderror" id="{{ $prefix }}-name" name="name" value="{{ old('name') }}" autocomplete="name" required data-required-message="Enter your full name.">
            <div class="invalid-feedback" data-for="name">@error('name'){{ $message }}@enderror</div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label class="form-label" for="{{ $prefix }}-email">Email address</label>
                <input class="form-control @error('email') is-invalid @enderror" type="email" id="{{ $prefix }}-email" name="email" value="{{ old('email') }}" autocomplete="email" required data-required-message="Enter your email address.">
                <div class="invalid-feedback" data-for="email">@error('email'){{ $message }}@enderror</div>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="{{ $prefix }}-phone">Contact number</label>
                <input class="form-control @error('phone') is-invalid @enderror" type="tel" id="{{ $prefix }}-phone" name="phone" value="{{ old('phone') }}" placeholder="09XX XXX XXXX" autocomplete="tel" required data-required-message="Enter your contact number.">
                <div class="invalid-feedback" data-for="phone">@error('phone'){{ $message }}@enderror</div>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label class="form-label" for="{{ $prefix }}-password">Password</label>
                <div class="password-field">
                    <input class="form-control @error('password') is-invalid @enderror" type="password" id="{{ $prefix }}-password" name="password" autocomplete="new-password" required data-strength="{{ $prefix }}-meter" data-required-message="Create a password.">
                    <button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><i class="bi bi-eye"></i></button>
                    <div class="invalid-feedback" data-for="password">@error('password'){{ $message }}@enderror</div>
                </div>
                <div class="password-meter" id="{{ $prefix }}-meter"><span></span></div>
                <div class="form-text" id="{{ $prefix }}-meter-label">Use 8+ characters with letters and numbers.</div>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="{{ $prefix }}-password2">Confirm password</label>
                <div class="password-field">
                    <input class="form-control" type="password" id="{{ $prefix }}-password2" name="password_confirmation" autocomplete="new-password" required data-required-message="Re-enter your password.">
                    <button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><i class="bi bi-eye"></i></button>
                    <div class="invalid-feedback" data-for="password_confirmation"></div>
                </div>
            </div>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" value="1" id="{{ $prefix }}-terms" name="terms" required data-required-message="Please accept the Terms and Conditions to continue.">
            <label class="form-check-label small" for="{{ $prefix }}-terms">
                I agree to the <a href="#{{ $prefix }}-terms-text" data-bs-toggle="collapse" role="button" aria-expanded="false">Terms and Conditions</a> and Privacy Policy.
            </label>
            <div class="invalid-feedback" data-for="terms">@error('terms'){{ $message }}@enderror</div>
            <div class="collapse" id="{{ $prefix }}-terms-text">
                <div class="small text-muted bg-cream rounded-3 p-3 mt-2">
                    Your details are used only to process orders, deliver books and contact you about your purchases.
                    Pre-loved books are graded honestly; if a book arrives in worse condition than described, contact us within 7 days for a return.
                    Orders may be cancelled free of charge until they ship.
                </div>
            </div>
        </div>
        <div class="auth-submit">
            <button type="submit" class="btn btn-brand btn-lg w-100" data-loading-text="Creating your account…"><i class="bi bi-person-plus me-2"></i>Create account</button>
        </div>
        <p class="text-center small text-muted mt-3 mb-0">Already have an account? <a href="{{ route('login') }}" data-auth-switch="login" class="fw-semibold">Sign in</a></p>
    </form>
</div>

{{-- Sign in --}}
<div class="auth-panel {{ $active === 'login' ? 'active' : '' }}" data-auth-panel="login" role="tabpanel">
    <form action="{{ route('loginvalidate') }}" method="POST" data-auth-form="login" novalidate>
        @csrf
        <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
        <div class="alert alert-danger form-alert" data-form-alert hidden></div>

        <div class="mb-3">
            <label class="form-label" for="{{ $prefix }}-login-email">Email address</label>
            <input class="form-control @error('email') is-invalid @enderror" type="email" id="{{ $prefix }}-login-email" name="email" value="{{ old('email') }}" autocomplete="username" required data-required-message="Enter your email address.">
            <div class="invalid-feedback" data-for="email">@error('email'){{ $message }}@enderror</div>
        </div>
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-baseline">
                <label class="form-label" for="{{ $prefix }}-login-password">Password</label>
                <a href="{{ route('password.request') }}" class="small fw-semibold">Forgot password?</a>
            </div>
            <div class="password-field">
                <input class="form-control @error('password') is-invalid @enderror" type="password" id="{{ $prefix }}-login-password" name="password" autocomplete="current-password" required data-required-message="Enter your password.">
                <button type="button" class="password-toggle" data-password-toggle aria-label="Show password"><i class="bi bi-eye"></i></button>
                <div class="invalid-feedback" data-for="password">@error('password'){{ $message }}@enderror</div>
            </div>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" value="1" id="{{ $prefix }}-remember" name="remember">
            <label class="form-check-label small" for="{{ $prefix }}-remember">Remember me on this device</label>
        </div>
        <div class="auth-submit">
            <button type="submit" class="btn btn-brand btn-lg w-100" data-loading-text="Signing in…">Sign in</button>
        </div>
        <p class="text-center small text-muted mt-3 mb-0">New to MS-O-Books? <a href="{{ route('register') }}" data-auth-switch="register" class="fw-semibold">Create an account</a></p>
    </form>
</div>
