<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBorrowingRequest;
use App\Http\Resources\BorrowingResource;
use App\Models\Borrowing;
use App\Models\User;
use App\Services\BorrowingService;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function __construct(private BorrowingService $service) {}

    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        if (!$user) {
            abort(401, 'Unauthorized');
        }

        $borrowings = $user->borrowings()
            ->with('items.book')
            ->latest()
            ->get();

        return BorrowingResource::collection($borrowings);
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load('items.book');
        return new BorrowingResource($borrowing);
    }

    public function store(StoreBorrowingRequest $request)
    {
        /** @var User $user */
        $user = $request->user();

        if (!$user) {
            abort(401, 'Unauthorized');
        }

        $borrowing = $this->service->createRequest(
            $user,
            $request->validated('books')
        );

        return new BorrowingResource(
            $borrowing->load('items.book')
        );
    }

    public function cancel(Request $request, Borrowing $borrowing)
    {
        /** @var User $user */
        $user = $request->user();

        if ($borrowing->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($borrowing->status !== Borrowing::STATUS_REQUESTED) {
            return response()->json([
                'message' => 'Only pending requests can be cancelled.',
            ], 422);
        }

        $borrowing->update(['status' => Borrowing::STATUS_REJECTED, 'staff_note' => 'Cancelled by user']);

        return response()->json(['message' => 'Borrowing request cancelled.']);
    }
}
