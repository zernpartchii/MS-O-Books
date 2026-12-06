<div class="auth-aside">
    <span class="eyebrow">Almost there</span>
    <h2 class="mt-2 mb-2">Your books are waiting.</h2>
    <p class="mb-0 opacity-75" data-auth-reason>{{ $reason ?? 'Sign in or create a free account to complete your order.' }}</p>
    <ul>
        <li><i class="bi bi-bag-check-fill"></i> Your cart is saved: nothing gets lost</li>
        <li><i class="bi bi-truck"></i> Track every order from checkout to doorstep</li>
        <li><i class="bi bi-geo-alt-fill"></i> Save delivery addresses for faster checkout</li>
        <li><i class="bi bi-recycle"></i> Sell your own pre-loved books</li>
    </ul>
    @isset($cartCount)
        @if ($cartCount > 0)
            <div class="auth-cart-note mt-4">
                <i class="bi bi-bag-heart me-1"></i>
                <strong data-cart-count-text>{{ $cartCount }} {{ \Illuminate\Support\Str::plural('item', $cartCount) }}</strong> in your cart will be kept after you sign in.
            </div>
        @endif
    @endisset
</div>
