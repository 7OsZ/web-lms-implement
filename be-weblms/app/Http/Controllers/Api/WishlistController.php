<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $wishlistedBookIds = Wishlist::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->pluck('book_id');

        if ($wishlistedBookIds->isEmpty()) {
            return BookResource::collection(collect());
        }

        // Fetch those books preserving the wishlist order
        $books = Book::query()
            ->with(['category', 'wishlists'])
            ->withCount('borrowingItems')
            ->whereIn('id', $wishlistedBookIds)
            ->get()
            ->sortBy(fn($book) => $wishlistedBookIds->search($book->id))
            ->values();

        return BookResource::collection($books);
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'book_id' => ['required', 'exists:books,id'],
        ]);

        $user = $request->user();

        $wishlist = Wishlist::where('user_id', $user->id)
            ->where('book_id', $request->book_id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json([
                'message'       => 'Removed from wishlist',
                'is_wishlisted' => false,
            ]);
        }

        Wishlist::create([
            'user_id' => $user->id,
            'book_id' => $request->book_id,
        ]);

        return response()->json([
            'message'       => 'Added to wishlist',
            'is_wishlisted' => true,
        ]);
    }
}
