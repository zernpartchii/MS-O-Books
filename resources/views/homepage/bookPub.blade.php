<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('homepage.navbar')

    <div class="container">
        @foreach($bookPubs as $bookPub)
        <div class="border-bottom mt-5">
            <h3><a href="{{ route('homepage/publisher') }}">Publishers</a> > {{ $bookPub->publisher }}</h3>
        </div>
        <div class="row mt-3">
            <div class="col-md-4 order-md-1 d-flex justify-content-center align-items-center">
                <img class="img-fluid shadow" src="{{ asset('uploads/'.$bookPub->image) }}" alt="" width="300">
            </div>
            <div class="col-md-8 order-md-2 p-3">
                <h3>{{ $bookPub->title }}</h3>
                <div class="text-start">
                    <a href="{{ route('homepage/bookDetails', $bookPub->id) }}" class="btn btn-warning mt-2">Get Details</a>
                </div>
            </div>
        </div>
        @endforeach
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