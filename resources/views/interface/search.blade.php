<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('include.topbar')
    @include('include.message')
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
    <!-- product cards -->

    <div class="container mt-5" id="product-cards">
        <h1 class="text-center">Found Books!</h1>
        <div class="row justify-content-center" style="margin-top: 30px;">
            @foreach($allBooks as $book)
            <div class="col-md-3 py-3 py-md-0 my-3">
                <a href="{{ route('homepage/bookDetails', $book->id) }}" class="text-decoration-none text-dark">
                    <div class="card shadow">
                        <img class="img-fluid" src="{{ asset('uploads/'.$book->image) }}" alt="" width="100%">
                        <div class="card-body">
                            <h3>{{$book->title}}</h3>
                            <p><strong>Authur: </strong> {{$book->author}}</p>
                            <div class="star">
                                <i class="bi-star-fill checked"></i>
                                <i class="bi-star-fill checked"></i>
                                <i class="bi-star-fill checked"></i>
                                <i class="bi-star-half checked"></i>
                                <i class="bi-star checked"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="m-0">${{$book->price-30}} <strike> ${{$book->price}} </strike></h5>
                                <form action="{{ route('homepage/books') }}" method="GET">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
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