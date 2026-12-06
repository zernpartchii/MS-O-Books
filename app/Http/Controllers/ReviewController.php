<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use App\Support\Customer;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** One review per customer per book; submitting again updates it. */
    public function store(Request $request, int $bookId)
    {
        $book = Book::findOrFail($bookId);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'title' => ['nullable', 'string', 'max:120'],
            'comment' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'rating.required' => 'Choose a star rating.',
            'comment.min' => 'Tell other readers a little more (at least 10 characters).',
        ]);

        $review = Review::updateOrCreate(
            ['book_id' => $book->id, 'users_id' => Customer::id()],
            $data
        );

        return redirect()->to(route('book.show', $book->id) . '#reviews')
            ->with('success', $review->wasRecentlyCreated ? 'Thanks for your review!' : 'Your review has been updated.');
    }

    public function destroy(int $bookId)
    {
        Review::where('book_id', $bookId)->where('users_id', Customer::id())->delete();

        return redirect()->to(route('book.show', $bookId) . '#reviews')->with('success', 'Your review was removed.');
    }
}
