<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function show($id)
    {
        $review = Review::query()->where('book_id', $id)->get();
        return view('reviews.show', compact('id'));
    }
}
