@extends('layouts.store')

@section('title', 'Forgot password')

@section('content')
    <section class="auth-page">
        <div class="container">
            <div class="surface surface-pad mx-auto" style="max-width: 480px">
                <div class="empty-state p-0 text-start">
                    <div class="icon mx-0 mb-3" style="width:56px;height:56px;font-size:1.4rem"><i class="bi bi-key"></i></div>
                </div>
                <h1 class="h3 mb-1">Forgot your password?</h1>
                <p class="text-muted mb-4">Enter the email address on your account and we'll send you a link to set a new password.</p>

                @if (session('status'))
                    <div class="alert alert-success small"><i class="bi bi-envelope-check me-1"></i>{{ session('status') }}</div>
                @endif

                <form action="{{ route('password.email') }}" method="POST" data-validate novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="fp-email">Email address</label>
                        <input id="fp-email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="email" required>
                        <div class="invalid-feedback">@error('email'){{ $message }}@else Enter a valid email address. @enderror</div>
                    </div>
                    <button type="submit" class="btn btn-brand btn-lg w-100" data-loading-text="Sending link…">Send reset link</button>
                </form>
                <p class="text-center small mt-4 mb-0"><a href="{{ route('login') }}" class="fw-semibold"><i class="bi bi-arrow-left me-1"></i>Back to sign in</a></p>
            </div>
        </div>
    </section>
@endsection
