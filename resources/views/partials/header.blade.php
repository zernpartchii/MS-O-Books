@php
    $condition = request('condition');
    $navLinks = [
        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Shop all', 'url' => route('catalog'), 'active' => request()->routeIs('catalog') && ! $condition && ! request('type') && ! request('on_sale') && ! request('category')],
        ['label' => 'Brand New', 'url' => route('catalog', ['condition' => 'brand-new']), 'active' => $condition === 'brand-new'],
        ['label' => 'Pre-loved', 'url' => route('catalog', ['type' => 'SH']), 'active' => request('type') === 'SH'],
        ['label' => 'Publishers', 'url' => route('publishers'), 'active' => request()->routeIs('publishers')],
        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'Contact', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
    $freeShip = (float) config('store.free_shipping_threshold');
@endphp

<div class="announcement">
    <div class="container d-flex justify-content-center justify-content-md-between align-items-center gap-3">
        <span><i class="bi bi-truck me-1"></i> Free shipping on orders over @money($freeShip) · Nationwide delivery</span>
        <span class="d-none d-md-inline">
            <i class="bi bi-recycle me-1"></i> Have books to sell? <a href="{{ $currentCustomer ? route('homepage/addbook') : route('register') }}">List them here</a>
        </span>
    </div>
</div>

<header class="site-header">
    <div class="container">
        <div class="header-main d-flex align-items-center gap-3 gap-lg-4">
            <button class="btn btn-ghost btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Open menu">
                <i class="bi bi-list fs-4"></i>
            </button>

            <a href="{{ route('home') }}" class="brand me-auto me-lg-0" aria-label="{{ config('store.name') }} home">
                <span class="brand-mark"><i class="bi bi-book-half"></i></span>
                <span>MS-O-Books<small class="d-none d-sm-block">Est. bookshop</small></span>
            </a>

            <form class="header-search d-none d-lg-block mx-auto" action="{{ route('catalog') }}" method="GET" role="search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <label for="headerSearch" class="visually-hidden">Search books</label>
                <input id="headerSearch" class="form-control" type="search" name="q" value="{{ request()->routeIs('catalog') ? request('q') : '' }}"
                    placeholder="Search by title, author, ISBN or keyword" autocomplete="off">
                <button class="btn btn-brand" type="submit">Search</button>
            </form>

            <div class="d-flex align-items-center gap-1">
                @if ($currentCustomer)
                    <div class="dropdown">
                        <button class="header-action" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="account-chip">{{ $currentCustomer->initials }}</span>
                            <span class="d-none d-sm-block">{{ \Illuminate\Support\Str::limit($currentCustomer->first_name, 12) }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">Signed in as {{ $currentCustomer->email }}</h6></li>
                            <li><a class="dropdown-item" href="{{ route('account.index') }}"><i class="bi bi-grid me-2"></i>My account</a></li>
                            <li><a class="dropdown-item" href="{{ route('account.orders') }}"><i class="bi bi-bag-check me-2"></i>My orders</a></li>
                            <li><a class="dropdown-item" href="{{ route('homepage/myBooks') }}"><i class="bi bi-journal-bookmark me-2"></i>My listings</a></li>
                            @if ($currentCustomer->is_admin)
                                <li><a class="dropdown-item" href="{{ route('homepage/orders') }}"><i class="bi bi-clipboard-data me-2"></i>Manage orders</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-rose" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="header-action" href="{{ route('login') }}" data-open-auth="login">
                        <i class="bi bi-person"></i><span class="d-none d-sm-block">Sign in</span>
                    </a>
                @endif

                <a class="header-action" href="{{ route('cart.index') }}" aria-label="Shopping cart">
                    <i class="bi bi-bag"></i><span class="d-none d-sm-block">Cart</span>
                    <span class="cart-badge {{ $cartCount ? '' : 'is-empty' }}" data-cart-count>{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                </a>
            </div>
        </div>

        {{-- Mobile search --}}
        <form class="header-search d-lg-none pb-3 mw-100" action="{{ route('catalog') }}" method="GET" role="search">
            <i class="bi bi-search" aria-hidden="true"></i>
            <label for="mobileSearch" class="visually-hidden">Search books</label>
            <input id="mobileSearch" class="form-control" type="search" name="q" value="{{ request()->routeIs('catalog') ? request('q') : '' }}" placeholder="Title, author, ISBN…">
            <button class="btn btn-brand" type="submit" aria-label="Search"><i class="bi bi-arrow-right"></i></button>
        </form>
    </div>

    <nav class="main-nav d-none d-lg-block" aria-label="Main">
        <div class="container d-flex align-items-center">
            <ul class="nav">
                @foreach (array_slice($navLinks, 0, 2) as $link)
                    <li class="nav-item"><a class="nav-link {{ $link['active'] ? 'active' : '' }}" href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                @endforeach
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request('category') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categories</a>
                    <ul class="dropdown-menu">
                        @foreach ($navCategories as $category)
                            <li><a class="dropdown-item" href="{{ route('catalog', ['category' => $category]) }}">{{ $category }}</a></li>
                        @endforeach
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item fw-semibold" href="{{ route('catalog') }}">Browse all books</a></li>
                    </ul>
                </li>
                @foreach (array_slice($navLinks, 2) as $link)
                    <li class="nav-item"><a class="nav-link {{ $link['active'] ? 'active' : '' }}" href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                @endforeach
            </ul>
            <a class="nav-link nav-sale ms-auto fw-semibold {{ request('on_sale') ? 'active' : '' }}" href="{{ route('catalog', ['on_sale' => 1]) }}" style="padding:.7rem .95rem">
                <i class="bi bi-tag-fill me-1"></i>Special offers
            </a>
        </div>
    </nav>
</header>

{{-- Mobile navigation --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
    <div class="offcanvas-header border-bottom">
        <a href="{{ route('home') }}" class="brand" id="mobileNavLabel"><span class="brand-mark"><i class="bi bi-book-half"></i></span> MS-O-Books</a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <nav class="mobile-nav nav flex-column" aria-label="Mobile">
            @foreach ($navLinks as $link)
                <a class="nav-link {{ $link['active'] ? 'text-walnut fw-semibold' : '' }}" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
            @endforeach
            <a class="nav-link text-rose fw-semibold" href="{{ route('catalog', ['on_sale' => 1]) }}"><i class="bi bi-tag-fill me-1"></i>Special offers</a>
        </nav>
        <p class="eyebrow mt-4 mb-2">Categories</p>
        <div class="d-flex flex-wrap gap-2">
            @foreach ($navCategories as $category)
                <a class="chip" href="{{ route('catalog', ['category' => $category]) }}">{{ $category }}</a>
            @endforeach
        </div>
        <div class="mt-4 d-grid gap-2">
            @if ($currentCustomer)
                <a href="{{ route('account.index') }}" class="btn btn-outline-brand"><i class="bi bi-grid me-1"></i> My account</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-brand" data-open-auth="login">Sign in</a>
                <a href="{{ route('register') }}" class="btn btn-outline-brand" data-open-auth="register">Create account</a>
            @endif
        </div>
    </div>
</div>
