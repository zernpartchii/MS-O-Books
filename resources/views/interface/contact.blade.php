<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>

    @include('include.topbar')
    @include('include.message')
    <!-- contact -->
    <div class="container" id="contact">
        <h1 class="text-center mt-5">CONTACT US</h1>
        <div class="row" style="margin-top: 50px;">
            <div class="col-md-4 py-3 py-md-0">
                <div class="card p-2 ps-3 shadow bg-body">
                    <i class="bi-phone-fill"> Phone</i>
                    <h6>+09876543210</h6>
                </div>
            </div>
            <div class="col-md-4 py-3 py-md-0">
                <div class="card p-2 ps-3 shadow bg-body">
                    <i class="bi-envelope-fill"> Email</i>
                    <h6>example@gmail.com</h6>
                </div>
            </div>
            <div class="col-md-4 py-3 py-md-0">
                <div class="card p-2 ps-3 shadow bg-body">
                    <i class="bi-pin-map-fill"> Address</i>
                    <h6>Manila Cebu Davao</h6>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top: 30px;">
            <div class="col-md-4 py-3 py-md-0">
                <input type="text" class="form-control form-control" placeholder="Name">
            </div>
            <div class="col-md-4 py-3 py-md-0">
                <input type="text" class="form-control form-control" placeholder="Email">
            </div>
            <div class="col-md-4 py-3 py-md-0">
                <input type="number" class="form-control form-control" placeholder="Phone">
            </div>
            <div class="form-group" style="margin-top: 30px;">
                <textarea class="form-control" id="" rows="5" placeholder="Message"></textarea>
            </div>
            <div id="messagebtn" class="text-center mt-4">
                <button class="btn btn-primary px-5">Message</button>
            </div>
        </div>
    </div>
    <!-- contact -->

    @include('include.footer')
</body>

</html>