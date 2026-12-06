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

        .register {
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
    <div class="container">
        <div class="register card rounded bg-light shadow mt-5">
            <div class="row w-100 pt-3">
                <div class="col-md-6 d-flex align-items-center justify-content-center">
                    <h1 class="text-center">SIGN UP</h1>
                </div>
                <div class="col-md-6 d-flex align-items-center justify-content-center">
                    <form action="{{ route('registervalidate') }}" method="POST" class="my-3">
                        @csrf
                        <div class="mb-3">
                            <h3>Create Account</h3>
                            <p>Please fill out all the fields to create your account.</p>
                        </div>
                        <div class="mb-2">
                            <input class="form-control" value="{{ old('name') }}" name="name" type="text" placeholder="Name">
                            @if($errors->has('name'))
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                            @endif
                        </div>
                        <div class="mb-2">
                            <input class="form-control" value="{{ old('username') }}" name="username" type="text" placeholder="User Name">
                            @if($errors->has('username'))
                            <span class="text-danger">{{ $errors->first('username') }}</span>
                            @endif
                        </div>
                        <div class="mb-2">
                            <input class="form-control" value="{{ old('phone') }}" name="phone" type="number" placeholder="Phone">
                            @if($errors->has('phone'))
                            <span class="text-danger">{{ $errors->first('phone') }}</span>
                            @endif
                        </div>
                        <div class="mb-2">
                            <input class="form-control" value="{{ old('email') }}" name="email" type="email" placeholder="Email">
                            @if($errors->has('email'))
                            <span class="text-danger">{{ $errors->first('email') }}</span>
                            @endif
                        </div>
                        <div class="mb-3">
                            <input class="form-control" value="{{ old('password') }}" name="password" type="password" placeholder="Password">
                            @if($errors->has('password'))
                            <span class="text-danger">{{ $errors->first('password') }}</span>
                            @endif
                        </div>
                        <div class="mb-3">
                            <button type="submit" name="submit" class="btn btn-primary w-100">SIGN UP</button>
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('form/login') }}" class="text-decoration-none text-muted">Already have an account? <strong class="text-primary">Log In</strong> </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('include.footer')
</body>

</html>