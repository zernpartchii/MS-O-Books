<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('homepage.navbar')
    @include('include.message')
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-md-12">
                <div class="card my-4">
                    <div class="card-header">
                        <h1 class="card-title">
                            <i class="fs-1 me-3 bi bi-bookmark-heart-fill text-danger"></i> Order List
                        </h1>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped align-middle" id="mybooks">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>City</th>
                                        <th>Zip Code</th>
                                        <th>Country</th>
                                        <th>Total Order</th>
                                        <th>Payment Method</th>
                                        <th>Total Item</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td>{{ $order->id }}</td>
                                            <td>{{ $order->name }}</td>
                                            <td>{{ $order->address }}</td>
                                            <td>{{ $order->city }}</td>
                                            <td>{{ $order->zip_code }}</td>
                                            <td>{{ $order->country }}</td>
                                            <td>{{ $order->total_order }}</td>
                                            <td>{{ $order->payment_method }}</td>
                                            <td>{{ $order->item_qty }}</td>
                                            <td>{{ $order->status }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-secondary" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-top">
                                                        <li><a class="dropdown-item" href="{{ route('order_status', [$status='Shipped',$order->id]) }}">Shipped</a></li>
                                                        <li><a class="dropdown-item" href="{{ route('order_status', [$status='Delivered',$order->id]) }}">Delivered</a></li>
                                                        <li><a class="dropdown-item" href="{{ route('order_status', [$status='Completed',$order->id]) }}">Completed</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <script>
                                $(document).ready(function() {
                                    $('#mybooks').DataTable({
                                        lengthMenu: [
                                            [10, 25, 50, -1],
                                            [10, 25, 50, 'All'],
                                        ],
                                    });
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('include.footer')
</body>

</html>
