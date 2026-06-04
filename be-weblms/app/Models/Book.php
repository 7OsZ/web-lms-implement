<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use Sluggable;

    protected $fillable = [
        'title',
        'slug',
        'author',
        'publisher',
        'year',
        'category_id',
        'cover_image',
        'pages',
        'stock_total',
        'stock_available',
        'description'
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowingItems()
    {
        return $this->hasMany(BorrowingItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function isAvailable()
    {
        return $this->stock_available > 0;
    }
}
