<style>
    .navbar,
    .dm {
        background-color: #75432E;
    }

    .top-icons {
        color: #75432E;
    }

    .other-links {
        color: #fff;
    }

    .btn-top {
        color: #75432E;
    }

    .btn-top:hover {
        background-color: #75432E;
        color: #fff;
    }

    .sign-up {
        background-color: #75432E;
        color: #fff;
    }

    .dbook {
        color: #fff;
    }
</style>

<!-- top navbar -->
<div class="topbar container-fluid d-flex justify-content-evenly navbar bg-body">
    <div class="top-icons">
        <i class="fs-5 mx-2 bi-twitter"></i>
        <i class="fs-5 mx-2 bi-facebook"></i>
        <i class="fs-5 mx-2 bi-instagram"></i>
        <i class="fs-5 mx-2 bi-google"></i>
        <i class="fs-5 mx-2 bi-linkedin"></i>
    </div>

    <div class="other-links d-flex align-items-center">
        <a href="#" class="text-decoration-none">
            <i class="fs-5 top-icons mx-2 bi-person-fill">
                @if (Session::has('name'))
                    {{ Session::get('name') }}
                @endif
            </i>
        </a>
        <form action="{{ route('logout') }}" onsubmit="return confirm('Are you sure you want to Log Out?')"
            method="GET">
            @csrf
            <button type="submit" class="btn btn-top border mx-1 sign-up">Sign Out</button>
        </form>
    </div>
</div>
<!-- top navbar -->

<nav class="navbar navbar-expand-lg navbar-dark px-3 sticky-top" id="navbar">
    <div class="container">
        <!-- <a class="navbar-brand" href="#"><img src="./image/logo.png" alt="" width="180px"></a> -->
        <a href="{{ route('homepage/home') }}" class="text-decoration-none text-white fs-4 me-5">MS-O-BOOKS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span><i class="navbar-toggler-icon" style="color: white;"></i></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="{{ route('homepage/home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homepage/publisher') }}">Publisher</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Books
                    </a>
                    <ul class="dm dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dbook dropdown-item" href="{{ route('homepage/books') }}">All</a></li>
                        <li><a class="dbook dropdown-item" href="{{ route('homepage/brandNew') }}">Brand New</a></li>
                        <li><a class="dbook dropdown-item" href="{{ route('homepage/secondHand') }}">Second Hand</a>
                        </li>
                    </ul>
                </li>
                @if (Session::get('role') == 'admin')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homepage/orders') }}">Orders</a>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homepage/myOrders') }}">My Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homepage/about') }}">About</a>
                </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homepage/contact') }}">Contact</a>
                </li>
            </ul>

            <form class="d-flex mx-2" action="{{ route('search') }}" method="POST">
                @csrf
                <a href="{{ route('homepage/myBooks') }}"><i class="fs-4 me-3 bi bi-bookmark-heart text-white"></i></a>
                @if (Session::has('loginId'))
                    <a href="{{ route('homepage/cart', Session::get('loginId')) }}"><i
                            class="fs-4 me-3 bi-cart-dash-fill text-white"></i></a>
                @endif
                <input class="form-control me-2" type="search" name="search" required placeholder="Search">
                <button class="btn btn-outline-light" type="submit" id="search-btn">Search</button>
            </form>
        </div>
    </div>
</nav>
<!-- navbar -->
