<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        Session::put('task_url', request()->fullUrl());
        $allBooks = DB::select("CALL `allBooks`()");
        return view('homepage/books', ['books' => $allBooks]);
    }

    public function brandNewBooks()
    {
        Session::put('task_url', request()->fullUrl());
        $brandNewBook = DB::select("CALL `brandNewBook`()");
        return view('homepage/brandNew', ['brandNewBooks' => $brandNewBook]);
    }

    public function secondHandBooks()
    {
        Session::put('task_url', request()->fullUrl());
        $secondHandBook = DB::select("CALL `secondHandBook`()");
        return view('homepage/secondHand', ['secondHandBooks' => $secondHandBook]);
    }

    public function publishers()
    {
        Session::put('task_url', request()->fullUrl());
        $publisher = DB::select("CALL `publisher`()");
        return view('homepage/publisher', ['publishers' => $publisher]);
    }

    public function orders()
    {
        Session::put('task_url', request()->fullUrl());
        $orders = DB::select("SELECT * FROM orders");
        return view('homepage/orders', compact('orders'));
    }
    public function myOrders()
    {
        Session::put('task_url', request()->fullUrl());
        $users_id = Session::get('loginId');
        $myOrders = DB::select('SELECT * FROM orders WHERE users_id = ?', [$users_id]);
        return view('homepage/myOrders', compact('myOrders'));
    }

    public function about()
    {
        Session::put('task_url', request()->fullUrl());
        return view('homepage/about');
    }
    public function contact()
    {
        Session::put('task_url', request()->fullUrl());
        return view('homepage/contact');
    }
    public function addbook()
    {
        Session::put('task_url', request()->fullUrl());
        return view('homepage/addbook');
    }

    public function myBooks()
    {
        Session::put('task_url', request()->fullUrl());
        $users_id = Session::get('loginId');
        $myBooks = DB::select('SELECT * FROM `books` WHERE users_id = ?', [$users_id]);
        return view('homepage/myBooks', compact('myBooks'));
    }

    public function latestBooks()
    {
        Session::put('task_url', request()->fullUrl());
        $publisher = DB::select("CALL `latestBooks`()");
        $bookSale = DB::select("CALL `bookSale`()");
        return view('homepage/home', [
            'latestBooks' => $publisher,
            'bookSales' => $bookSale
        ]);
    }

    public function bookDetail($id)
    {
        Session::put('task_url', request()->fullUrl());
        $bookDetail = DB::select("CALL `bookDetail`($id)");
        return view('homepage/bookDetails', ['bookDetails' => $bookDetail]);
    }

    public function bookPub($publisher)
    {
        Session::put('task_url', request()->fullUrl());
        $pub = Str::replaceArray("'", [
            "\'", "\'", "\'", "\'", "\'",
            "\'", "\'", "\'", "\'", "\'",
            "\'", "\'", "\'", "\'", "\'",
            "\'", "\'", "\'", "\'", "\'",
        ], $publisher);

        $bookPubs = DB::select("SELECT * FROM books WHERE publisher = '$pub' ");
        return view('homepage/bookPub', ['bookPubs' => $bookPubs]);
    }

    public function search(Request $request)
    {

        $search = $request->input('search');
        $request->session()->put('searchBook', $search);

        $searchProduct = Str::replaceArray("'", [
            "\'", "\'", "\'", "\'", "\'",
            "\'", "\'", "\'", "\'", "\'",
            "\'", "\'", "\'", "\'", "\'",
            "\'", "\'", "\'", "\'", "\'",
        ], $search);

        if ($searchProduct != "") {

            $url = Session::get('task_url');
            $url1 = Str::contains($url, 'cart');
            $url2 = Str::contains($url, 'books');
            $url3 = Str::contains($url, 'brandNew');
            $url4 = Str::contains($url, 'secondHand');

            $users_id = Session::get('loginId');
            $totalOrder = DB::select("CALL `totalOrder`($users_id)");

            $product = DB::select("SELECT * FROM `cart` c JOIN books b ON c.book_id=b.id 
            WHERE b.title LIKE '%$searchProduct%' AND c.users_id = $users_id");

            $allbooks = DB::select("SELECT * FROM `books` 
            WHERE title LIKE '%$searchProduct%' OR publisher LIKE '%$searchProduct%'");

            $productBN = DB::select("SELECT * FROM `books` 
            WHERE (title LIKE '%$searchProduct%' OR publisher LIKE '%$searchProduct%') AND bookType = 'BN'");

            $productSH = DB::select("SELECT * FROM `books` 
            WHERE (title LIKE '%$searchProduct%' OR publisher LIKE '%$searchProduct%') AND bookType = 'SH'");

            if ($product || $allbooks || $productBN || $productSH) {
                if ($url1) {
                    return view('homepage/cart', ['carts' => $product, 'totalOrders' => $totalOrder]);
                } else if ($url2) {
                    return view('homepage/books', ['books' => $allbooks]);
                } else if ($url3) {
                    return view('homepage/brandNew', ['brandNewBooks' => $productBN]);
                } else if ($url4) {
                    return view('homepage/secondHand', ['secondHandBooks' => $productSH]);
                } else {
                    Session::put('task_url', request()->fullUrl());

                    $bookPubs = DB::select("SELECT * FROM books 
                    WHERE title LIKE '%$searchProduct%' OR publisher LIKE '%$searchProduct%'");

                    return view('homepage/bookPub', ['bookPubs' => $bookPubs]);
                }
            }

            return redirect('/homepage/books')->with('fail', 'No products matched your search');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'isbn' => 'required',
            'title' => 'required',
            'author' => 'required',
            'image' => 'required',
            'description' => 'required',
            'price' => 'required',
            'publisher' => 'required'
        ]);

        $books = new Book;
        $books->isbn = $request->input('isbn');
        $books->title = $request->input('title');
        $books->author = $request->input('author');
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extention = $file->getClientOriginalName();
            $filename = time() . '.' . $extention;
            $file->move('uploads/', $filename);
            $books->image = $filename;
        }
        $books->description = $request->input('description');
        $books->bookType = $request->input('bookType');
        $books->price = $request->input('price');
        $books->publisher = $request->input('publisher');
        $books->users_id = $request->input('users_id');
        $books->save();


        Session::put('task_url', request()->fullUrl());

        return redirect('/homepage/myBooks')->with('success', 'New Book Added!');
    }

    public function deleteMybook($id)
    {
        DB::select('DELETE FROM `books` WHERE id = ?', [$id]);
        return redirect('/homepage/myBooks')->with('success', 'Book Deleted Successfully!');
    }

    public function editbook($id)
    {
        $editBooks = DB::select('SELECT * FROM `books` WHERE id = ?', [$id]);
        return view('homepage/editbook', compact('editBooks'));
    }

    public function updateBook(Request $request)
    {
        $this->validate($request, [
            'isbn' => 'required',
            'title' => 'required',
            'author' => 'required',
            'image' => 'required',
            'description' => 'required',
            'price' => 'required',
            'publisher' => 'required'
        ]);

        $books = Book::find($request->input('book_id'));
        $books->isbn = $request->input('isbn');
        $books->title = $request->input('title');
        $books->author = $request->input('author');
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extention = $file->getClientOriginalName();
            $filename = time() . '.' . $extention;
            $file->move('uploads/', $filename);
            $books->image = $filename;
        }
        $books->description = $request->input('description');
        $books->bookType = $request->input('bookType');
        $books->price = $request->input('price');
        $books->publisher = $request->input('publisher');
        $books->users_id = $request->input('users_id');
        $books->save();

        Session::put('task_url', request()->fullUrl());

        return redirect('/homepage/myBooks')->with('success', 'Book Updated Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //
    }
}
