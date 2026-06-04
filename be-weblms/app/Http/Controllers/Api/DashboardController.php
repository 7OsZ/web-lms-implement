<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;

class DashboardController extends Controller
{
    public function stats()
    {
        return response()->json([
            'data' => [
                'total_titles' => Book::count(),
            ]
        ]);
    }
}
