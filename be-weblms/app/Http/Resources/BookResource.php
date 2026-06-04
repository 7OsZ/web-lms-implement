<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'author' => $this->author,
            'publisher' => $this->publisher,
            'year' => $this->year,
            'pages' => $this->pages,

            'cover_image' => $this->cover_image ? asset('storage/' . $this->cover_image) : null,

            'stock_total' => $this->stock_total,
            'stock_available' => $this->stock_available,

            'is_available' => $this->stock_available > 0,

            'availability_label' => $this->stock_available > 0
                ? "Available ({$this->stock_available} left)"
                : "Out of stock",

            'description' => $this->description,

            'borrowed_count' => $this->borrowing_items_count ?? 0,

            'category' => $this->category ? [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
            ]
                : null,

            'is_wishlisted' => auth('sanctum')->check()
                ? $this->wishlists
                ->contains('user_id', auth('sanctum')->id())
                : false,

            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
