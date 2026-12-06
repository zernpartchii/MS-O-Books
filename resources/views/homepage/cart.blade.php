<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('homepage.navbar')
    <style>
        .cart {
            height: 50vh;
        }

        .status {
            color: #75432E;
        }
    </style>

    @include('include.message')
    <div class="container">
        <div class="d-flex mt-4">
            <div class="d-flex align-items-center w-100">
                <a href="{{ route('homepage/books') }}" class="text-decoration-none me-1">
                    <button class="btn btn-sm btn-primary">Continue Shopping</button>
                </a>
                <a href="{{ route('homepage/checkout', Session::get('loginId')) }}" class="text-decoration-none ms-1">
                    <button class="btn btn-sm btn-warning">Go to Checkout</button>
                </a>
            </div>
            <div class="card d-flex align-items-center bg-light py-2 w-75">
                @foreach($totalOrders as $totalOrder)
                <h4 class="m-0">Total: ${{ $totalOrder->Total }}</h4>
                @endforeach
            </div>
        </div>
        <div class="row">
            @foreach($carts as $cart)
            <div class="col-md-4 mt-3">
                <div class="d-flex bg-body border rounded shadow h-100">
                    <div class="col-6 p-3 bg-body">
                        <h5 class="card-title mb-3">{{ $cart->title }}</h5>
                        <hr>
                        <p class="p-0"><strong>Author: </strong>{{ $cart->author }}</p>
                        <hr>
                        <p class="p-0"><strong>Qty: </strong>{{ $cart->qty }}</p>
                        <hr>
                        <p class="p-0"><strong>Price: </strong> ${{$cart->price-30}} <strike> ${{$cart->price}} </strike></p>
                        <hr>
                        <!-- <p class="m-0"><strong>Date: </strong>{{ $cart->created_at }}</p>
                        <hr> -->
                        <form action="{{ route('cart.destroy', $cart->cart_id) }}" method="POST" class="mt-4">
                            <a href="{{ route('homepage/bookDetails', $cart->id) }}" class="text-decoration-none">
                                <i class="btn btn-sm mx-2 btn-primary">Details</i>
                            </a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm mx-2 btn-danger">Delete</button>
                        </form>
                    </div>
                    <div class="col-6 bg-light d-flex align-items-center">
                        <img src="{{ asset('uploads/'.$cart->image) }}" alt="">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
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