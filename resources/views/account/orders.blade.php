@extends('account.layout')

@section('title', 'My orders')
@section('heading', 'My orders')
@section('crumb', 'Orders')

@section('account')
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('account.orders') }}" class="chip {{ ! $status ? 'border-dark fw-semibold' : '' }}" style="padding-right:.8rem">All</a>
        @foreach (config('store.order_statuses') as $key => $label)
            <a href="{{ route('account.orders', ['status' => $key]) }}" class="chip {{ $status === $key ? 'border-dark fw-semibold' : '' }}" style="padding-right:.8rem">{{ $label }}</a>
        @endforeach
    </div>

    @forelse ($orders as $order)
        @include('account.partials.order-card', ['order' => $order])
    @empty
        <div class="surface empty-state">
            <div class="icon"><i class="bi bi-receipt"></i></div>
            <h3>{{ $status ? 'No ' . strtolower(config('store.order_statuses')[$status] ?? '') . ' orders' : 'No orders yet' }}</h3>
            <p>{{ $status ? 'Try another status filter.' : 'Your order history will appear here after your first purchase.' }}</p>
            <a href="{{ $status ? route('account.orders') : route('catalog') }}" class="btn btn-brand">{{ $status ? 'Show all orders' : 'Browse books' }}</a>
        </div>
    @endforelse

    @if ($orders->hasPages())
        <div class="d-flex justify-content-center mt-4">{{ $orders->links() }}</div>
    @endif
@endsection
