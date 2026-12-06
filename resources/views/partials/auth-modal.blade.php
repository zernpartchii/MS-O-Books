<div class="modal fade auth-modal" id="authModal" tabindex="-1" aria-labelledby="authModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="row g-0 h-100">
                <div class="col-md-5 d-none d-md-block">
                    @include('partials.auth-aside')
                </div>
                <div class="col-md-7">
                    <div class="p-4 p-lg-5 position-relative">
                        <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                        <h2 class="h4 mb-1" id="authModalTitle">Welcome to MS-O-Books</h2>
                        <p class="text-muted small mb-4 d-md-none" data-auth-reason>Sign in or create a free account to complete your order.</p>
                        <p class="text-muted small mb-4 d-none d-md-block">It only takes a minute.</p>
                        @include('partials.auth-forms', ['prefix' => 'modal', 'active' => 'register', 'redirectTo' => route('checkout')])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
