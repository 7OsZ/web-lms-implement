<?php

namespace App\Http\Requests;

// use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBorrowingRequest extends FormRequest
{

    public function authorize(): bool
    {
        return auth('sanctum')->check();
    }

    public function rules(): array
    {
        return [
            'books' => ['required', 'array', 'min:1', 'max:3'],
            'books.*' => ['integer', 'exists:books,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'books.required' => 'Please select at least 1 book.',
            'books.min' => 'Please select at least 1 book.',
            'books.max' => 'You can only borrow up to 3 books at a time.',
            'books.*.exists' => 'One or more selected books do not exist.',
            'books.*.distinct' => 'Duplicate books are not allowed.',
        ];
    }
}
