<?php

namespace App\Services;

use App\Models\Borrowing;
use App\Models\Fines;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BorrowingService
{
    public function createRequest(User $user, array $bookIds)
    {
        return DB::transaction(function () use ($user, $bookIds) {

            if (count($bookIds) > 3) {
                throw new \Exception('Max 3 books allowed');
            }

            $hasActive = $user->borrowings()
                ->whereIn('status', [
                    Borrowing::STATUS_REQUESTED,
                    Borrowing::STATUS_APPROVED,
                    Borrowing::STATUS_BORROWED,
                ])
                ->exists();

            if ($hasActive) {
                throw new \Exception('You still have an active borrowing. Please return or wait for it to be processed first.');
            }

            $hasUnpaidFine = $user->fines()
                ->where('status', Fines::STATUS_UNPAID)
                ->exists();

            if ($hasUnpaidFine) {
                throw new \Exception('You have unpaid fines. Please settle them at the library counter before borrowing again.');
            }

            $borrowing = Borrowing::create([
                'user_id' => $user->id,
                'status'  => Borrowing::STATUS_REQUESTED,
            ]);

            foreach ($bookIds as $bookId) {
                $borrowing->items()->create([
                    'book_id'  => $bookId,
                    'quantity' => 1,
                ]);
            }

            return $borrowing;
        });
    }

    public function approve(Borrowing $borrowing, User $staff)
    {
        return DB::transaction(function () use ($borrowing, $staff) {

            if ($borrowing->status !== Borrowing::STATUS_REQUESTED) {
                throw new \Exception('Only requested borrowing can be approved');
            }

            $unavailableBooks = [];

            foreach ($borrowing->items as $item) {
                if ($item->book->stock_available < 1) {
                    $unavailableBooks[] = $item->book->title;
                }
            }

            if (!empty($unavailableBooks)) {
                throw new \Exception('Books out of stock: ' . implode(', ', $unavailableBooks));
            }

            $borrowing->update([
                'status'   => Borrowing::STATUS_APPROVED,
                'staff_id' => $staff->id,
            ]);

            return $borrowing;
        });
    }

    public function reject(Borrowing $borrowing, User $staff, string $reason)
    {
        if ($borrowing->status !== Borrowing::STATUS_REQUESTED) {
            throw new \Exception('Only requested borrowing can be rejected');
        }

        $borrowing->update([
            'status'     => Borrowing::STATUS_REJECTED,
            'staff_id'   => $staff->id,
            'staff_note' => $reason,
        ]);

        return $borrowing;
    }

    public function markAsBorrowed(Borrowing $borrowing, User $staff)
    {
        return DB::transaction(function () use ($borrowing, $staff) {

            if ($borrowing->status !== Borrowing::STATUS_APPROVED) {
                throw new \Exception('Only approved borrowing can be marked as borrowed');
            }

            $duration = (int) (Setting::where('key', 'borrow_duration_days')->value('value') ?? 7);

            foreach ($borrowing->items as $item) {
                $book = $item->book;

                if ($book->stock_available < 1) {
                    throw new \Exception("Book '{$book->title}' is out of stock");
                }

                $book->decrement('stock_available', 1);
            }

            $borrowing->update([
                'status'     => Borrowing::STATUS_BORROWED,
                'staff_id'   => $staff->id,
                'start_date' => now(),
                'due_date'   => now()->addDays($duration),
            ]);

            return $borrowing;
        });
    }

    public function returnBook(Borrowing $borrowing)
    {
        return DB::transaction(function () use ($borrowing) {

            if ($borrowing->status !== Borrowing::STATUS_BORROWED) {
                throw new \Exception('Only borrowed books can be returned');
            }

            foreach ($borrowing->items as $item) {
                $item->book->increment('stock_available', 1);
            }

            $returnedAt = now();

            $borrowing->update([
                'returned_at' => $returnedAt,
                'status'      => Borrowing::STATUS_RETURNED,
            ]);

            // Generate fine if returned late
            if ($borrowing->due_date && $returnedAt->gt($borrowing->due_date)) {

                // diffInDays is absolute; since returnedAt > due_date this is the days late
                $daysLate = (int) $returnedAt->diffInDays($borrowing->due_date);

                $finePerDay = (int) (
                    Setting::where('key', 'fine_per_day')->value('value') ?? 1000
                );

                $amount = $daysLate * $finePerDay;

                Fines::create([
                    'user_id'     => $borrowing->user_id,
                    'borrowing_id' => $borrowing->id,
                    'type'        => Fines::TYPE_LATE,
                    'amount'      => $amount,
                    'status'      => Fines::STATUS_UNPAID,
                    'description' => "Late {$daysLate} day" . ($daysLate !== 1 ? 's' : ''),
                ]);
            }

            return $borrowing;
        });
    }
}
