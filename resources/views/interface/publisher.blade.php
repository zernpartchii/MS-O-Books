<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('include.topbar')
    @include('include.message')

    <style>
        .pub {
            color: #0080CE;
        }
    </style>

    <div class="list container">
        <div class="border-bottom mt-4">
            <h2>List of Publisher</h2>
        </div>
        <div class="mt-3">
            <ul>
                @foreach($publishers as $index => $publisher)
                <li>
                    <span class="badge bg-success">{{ $index + 1 }}</span>
                    <a class="text-decoration-none pub h6" href="{{ route('homepage/bookPub', $publisher->publisher) }}">
                        {{ $publisher->publisher }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-3">
            <a class="text-decoration-none badge bg-primary fs-6" href="{{ route('homepage/books') }}">
                List of All books
            </a>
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