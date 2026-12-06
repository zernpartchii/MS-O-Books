@extends('account.layout')

@section('title', 'My account')
@section('heading', 'Hello, ' . $user->first_name . '!')

@section('account')
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="surface stat-card"><div class="label">Total orders</div><div class="value">{{ $stats['orders'] }}</div></div></div>
        <div class="col-6 col-xl-3"><div class="surface stat-card"><div class="label">In progress</div><div class="value">{{ $stats['active'] }}</div></div></div>
        <div class="col-6 col-xl-3"><div class="surface stat-card"><div class="label">Total spent</div><div class="value" style="font-size:1.35rem">@money($stats['spent'])</div></div></div>
        <div class="col-6 col-xl-3"><div class="surface stat-card"><div class="label">Books listed</div><div class="value">{{ $stats['listings'] }}</div></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Recent orders</h2>
        @if ($stats['orders'] > 0)<a href="{{ route('account.orders') }}" class="link-arrow small">All orders <i class="bi bi-arrow-right"></i></a>@endif
    </div>

    @forelse ($recentOrders as $order)
        @include('account.partials.order-card', ['order' => $order])
    @empty
        <div class="surface empty-state">
            <div class="icon"><i class="bi bi-bag"></i></div>
            <h3>No orders yet</h3>
            <p>When you place an order, you'll be able to track it here.</p>
            <a href="{{ route('catalog') }}" class="btn btn-brand">Start shopping</a>
        </div>
    @endforelse

    <div class="row g-3 mt-2">
        <div class="col-md-6">
            <div class="surface surface-pad h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 mb-0">Profile</h2>
                    <a href="{{ route('account.profile') }}" class="small fw-semibold">Edit</a>
                </div>
                <p class="mb-0 small"><strong>{{ $user->name }}</strong><br>{{ $user->email }}<br>{{ $user->phone }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="surface surface-pad h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 mb-0">Default delivery address</h2>
                    <a href="{{ route('account.addresses') }}" class="small fw-semibold">Manage</a>
                </div>
                @if ($defaultAddress)
                    <p class="mb-0 small"><strong>{{ $defaultAddress->recipient_name }}</strong><br>{{ $defaultAddress->summary }}<br>{{ $defaultAddress->phone }}</p>
                @else
                    <p class="mb-0 small text-muted">No saved address yet. Add one for faster checkout.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
