@extends('account.layout')

@section('title', 'Manage orders')
@section('heading', 'Manage orders')
@section('crumb', 'Manage orders')

@section('account')
    <div class="surface surface-pad mb-3">
        <form class="row g-2 align-items-center" method="GET" action="{{ route('homepage/orders') }}">
            <div class="col-md-6">
                <label class="visually-hidden" for="orderSearch">Search orders</label>
                <input id="orderSearch" type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search by order no., name, email or city">
            </div>
            <div class="col-md-4">
                <label class="visually-hidden" for="orderStatus">Status</label>
                <select id="orderStatus" name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All statuses ({{ $counts->sum() }})</option>
                    @foreach (config('store.order_statuses') as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }} ({{ $counts[$key] ?? 0 }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid"><button class="btn btn-brand" type="submit">Search</button></div>
        </form>
    </div>

    @if ($orders->isEmpty())
        <div class="surface empty-state">
            <div class="icon"><i class="bi bi-clipboard"></i></div>
            <h3>No orders found</h3>
            <p>{{ $search || $status ? 'Try a different search or status.' : 'New orders will appear here as customers check out.' }}</p>
        </div>
    @else
        <div class="surface">
            <div class="table-responsive">
                <table class="table table-store table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Order</th>
                            <th>Customer</th>
                            <th>Delivery</th>
                            <th class="text-end">Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="fw-semibold">{{ $order->number }}</a>
                                    <div class="small text-muted">{{ $order->created_at->format('M j, Y') }} · {{ $order->item_qty }} {{ \Illuminate\Support\Str::plural('item', $order->item_qty) }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $order->name }}</div>
                                    <div class="small text-muted">{{ $order->email ?? '—' }}</div>
                                </td>
                                <td class="small">{{ $order->city }}@if ($order->province), {{ $order->province }}@endif</td>
                                <td class="text-end fw-semibold text-nowrap">@money($order->total_order)</td>
                                <td class="small">{{ $order->payment_label }}</td>
                                <td>@include('account.partials.status', ['order' => $order])</td>
                                <td class="text-end pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-outline-brand btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Set status</button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            @foreach (config('store.order_statuses') as $key => $label)
                                                <li>
                                                    <form action="{{ route('order_status', [$key, $order->id]) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="dropdown-item {{ $order->status_key === $key ? 'active' : '' }} {{ $key === 'cancelled' ? 'text-rose' : '' }}">{{ $label }}</button>
                                                    </form>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @if ($orders->hasPages())
            <div class="d-flex justify-content-center mt-4">{{ $orders->links() }}</div>
        @endif
    @endif
@endsection
