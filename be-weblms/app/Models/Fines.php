<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fines extends Model
{
    protected $fillable = [
        'user_id',
        'borrowing_id',
        'type',
        'amount',
        'status',
        'description'
    ];

    const TYPE_LATE = 'late';
    const TYPE_LOST = 'lost';
    const TYPE_DAMAGED = 'damaged';

    const STATUS_UNPAID = 'unpaid';
    const STATUS_PAID = 'paid';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function isPaid()
    {
        return $this->status === self::STATUS_PAID;
    }
}
