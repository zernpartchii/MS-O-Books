<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('homepage.navbar')
    <style>
        .home {
            height: 55vh;
        }

        #top-cards {
            margin-top: 50px;
        }
    </style>

    @include('include.message')

    @include('include.message')
    <!-- home content -->
    <div class="home container-fluid bg-light d-flex justify-content-evenly align-items-center py-3">
        @foreach($bookSales as $bookSale)
        <div class="content">
            <h1>Biggest Book Sale
                <br> <span>Up To 50% Off</span>
            </h1>
            <br>
            <h5>{{ $bookSale->title }}</h5>
            <p>Author: <strong>{{ $bookSale->author }}</strong></p>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Atque culpa, <br> totam sed maxime animi facilis!</p>
            <a href="{{ route('homepage/books') }}">
                <button class="btn btn-outline-primary w-50" id="shopnow">Shop Now</button>
            </a>
        </div>
        <div class="card bg-body shadow p-2">
            <a href="{{ route('homepage/bookDetails', $bookSale->id) }}">
                <img class="img-fluid" src="{{ asset('uploads/'.$bookSale->image) }}" alt="" width="300">
            </a>
        </div>
        @endforeach
    </div>
    <!-- home content -->

    <!-- top cards -->
    <div class="container-fluid" id="top-cards">
        <div class="text-center my-3">
            <h4 class="text-muted">Latest Books!</h4>
        </div>
        <div class="row">
            @foreach($latestBooks as $latestBook)
            <div class="col-md-4 mt-3">
                <div class="d-flex bg-body border rounded shadow h-100">
                    <div class="col-6 p-3 bg-body">
                        <h5 class="card-title mb-3">{{ $latestBook->title }}</h5>
                        <p><strong>Author: </strong>{{ $latestBook->author }}</p>
                        <h6 class="m-0"><strong>Price: </strong> ${{$latestBook->price-30}} <strike> ${{$latestBook->price}} </strike></h6>
                        <div class="mt-3">
                            <a href="{{ route('homepage/bookDetails', $latestBook->id) }}">
                                <button class="btn btn-primary">Order Now</button>
                            </a>
                        </div>
                    </div>
                    <div class="col-6 bg-light d-flex align-items-center">
                        <img class="img-fluid" src="{{ asset('uploads/'.$latestBook->image) }}" alt="">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <!-- top cards -->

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