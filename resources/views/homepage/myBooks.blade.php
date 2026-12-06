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
            <div class="col-md-12">
                <div class="card my-4">
                    <div class="card-header">
                        <h1 class="card-title">
                            <i class="fs-1 me-3 bi bi-bookmark-heart-fill text-success"></i> My Books
                        </h1>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('homepage/addbook') }}">
                            <button class="btn btn-primary mb-3" style="width: 180px;">Add Books</button>
                        </a>
                        <div class="table-responsive">
                            <table class="table table-striped align-middle" id="mybooks">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>ISBN</th>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Image</th>
                                        <th>Description</th>
                                        <th>Type</th>
                                        <th>Price</th>
                                        <th>Publisher</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($myBooks as $index => $mybook)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $mybook->isbn }}</td>
                                        <td>{{ $mybook->title }}</td>
                                        <td>{{ $mybook->author }}</td>
                                        <td>
                                            <img class="img-fluid" src="{{ asset('uploads/'.$mybook->image) }}" alt="" width="50">
                                        </td>
                                        <td class="col-2 text-truncate" style="max-width: 100px;">{{ $mybook->description }}</td>
                                        <td>{{ $mybook->bookType }}</td>
                                        <td>{{ $mybook->price }}</td>
                                        <td>{{ $mybook->publisher }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('editbook', $mybook->id) }}">
                                                    <button type="submit" class="btn btn-primary me-2">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button></a>
                                                <form action="{{ route('deleteMybook', $mybook->id) }}" onsubmit="return confirm('Are you sure you want to delete this book?')" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <script>
                                $(document).ready(function() {
                                    $('#mybooks').DataTable({
                                        lengthMenu: [
                                            [10, 25, 50, -1],
                                            [10, 25, 50, 'All'],
                                        ],
                                    });
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</body>

</html>