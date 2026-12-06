<div class="modal fade auth-modal" id="authModal" tabindex="-1" aria-labelledby="authModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            {{-- Outside the scrolling column so it stays in reach however far the form is scrolled. --}}
            <button type="button" class="btn-close auth-modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="row g-0 auth-modal-row">
                <div class="col-md-5 d-none d-md-block auth-modal-aside">
                    @include('partials.auth-aside')
                </div>
                {{-- The form column scrolls on its own: on short screens the submit button stays reachable (and pinned in view). --}}
                <div class="col-md-7 auth-modal-main">
                    <div class="p-4 p-lg-5 pb-lg-4">
                        <h2 class="h4 mb-1 pe-4" id="authModalTitle">Welcome to MS-O-Books</h2>
                        <p class="text-muted small mb-4 d-md-none" data-auth-reason>Sign in or create a free account to complete your order.</p>
                        <p class="text-muted small mb-4 d-none d-md-block">It only takes a minute.</p>
                        @include('partials.auth-forms', ['prefix' => 'modal', 'active' => 'register', 'redirectTo' => route('checkout')])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
