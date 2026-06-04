<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = [
        'user_id',
        'staff_id',
        'start_date',
        'due_date',
        'returned_at',
        'status',
        'staff_note'
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'returned_at' => 'datetime',
    ];

    // CONSTANT
    const STATUS_REQUESTED = 'requested';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_BORROWED = 'borrowed';
    const STATUS_RETURNED = 'returned';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function items()
    {
        return $this->hasMany(BorrowingItem::class);
    }

    public function fines()
    {
        return $this->hasMany(Fines::class);
    }


    // Accessors

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            self::STATUS_REQUESTED => 'Awaiting Approval',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_BORROWED => 'Borrowed',
            self::STATUS_RETURNED => 'Returned',
            default => ucfirst($this->status),
        };
    }

    public function getStatusDescriptionAttribute()
    {
        return match ($this->status) {
            self::STATUS_REQUESTED => 'Your borrowing request is awaiting approval from the library staff.',
            self::STATUS_APPROVED => 'Your borrowing request has been approved. Please pick up your books within 3 days.',
            self::STATUS_REJECTED => 'Your borrowing request has been rejected. Please contact the library staff for more information.',
            self::STATUS_BORROWED => 'You have borrowed the books. Please return them by the due date to avoid fines.',
            self::STATUS_RETURNED => 'You have returned the books. Thank you!',
            default => '',
        };
    }

    // HELPERS

    public function isReturned()
    {
        return $this->status === self::STATUS_RETURNED;
    }

    public function isOverdue()
    {
        return $this->status == self::STATUS_BORROWED && now()->isAfter($this->due_date);
    }
}
