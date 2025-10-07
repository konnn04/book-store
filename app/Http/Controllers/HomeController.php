<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 'Fantasy', 'Biography', 'History'
        $books = [
            'lastest' => Book::orderBy('created_at', 'desc')->take(12)->get(),
            'bestsellers' => Book::orderBy('sales_count', 'desc')->take(12)->get(),
            'cate:Fantasy' => Category::where('name', 'Fantasy')->first()->books()->take(12)->get(),
            'cate:Biography' => Category::where('name', 'Biography')->first()->books()->take(12)->get(),
            'cate:History' => Category::where('name', 'History')->first()->books()->take(12)->get(),
        ];

        $categories = Category::take(5)->get();
            

        return view('home', compact('books', 'categories'));
    }
}
