<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::query()
            ->with(['category', 'wishlists'])
            ->withCount('borrowingItems');

        // Search
        if ($request->filled('search')) {

            $search = $request->search;

            $books->where(function ($query) use ($search) {

                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Category Filter
        if ($request->filled('category')) {

            $books->where('category_id', $request->category);
        }

        // Availability Filter
        if ($request->availability === 'available') {

            $books->where('stock_available', '>', 0);
        }

        if ($request->availability === 'out_of_stock') {

            $books->where('stock_available', '<=', 0);
        }

        // Sorting 
        switch ($request->sort) {

            case 'title':
                $books->orderBy('title');
                break;

            case 'popular':
                $books->orderByDesc('borrowing_items_count');
                break;

            case 'latest':
                $books->latest();
                break;

            default:
                $books->latest();
                break;
        }

        $books = $books->paginate(25);

        return BookResource::collection($books);
    }

    public function popular()
    {
        $hasBorrowedBooks = Book::query()
            ->whereHas('borrowingItems')
            ->exists();

        $books = Book::query()
            ->with(['category', 'wishlists'])
            ->withCount('borrowingItems');

        if ($hasBorrowedBooks) {
            $books->orderByDesc('borrowing_items_count')
                ->latest();
        } else {
            $books->latest();
        }

        $books = $books->limit(6)->get();

        return BookResource::collection($books);
    }

    public function latest()
    {
        $books = Book::query()
            ->with(['category', 'wishlists'])
            ->withCount('borrowingItems')
            ->latest()
            ->limit(6)
            ->get();

        return BookResource::collection($books);
    }

    public function show(Book $book)
    {
        $book->load(['category', 'wishlists']);

        $book->loadCount('borrowingItems');

        return new BookResource($book);
    }
}
