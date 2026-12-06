<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>

    @include('include.topbar')
    @include('include.message')
    <!-- about -->
    <div class="container" id="about">
        <div class="text-center pt-5">
            <h1>ABOUT US</h1>
        </div>
        <div class="row" style="margin-top: 50px;">
            <div class="col-md-6 py-3 py-md-0">
                <div class="text-center">
                    <img class="img-fluid" src="{{ url('assets/images/mobile_app.jpg') }}" alt="" width="350">
                </div>
            </div>
            <div class="col-md-6 py-3 py-md-0">
                <p>An Online Programming BookStore is a web application that allows customer to buy Programming Books online. On this website, they can also sell books, either brand new or secondhand, online. So by purchasing it, the customer can search for a book by title or author using a web browser. Add it to thier shpping cart, and place thier orders.</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid neque velit, cum aliquam dolorem unde est deserunt similique iusto? Harum ex dolorum doloribus quod amet quaerat cupiditate laudantium rerum quos!
                    Mollitia animi quibusdam dicta placeat fugit voluptas fugiat totam neque, fuga sequi facilis tempore saepe laborum sed doloribus dignissimos enim ex numquam assumenda praesentium ad itaque. Debitis molestias obcaecati sit.
                    Minus repellendus temporibus in officia reprehenderit debitis officiis aperiam fuga cum, eaque exercitationem ad itaque nemo, provident tempore hic necessitatibus maxime. Eaque, rem! Soluta, eius aperiam enim aut cum sed!
                    Laboriosam deserunt laudantium at suscipit facere, aperiam sapiente inventore. Numquam laborum necessitatibus eligendi mollitia labore velit sunt, iste fuga corporis. Dicta nihil eaque exercitationem rem et quibusdam cumque, ipsa facere.
                    Odio facere harum inventore debitis rem, saepe eum ducimus placeat, iusto maiores possimus quia? A laborum dignissimos sapiente qui aperiam laboriosam magnam, maxime voluptates voluptas. Qui recusandae mollitia suscipit consectetur!</p>
            </div>
        </div>
    </div>
    <!-- about -->

    @include('include.offer')
    @include('include.footer')
</body>

</html>