<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use App\Models\Bookstore;
use App\Models\Category;

class BookController extends Controller
{
    protected function bookstore()
    {
        return Bookstore::where('businessmantor_id', Auth::id())->firstOrFail();
    }

    public function index()
    {
        $bookstore = $this->bookstore();
        $books = $bookstore->books()->paginate(20);
        return view('staff.books.index', compact('books', 'bookstore'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('staff.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $bookstore = $this->bookstore();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'cover_image' => 'nullable|string',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $data['bookstore_id'] = $bookstore->id;
        $book = Book::create($data);
        if (!empty($data['category_ids'])) {
            $book->categories()->sync($data['category_ids']);
        }

        return redirect()->route('staff.books.index')->with('success', 'Book created.');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('staff.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'cover_image' => 'nullable|string',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $book->update($data);
        if (array_key_exists('category_ids', $data)) {
            $book->categories()->sync($data['category_ids'] ?? []);
        }

        return redirect()->route('staff.books.index')->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('staff.books.index')->with('success', 'Book deleted.');
    }
}
