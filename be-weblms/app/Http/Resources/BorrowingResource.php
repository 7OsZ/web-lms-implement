<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BorrowingResource extends JsonResource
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
            'status' => $this->status,
            'status_label' => $this->status_label,
            'status_description' => $this->status_description,
            'is_overdue' => $this->isOverdue(),
            'start_date' => $this->start_date?->format('Y-m-d'),
            'due_date' => $this->due_date?->format('Y-m-d'),
            'returned_at' => $this->returned_at?->format('Y-m-d H:i:s'),

            'staff_note' => $this->staff_note,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),

            'items' => $this->whenLoaded(
                'items',
                fn() =>
                $this->items->map(fn($item) => [
                    'id' => $item->id,
                    'book_id' => $item->book->id,
                    'title' => $item->book->title,
                    'author' => $item->book->author,
                    'cover' => $item->book->cover_image ? asset('storage/' . $item->book->cover_image) : null,
                    'slug' => $item->book->slug,
                ]),
            ),
        ];
    }
}
