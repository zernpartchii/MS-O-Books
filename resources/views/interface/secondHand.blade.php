<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('homepage.navbar')
    <style>
        .star {
            color: #F9CB39;
        }

        .btn-cart {
            background-color: #75432E;
        }

        .btn-cart:hover {
            background-color: #54331E;
        }

        .card:hover {
            background-color: #75432E;
            color: #fff;
        }
    </style>

    @include('include.message')
    <!-- product cards -->
    <div class="container mt-5" id="product-cards">
        <h1 class="text-center">SECOND HAND BOOKS</h1>
        <div class="row" style="margin-top: 30px;">
            @foreach($secondHandBooks as $secondHandBook)
            <div class="col-md-3 py-3 py-md-0 my-3">
                <a href="{{ route('homepage/bookDetails', $secondHandBook->id) }}" class="text-decoration-none text-dark">
                    <div class="card shadow">
                        <img src="{{ asset('uploads/'.$secondHandBook->image) }}" alt="">
                        <div class="card-body">
                            <h3>{{$secondHandBook->title}}</h3>
                            <p><strong>Authur: </strong> {{$secondHandBook->author}}</p>
                            <div class="star">
                                <i class="bi-star-fill checked"></i>
                                <i class="bi-star-fill checked"></i>
                                <i class="bi-star-fill checked"></i>
                                <i class="bi-star-half checked"></i>
                                <i class="bi-star checked"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="m-0">${{$secondHandBook->price-30}} <strike> ${{$secondHandBook->price}} </strike></h5>
                                <form action="{{ route('homepage/books') }}" method="GET">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $secondHandBook->id }}">
                                    @if(Session::has('loginId'))
                                    <input type="hidden" name="users_id" value="{{Session::get('loginId')}}">
                                    @endif
                                    <input type="hidden" value="1" name="qty">
                                    <button type="submit" name="purchase" class="btn btn-cart border">
                                        <span class="fs-3 text-white bi-cart-dash-fill"></span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    <!-- product cards -->
    @include('include.footer')
</body>

</html>