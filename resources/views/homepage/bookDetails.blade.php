<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('homepage.navbar')


    @include('include.message')

    @foreach($bookDetails as $bookDetail)
    <div class="container py-3">
        <div class="row">
            <div class="col-md-4 order-md-1 d-flex justify-content-center align-items-center">
                <img class="img-fluid shadow" src="{{ asset('uploads/'.$bookDetail->image) }}" alt="" width="300">
            </div>
            <div class="col-md-8 order-md-2 p-3 shadow" style="background-color: #a9a9a926;">
                <h3 class="ps-5">{{ $bookDetail->title }}</h3>
                <h5 class="ps-5 mt-3">Book Description</h5>
                <div class="container px-5">
                    <p>{{ $bookDetail->description }}</p>
                </div>
                <h5 class="ps-5">Book Details</h5>
                <hr class="m-0">
                <div class="d-flex justify-content-between my-2">
                    <div class="ps-5 w-100">
                        <p class="m-0">ISBN</p>
                    </div>
                    <div class="w-100">
                        <p class="m-0">{{ $bookDetail->isbn }}</p>
                    </div>
                </div>
                <hr class="m-0">
                <div class="d-flex justify-content-between my-2">
                    <div class="ps-5 w-100">
                        <p class="m-0">Author</p>
                    </div>
                    <div class="w-100">
                        <p class="m-0">{{ $bookDetail->author }}</p>
                    </div>
                </div>
                <hr class="m-0">
                <div class="d-flex justify-content-between my-2">
                    <div class="ps-5 w-100">
                        <p class="m-0">Price</p>
                    </div>
                    <div class="w-100">
                        <p class="m-0">${{$bookDetail->price-30}} <strike> ${{$bookDetail->price}} </strike></p>
                    </div>
                </div>
                <hr class="m-0">
                <div class="d-flex justify-content-between my-2">
                    <div class="ps-5 w-100">
                        <p class="m-0">Publisher</p>
                    </div>
                    <div class="w-100">
                        <p class="m-0">{{ $bookDetail->publisher }}</p>
                    </div>
                </div>
                <hr class="m-0">
                <div class="ps-5">
                    <form action="{{ route('cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $bookDetail->id }}">
                        @if(Session::has('loginId'))
                        <input type="hidden" name="users_id" value="{{Session::get('loginId')}}">
                        @endif
                        <div class="d-flex align-items-center mt-3">
                            <input type="submit" name="purchase" value="Add to cart" class="btn btn-primary">
                            <input type="number" class="form-control text-center mx-2" value="1" name="qty" style="width: 70px;">
                            <div class="w-100 text-start">
                                <a href="{{ route('homepage/books') }}" class="btn btn-success">Continue Shopping</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    @include('include.footer')
</body>

</html>