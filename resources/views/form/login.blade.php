<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('include.topbar')
    <style>
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login {
            height: 50%;
            width: 1000px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        form {
            width: 400px;
        }
    </style>
    @include('include.message')
    <div class="container">
        <div class="login rounded bg-light shadow mt-5">
            <div class="row">
                <div class="col-md-6 d-flex align-items-center justify-content-center">
                    <div class="text-center mt-3">
                        <h1 class="">Welcome Back!</h1>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-center justify-content-center">
                    <form action="{{ route('loginvalidate') }}" method="POST" class="py-5">
                        @csrf
                        <div class="mb-3">
                            <h3>Account login</h3>
                            <p>Please login your credentials here.</p>
                        </div>
                        <div class="mb-2">
                            <input class="form-control" value="" name="username" type="text" placeholder="User Name">
                            @if($errors->has('username'))
                            <span class="text-danger">{{ $errors->first('username') }}</span>
                            @endif
                        </div>
                        <div class="mb-3">
                            <input class="form-control" value="" name="password" type="password" placeholder="Password">
                            @if($errors->has('password'))
                            <span class="text-danger">{{ $errors->first('password') }}</span>
                            @endif
                        </div>
                        @if($errors->has('all'))
                        <span class="text-danger">{{$errors->first('all')}}</span>
                        @endif
                        <div class="mb-2">
                            <button type="submit" class="btn btn-primary w-100">LOG IN</button>
                        </div>
                        <!-- <div class="text-center">
                            <a href="#">Forgot Password?</a>
                        </div> -->
                        <div class="text-center mt-3">
                            <a href="{{ route('form/signup') }}" class="text-decoration-none text-muted">Don't have an account? <strong class="text-primary">Register</strong> </a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @include('include.footer')
</body>

</html>