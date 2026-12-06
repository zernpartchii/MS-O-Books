@extends('layouts.store')

@php
    $links = [
        ['route' => 'account.index', 'icon' => 'bi-grid', 'label' => 'Overview', 'match' => 'account.index'],
        ['route' => 'account.orders', 'icon' => 'bi-bag-check', 'label' => 'My orders', 'match' => 'account.orders*'],
        ['route' => 'account.profile', 'icon' => 'bi-person', 'label' => 'Profile & password', 'match' => 'account.profile'],
        ['route' => 'account.addresses', 'icon' => 'bi-geo-alt', 'label' => 'Addresses', 'match' => 'account.addresses'],
    ];
    $sellLinks = [
        ['route' => 'homepage/myBooks', 'icon' => 'bi-journal-bookmark', 'label' => 'My listings', 'match' => 'homepage/myBooks'],
        ['route' => 'homepage/addbook', 'icon' => 'bi-plus-square', 'label' => 'List a book', 'match' => ['homepage/addbook', 'editbook']],
    ];
@endphp

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('account.index') }}">My account</a></li>
                    @hasSection('crumb')<li class="breadcrumb-item active" aria-current="page">@yield('crumb')</li>@endif
                </ol>
            </nav>
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                <h1>@yield('heading')</h1>
                @yield('heading-actions')
            </div>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        <div class="row g-4">
            <aside class="col-lg-3">
                <nav class="surface account-nav" aria-label="Account">
                    <div class="who">
                        <span class="account-chip">{{ $currentCustomer->initials }}</span>
                        <div class="min-w-0">
                            <strong class="d-block text-truncate">{{ $currentCustomer->name }}</strong>
                            <span class="small text-muted d-block text-truncate">{{ $currentCustomer->email }}</span>
                        </div>
                    </div>
                    @foreach ($links as $link)
                        <a href="{{ route($link['route']) }}" class="{{ request()->routeIs($link['match']) ? 'active' : '' }}"><i class="bi {{ $link['icon'] }}"></i>{{ $link['label'] }}</a>
                    @endforeach
                    <div class="group-label">Sell books</div>
                    @foreach ($sellLinks as $link)
                        <a href="{{ route($link['route']) }}" class="{{ request()->routeIs($link['match']) ? 'active' : '' }}"><i class="bi {{ $link['icon'] }}"></i>{{ $link['label'] }}</a>
                    @endforeach
                    @if ($currentCustomer->is_admin)
                        <div class="group-label">Administration</div>
                        <a href="{{ route('homepage/orders') }}" class="{{ request()->routeIs('homepage/orders', 'admin.orders.show') ? 'active' : '' }}"><i class="bi bi-clipboard-data"></i>Manage orders</a>
                        <a href="{{ route('homepage/myBooks', ['all' => 1]) }}" class="{{ request()->routeIs('homepage/myBooks') && request('all') ? 'active' : '' }}"><i class="bi bi-collection"></i>All listings</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="border-top mt-2 pt-2">
                        @csrf
                        <button type="submit" class="nav-btn text-rose"><i class="bi bi-box-arrow-right text-rose"></i>Sign out</button>
                    </form>
                </nav>
            </aside>
            <div class="col-lg-9">
                @yield('account')
            </div>
        </div>
    </div>
@endsection
