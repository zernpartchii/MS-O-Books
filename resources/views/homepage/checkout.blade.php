<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('homepage.navbar')
    <style>
        .pub {
            color: #0080CE;
        }

        .tb {
            width: 800px;
        }
    </style>
    <div class="container d-flex justify-content-center">
        <div class="mt-4"></div>
        <div class="tb mt-3">
            <h2>Checkout</h2>
            <div class="card mt-2">
                <table class="table table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($carts as $cart)
                        <tr>
                            <td>{{ $cart->title }}</td>
                            <td>{{ $cart->price }}</td>
                            <td>{{ $cart->qty }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-warning">
                        @foreach($totalOrders as $totalOrder)
                        <tr>
                            <th>Total</th>
                            <th class="text-danger">{{ $totalOrder->Total }}</th>
                            <th>{{ $totalOrder->Qty }}</th>
                        </tr>
                        @endforeach
                    </tfoot>
                </table>
            </div>
            <form action="{{ route('purchase') }}" method="POST">
                @csrf
                <div class="card mt-2">
                    <div class="card-header">
                        <div class="row">
                            <label for="" class="col-md-3">Payment Method</label>
                            <div class="col-md-9">
                                <select name="payment_method" class="form-select">
                                    <option value="COD" selected>Cash On Delivery</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mt-2">
                    <div class="card-header p-3">
                        <div class="row mb-3">
                            <label for="" class="col-md-3">Name</label>
                            <div class="col-md-9">
                                <input type="text" name="name" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-md-3">Address</label>
                            <div class="col-md-9">
                                <textarea name="address" class="form-control" required></textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-md-3">City</label>
                            <div class="col-md-9">
                                <input type="text" name="city" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-md-3">Zip Code</label>
                            <div class="col-md-9">
                                <input type="text" name="zip_code" class="form-control" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="col-md-3">Country</label>
                            <div class="col-md-9">
                                <input type="text" name="country" class="form-control" required>
                            </div>
                        </div>
                        @foreach($totalOrders as $totalOrder)
                        <input type="hidden" name="total_order" value="{{ $totalOrder->Total }}">
                        <input type="hidden" name="item_qty" value="{{ $totalOrder->Qty }}">
                        @endforeach
                        @if(Session::has('loginId'))
                        <input type="hidden" name="users_id" value="{{Session::get('loginId')}}">
                        @endif
                        <div class="row mb-3">
                            <label for="" class="col-md-3"></label>
                            <div class="col-md-9">
                                <input type="submit" value="Purchase" class="btn btn-primary px-5">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="mt-3"></div>
    </div>

    <!-- product -->
    <div class="container" style="margin-top: 50px;">
        <hr>
    </div>
    <div class="container">
        <h3 style="font-weight: bold;">PRODUCT.</h3>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque vero eius ipsam incidunt illum totam nostrum quidem sit cumque fugit. Accusamus rem praesentium labore tempore ullam porro quaerat fugiat cum ipsum, sint perferendis voluptate ad, quod reiciendis officia! In voluptate quae expedita sunt eum placeat alias soluta. Rem commodi, impedit error doloribus ratione at provident beatae, aut doloremque sunt possimus voluptas recusandae nam aliquid eos quia minus harum repellat quae eveniet laborum dolore esse voluptate sed. Voluptate ullam dolor sapiente neque labore hic nam odio qui consectetur porro minima nesciunt suscipit vitae obcaecati reiciendis itaque ipsum unde, debitis nemo soluta!</p>

        <hr>
    </div>
    <!-- product -->

    @include('include.offer')
    @include('include.footer')
</body>

</html>