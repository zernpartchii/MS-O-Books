<!DOCTYPE html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('homepage.navbar')
    <style>
        .form-group {
            display: flex;
        }
    </style>


    @include('include.message')
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-md-8">
                <div class="card my-4">
                    <div class="card-header">
                        <h1 class="card-title">
                            <i class="fs-1 me-3 bi bi-bookmark-heart-fill text-warning"></i> Edit Book
                        </h1>
                    </div>
                    <div class="card-body">
                        @foreach($editBooks as $editBook)
                        <form method="POST" action="{{ route('updateBook') }}" enctype="multipart/form-data">
                            @csrf
                            <table class="table">
                                <tr>
                                    <th>ISBN</th>
                                    <td>
                                        <input type="text" class="form-control {{ $errors->has('isbn') ? 'is-invalid' : '' }}" value="{{ $editBook->isbn }}" name="isbn"><span class="text-danger">@if($errors->has('isbn')){{ $errors->first('isbn') }}@endif</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Title</th>
                                    <td><input type="text" class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" value="{{ $editBook->title }}" name="title"><span class="text-danger">@if($errors->has('title')){{ $errors->first('title') }}@endif</span></td>
                                </tr>
                                <tr>
                                    <th>Author</th>
                                    <td><input type="text" class="form-control {{ $errors->has('author') ? 'is-invalid' : '' }}" value="{{ $editBook->author }}" name="author"><span class="text-danger">@if($errors->has('author')){{ $errors->first('author') }}@endif</span></td>
                                </tr>
                                <tr>
                                    <th>Image</th>
                                    <td><input type="file" class="form-control {{ $errors->has('image') ? 'is-invalid' : '' }}" value="{{ $editBook->image }}" name="image"><span class="text-danger">@if($errors->has('image')){{ $errors->first('image') }}@endif</span>
                                        <img class="img-fluid" src="{{ asset('uploads/'.$editBook->image) }}" alt="Item Image" width="105">
                                    </td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td><textarea class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" name="description" cols="40" rows="10">{{ $editBook->description }}</textarea><span class="text-danger">@if($errors->has('description')){{ $errors->first('description') }}@endif</span></td>
                                </tr>
                                <tr>
                                    <th>Book Type</th>
                                    <td>
                                        <select class="form-select" name="bookType">
                                            <option value="BN" {{ $editBook->bookType == 'BN' ? 'selected' : '' }}>Brand New</option>
                                            <option value="SH" {{ $editBook->bookType == 'SH' ? 'selected' : '' }}>Second Hand</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Price</th>
                                    <td><input type="number" class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}" value="{{ $editBook->price }}" name="price"><span class="text-danger">@if($errors->has('price')){{ $errors->first('price') }}@endif</span></td>
                                </tr>
                                <tr>
                                    <th>Publisher</th>
                                    <td><input type="text" class="form-control {{ $errors->has('publisher') ? 'is-invalid' : '' }}" value="{{ $editBook->publisher }}" name="publisher"><span class="text-danger">@if($errors->has('publisher')){{ $errors->first('publisher') }}@endif</span></td>
                                    <td>
                                        @if(Session::has('loginId'))
                                        <input type="hidden" name="users_id" value="{{Session::get('loginId')}}">
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            <input type="hidden" name="book_id" value="{{ $editBook->id }}">
                            <input type="submit" name="add" value="Update this Book" class="px-5 btn btn-primary">
                            <a href="{{ route('homepage/myBooks') }}" class="btn btn-secondary" style="width: 180px;">
                                Cancel
                            </a>
                        </form>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</body>

</html>