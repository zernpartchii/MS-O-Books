@php
    $flash = collect([
        'success' => 'success', 'fail' => 'error', 'error' => 'error', 'info' => 'info', 'warning' => 'info',
    ])->filter(fn ($type, $key) => session()->has($key))
      ->map(fn ($type, $key) => ['type' => $type, 'message' => session($key)])
      ->values();
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'MS-O-Books: brand-new and pre-loved programming, technology and business books, delivered across the Philippines.')">
    <meta name="theme-color" content="#75432e">
    <title>@hasSection('title')@yield('title') · @endif{{ config('store.name') }}</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icon/font/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/store.css') }}?v={{ filemtime(public_path('assets/css/store.css')) }}">
    @stack('head')
</head>

<body
    data-auth="{{ $currentCustomer ? 'customer' : 'guest' }}"
    data-checkout-url="{{ route('checkout') }}"
    data-login-url="{{ route('login') }}"
    data-flash='@json($flash)'
    @yield('body-attributes')>

    <a href="#main" class="skip-link">Skip to content</a>

    @include('partials.header')

    <main id="main" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @unless ($currentCustomer)
        @include('partials.auth-modal')
    @endunless

    {{-- Shared confirmation dialog (forms with data-confirm) --}}
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 420px">
            <div class="modal-content">
                <div class="modal-body p-4 text-center">
                    <div class="empty-state p-0">
                        <div class="icon mb-3" style="width:64px;height:64px;font-size:1.5rem"><i class="bi bi-question-lg"></i></div>
                    </div>
                    <h2 class="h4 mb-2" id="confirmTitle" data-confirm-title>Are you sure?</h2>
                    <p class="text-muted mb-4" data-confirm-text></p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-outline-brand" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-brand" data-confirm-ok>Confirm</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-stack" id="toastStack" aria-live="polite"></div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/store.js') }}?v={{ filemtime(public_path('assets/js/store.js')) }}"></script>
    @stack('scripts')
</body>

</html>
