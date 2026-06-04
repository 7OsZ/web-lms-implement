<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Fines;
use App\Models\Setting;
use Illuminate\Http\Request;

class FinesController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        // ── 1. Real fines from the fines table (created on book return) ────
        $realFines = Fines::with(['borrowing.items.book'])
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(fn(Fines $fine) => [
                'id'          => $fine->id,
                'borrowing_id' => $fine->borrowing_id,
                'type'        => $fine->type,
                'amount'      => $fine->amount,
                'description' => $fine->description,
                'is_paid'     => $fine->isPaid(),
                'is_accruing' => false,
                'paid_at'     => null,
                'created_at'  => $fine->created_at?->format('Y-m-d H:i:s'),

                'borrowing' => $fine->borrowing ? [
                    'id'    => $fine->borrowing->id,
                    'items' => $fine->borrowing->items
                        ->filter(fn($item) => $item->book !== null)
                        ->map(fn($item) => [
                            'title' => $item->book->title,
                            'cover' => $item->book->cover_image
                                ? asset('storage/' . $item->book->cover_image)
                                : null,
                        ])
                        ->values(),
                ] : null,
            ]);

        // Borrowing IDs that already have a real fine — skip from accruing
        $alreadyFinedBorrowingIds = Fines::where('user_id', $user->id)
            ->pluck('borrowing_id')
            ->toArray();

        // ── 2. Accruing fines: currently overdue, not yet returned ─────────
        $finePerDay = (int) (Setting::where('key', 'fine_per_day')->value('value') ?? 1000);

        $overdueBorrowings = Borrowing::with(['items.book'])
            ->where('user_id', $user->id)
            ->where('status', Borrowing::STATUS_BORROWED)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->whereNotIn('id', $alreadyFinedBorrowingIds)
            ->get();

        $accruingFines = $overdueBorrowings->map(function (Borrowing $borrowing) use ($finePerDay) {
            // Use abs() to guarantee a positive integer regardless of Carbon version behaviour
            $daysLate = abs((int) now()->startOfDay()->diffInDays($borrowing->due_date));
            $amount   = max(1, $daysLate) * $finePerDay;

            return [
                'id'          => 'accruing_' . $borrowing->id,
                'borrowing_id' => $borrowing->id,
                'type'        => Fines::TYPE_LATE,
                'amount'      => $amount,
                'description' => 'Late ' . $daysLate . ' day' . ($daysLate !== 1 ? 's' : '') . ' (still borrowed)',
                'is_paid'     => false,
                'is_accruing' => true,
                'paid_at'     => null,
                'created_at'  => $borrowing->due_date->format('Y-m-d H:i:s'),

                'borrowing' => [
                    'id'    => $borrowing->id,
                    'items' => $borrowing->items
                        ->filter(fn($item) => $item->book !== null)
                        ->map(fn($item) => [
                            'title' => $item->book->title,
                            'cover' => $item->book->cover_image
                                ? asset('storage/' . $item->book->cover_image)
                                : null,
                        ])
                        ->values(),
                ],
            ];
        });

        // ── 3. Totals ───────────────────────────────────────────────────────
        $realUnpaid    = (int) Fines::where('user_id', $user->id)
            ->where('status', Fines::STATUS_UNPAID)
            ->sum('amount');

        $accruingTotal = (int) $accruingFines->sum('amount');

        $totalUnpaid   = $realUnpaid + $accruingTotal;

        // Accruing entries first so they appear at the top
        $allFines = $accruingFines->concat($realFines)->values();

        return response()->json([
            'data'         => $allFines,
            'total_unpaid' => $totalUnpaid,
        ]);
    }
}
