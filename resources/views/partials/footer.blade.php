<footer class="site-footer">
    <div class="container py-5">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4">
                <a href="{{ route('home') }}" class="brand mb-3">
                    <span class="brand-mark"><i class="bi bi-book-half"></i></span>
                    <span>MS-O-Books<small>Est. bookshop</small></span>
                </a>
                <p class="mt-3 mb-4" style="max-width: 22rem">{{ config('store.tagline') }}. Every book is checked and graded before it ships, so you know exactly what you are getting.</p>
                <form class="d-flex gap-2" action="{{ route('newsletter.subscribe') }}" method="POST" data-newsletter style="max-width: 22rem">
                    @csrf
                    <label for="footerNewsletter" class="visually-hidden">Email address</label>
                    <input id="footerNewsletter" type="email" name="email" class="form-control form-control-sm" placeholder="Your email for new arrivals" required>
                    <button class="btn btn-accent btn-sm" type="submit" data-loading-text="…">Join</button>
                </form>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <h3>Shop</h3>
                <ul>
                    <li><a href="{{ route('catalog') }}">All books</a></li>
                    <li><a href="{{ route('catalog', ['condition' => 'brand-new']) }}">Brand new</a></li>
                    <li><a href="{{ route('catalog', ['type' => 'SH']) }}">Pre-loved</a></li>
                    <li><a href="{{ route('catalog', ['on_sale' => 1]) }}">Special offers</a></li>
                    <li><a href="{{ route('publishers') }}">Publishers</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <h3>Help</h3>
                <ul>
                    <li><a href="{{ route('account.orders') }}">Track an order</a></li>
                    <li><a href="{{ route('cart.index') }}">Shopping cart</a></li>
                    <li><a href="{{ route('account.index') }}">My account</a></li>
                    <li><a href="{{ route('homepage/addbook') }}">Sell your books</a></li>
                    <li><a href="{{ route('contact') }}">Contact us</a></li>
                </ul>
            </div>
            <div class="col-md-4 col-lg-4">
                <h3>Visit &amp; contact</h3>
                <ul>
                    <li><i class="bi bi-geo-alt me-2"></i>{{ config('store.address') }}</li>
                    <li><i class="bi bi-telephone me-2"></i><a href="tel:{{ preg_replace('/\s+/', '', config('store.phone')) }}">{{ config('store.phone') }}</a></li>
                    <li><i class="bi bi-envelope me-2"></i><a href="mailto:{{ config('store.email') }}">{{ config('store.email') }}</a></li>
                    <li><i class="bi bi-clock me-2"></i>Mon–Sat, 9:00 AM – 6:00 PM</li>
                </ul>
                <h3 class="mt-4">We accept</h3>
                <div class="pay-badges">
                    @foreach (\App\Http\Controllers\CheckoutController::enabledPaymentMethods() as $method)
                        <span><i class="bi {{ $method['icon'] }}"></i>{{ $method['label'] }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container py-3 d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} MS-O-Books. All rights reserved.</span>
            <span>Prices in Philippine Peso (₱). Made for readers.</span>
        </div>
    </div>
</footer>
